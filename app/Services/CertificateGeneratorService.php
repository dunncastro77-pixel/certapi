<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use GdImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateGeneratorService
{
    public function generate(Event $event, Participant $participant, string $template = 'theme_1'): Certificate
    {
        $template = $this->normalizeTemplate($template);
        $certificateId = $participant->certificate?->certificate_id ?? $this->makeCertificateId();
        $verificationUrl = url('/verify/'.$certificateId);
        $qrCodeSvg = $this->makeQrCodeSvg($verificationUrl);
        $imagePath = 'certificates/event-'.$event->id.'/'.$certificateId.'.jpg';

        $payload = $this->previewData($event, $participant, $template, $certificateId, $verificationUrl, $qrCodeSvg);

        File::ensureDirectoryExists(storage_path('app/private/certificates/event-'.$event->id));

        $this->saveImage($payload, storage_path('app/private/'.$imagePath));

        $certificate = Certificate::query()->updateOrCreate(
            ['participant_id' => $participant->id],
            [
                'event_id' => $event->id,
                'certificate_id' => $certificateId,
                'template' => $template,
                'pdf_path' => $imagePath,
                'qr_code_svg' => $qrCodeSvg,
                'generated_at' => now(),
            ],
        );

        $participant->forceFill([
            'certificate_generated_at' => now(),
        ])->save();

        return $certificate;
    }

    public function ensureImage(Certificate $certificate): Certificate
    {
        $certificate->loadMissing(['event', 'participant']);

        $verificationUrl = url('/verify/'.$certificate->certificate_id);
        $qrCodeSvg = $certificate->qr_code_svg ?: $this->makeQrCodeSvg($verificationUrl);
        $imagePath = 'certificates/event-'.$certificate->event_id.'/'.$certificate->certificate_id.'.jpg';

        File::ensureDirectoryExists(storage_path('app/private/certificates/event-'.$certificate->event_id));

        $payload = $this->previewData(
            $certificate->event,
            $certificate->participant,
            $certificate->template,
            $certificate->certificate_id,
            $verificationUrl,
            $qrCodeSvg,
        );

        $this->saveImage($payload, storage_path('app/private/'.$imagePath));

        $certificate->forceFill([
            'pdf_path' => $imagePath,
            'qr_code_svg' => $qrCodeSvg,
        ])->save();

        return $certificate;
    }

    /**
     * @return array<string, mixed>
     */
    public function previewData(
        Event $event,
        Participant $participant,
        string $template = 'theme_1',
        ?string $certificateId = null,
        ?string $verificationUrl = null,
        ?string $qrCodeSvg = null,
    ): array {
        $template = $this->normalizeTemplate($template);
        $certificateId ??= $participant->certificate?->certificate_id ?? $this->makeCertificateId();
        $verificationUrl ??= url('/verify/'.$certificateId);
        $qrCodeSvg ??= $participant->certificate?->qr_code_svg ?? $this->makeQrCodeSvg($verificationUrl);

        return [
            'participant_name' => $participant->full_name,
            'event_title' => $event->title,
            'event_date' => $event->event_date->format('F d, Y'),
            'organizer_name' => $event->organizer_name,
            'description' => $event->description ?: 'This certificate is awarded in recognition of successful participation, commitment, and achievement in this academic program.',
            'certificate_id' => $certificateId,
            'verification_url' => $verificationUrl,
            'template' => $template,
            'theme' => $this->theme($template),
            'qr_code_svg' => $qrCodeSvg,
            'qr_code_data_uri' => 'data:image/svg+xml;base64,'.base64_encode($qrCodeSvg),
        ];
    }

    private function makeCertificateId(): string
    {
        return 'CERT-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
    }

    private function makeQrCodeSvg(string $verificationUrl): string
    {
        $qrCode = QrCode::format('svg')->size(140)->generate($verificationUrl);

        return $qrCode instanceof HtmlString ? $qrCode->toHtml() : (string) $qrCode;
    }

    private function normalizeTemplate(string $template): string
    {
        return match ($template) {
            'theme_2', 'red' => 'theme_2',
            'theme_3', 'white' => 'theme_3',
            default => 'theme_1',
        };
    }

    /**
     * @return array{label: string, image: string, accent: string, text: string}
     */
    private function theme(string $template): array
    {
        return match ($this->normalizeTemplate($template)) {
            'theme_2' => [
                'label' => 'Theme 2',
                'image' => 'images/2.jpg',
                'accent' => '#DC2626',
                'text' => '#111827',
            ],
            'theme_3' => [
                'label' => 'Theme 3',
                'image' => 'images/4.jpg',
                'accent' => '#0EA5E9',
                'text' => '#0F172A',
            ],
            default => [
                'label' => 'Theme 1',
                'image' => 'images/1.jpg',
                'accent' => '#0756B8',
                'text' => '#0F172A',
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $certificate
     */
    private function saveImage(array $certificate, string $absolutePath): void
    {
        $width = 2000;
        $height = 1414;
        $theme = $certificate['theme'];
        $canvas = imagecreatetruecolor($width, $height);
        $background = imagecreatefromstring(File::get(public_path($theme['image'])));

        imagecopyresampled($canvas, $background, 0, 0, 0, 0, $width, $height, imagesx($background), imagesy($background));

        $accent = $this->allocateHexColor($canvas, $theme['accent']);
        $text = $this->allocateHexColor($canvas, $theme['text']);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        $border = imagecolorallocate($canvas, 229, 231, 235);
        $font = $this->fontPath('arial.ttf');
        $boldFont = $this->fontPath('arialbd.ttf');
        $serifBoldFont = $this->fontPath('georgiab.ttf', $boldFont);

        $this->drawCenteredText($canvas, 'Certificate of Participation', $boldFont, 34, 540, $accent, 0.34, 1600);
        $this->drawCenteredText($canvas, 'This certificate is proudly presented to', $font, 31, 645, $text, 0, 1600);

        $participantNameLines = $this->wrapText($certificate['participant_name'], $serifBoldFont, 74, 1300);
        $nameBaselineY = 745;
        $lineHeight = 82;

        foreach ($participantNameLines as $index => $line) {
            $this->drawCenteredText($canvas, $line, $serifBoldFont, 74, $nameBaselineY + ($index * $lineHeight), $accent, 0, 1500);
        }

        $underlineY = $nameBaselineY + ((count($participantNameLines) - 1) * $lineHeight) + 40;
        imageline($canvas, 420, $underlineY, 1580, $underlineY, $accent);
        imageline($canvas, 420, $underlineY + 1, 1580, $underlineY + 1, $accent);

        $descriptionY = $underlineY + 55;
        $descriptionLines = $this->wrapText($certificate['description'], $font, 27, 1350);

        foreach ($descriptionLines as $index => $line) {
            $this->drawCenteredText($canvas, $line, $font, 27, $descriptionY + ($index * 44), $text, 0, 1350);
        }

        $details = sprintf(
            'Awarded for %s held on %s, facilitated by %s.',
            $certificate['event_title'],
            $certificate['event_date'],
            $certificate['organizer_name'],
        );
        $detailsY = $descriptionY + (count($descriptionLines) * 44) + 38;

        foreach ($this->wrapText($details, $font, 27, 1400) as $index => $line) {
            $this->drawCenteredText($canvas, $line, $font, 27, $detailsY + ($index * 42), $text, 0, 1400);
        }

        $this->drawText($canvas, 'CERTIFICATE ID', $boldFont, 19, 200, 1110, $accent, 0.18);
        $this->drawText($canvas, $certificate['certificate_id'], $boldFont, 22, 200, 1160, $text);
        $this->drawText($canvas, 'Verify: '.$certificate['verification_url'], $font, 17, 200, 1206, $text);

        imagefilledrectangle($canvas, 913, 1068, 1087, 1242, $white);
        imagerectangle($canvas, 913, 1068, 1087, 1242, $border);
        $this->drawQrCode($canvas, $certificate['verification_url'], 929, 1084, 142);

        $signatureWidth = 500;
        $signatureX = 1300;
        $signatureLineY = 1168;
        imageline($canvas, $signatureX, $signatureLineY, $signatureX + $signatureWidth, $signatureLineY, $text);
        imageline($canvas, $signatureX, $signatureLineY + 1, $signatureX + $signatureWidth, $signatureLineY + 1, $text);
        $this->drawCenteredTextAt($canvas, $certificate['organizer_name'], $boldFont, 22, $signatureX, 1135, $signatureWidth, $text);
        $this->drawCenteredTextAt($canvas, 'FACILITATOR', $font, 16, $signatureX, 1210, $signatureWidth, $text, 0.14);

        imagejpeg($canvas, $absolutePath, 95);
        imagedestroy($background);
        imagedestroy($canvas);
    }

    private function drawQrCode(GdImage $canvas, string $content, int $x, int $y, int $size): void
    {
        $qrCode = Encoder::encode($content, ErrorCorrectionLevel::M());
        $matrix = $qrCode->getMatrix();
        $matrixSize = $matrix->getWidth();
        $quietZone = 4;
        $moduleSize = intdiv($size, $matrixSize + ($quietZone * 2));
        $qrSize = $moduleSize * ($matrixSize + ($quietZone * 2));
        $offset = intdiv($size - $qrSize, 2);
        $black = imagecolorallocate($canvas, 17, 24, 39);

        for ($row = 0; $row < $matrixSize; $row++) {
            for ($column = 0; $column < $matrixSize; $column++) {
                if ($matrix->get($column, $row) !== 1) {
                    continue;
                }

                $left = $x + $offset + (($column + $quietZone) * $moduleSize);
                $top = $y + $offset + (($row + $quietZone) * $moduleSize);

                imagefilledrectangle($canvas, $left, $top, $left + $moduleSize - 1, $top + $moduleSize - 1, $black);
            }
        }
    }

    private function allocateHexColor(GdImage $canvas, string $hexColor): int
    {
        $hexColor = ltrim($hexColor, '#');

        return imagecolorallocate(
            $canvas,
            hexdec(substr($hexColor, 0, 2)),
            hexdec(substr($hexColor, 2, 2)),
            hexdec(substr($hexColor, 4, 2)),
        );
    }

    private function drawCenteredText(
        GdImage $canvas,
        string $text,
        string $font,
        int $size,
        int $baselineY,
        int $color,
        float $letterSpacing = 0,
        int $maxWidth = 1800,
    ): void {
        $this->drawCenteredTextAt($canvas, $text, $font, $size, (2000 - $maxWidth) / 2, $baselineY, $maxWidth, $color, $letterSpacing);
    }

    private function drawCenteredTextAt(
        GdImage $canvas,
        string $text,
        string $font,
        int $size,
        float $x,
        int $baselineY,
        int $width,
        int $color,
        float $letterSpacing = 0,
    ): void {
        $textWidth = $this->textWidth($text, $font, $size, $letterSpacing);
        $this->drawText($canvas, $text, $font, $size, (int) ($x + (($width - $textWidth) / 2)), $baselineY, $color, $letterSpacing);
    }

    private function drawText(
        GdImage $canvas,
        string $text,
        string $font,
        int $size,
        int $x,
        int $baselineY,
        int $color,
        float $letterSpacing = 0,
    ): void {
        if ($letterSpacing <= 0) {
            imagettftext($canvas, $size, 0, $x, $baselineY, $color, $font, $text);

            return;
        }

        foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $character) {
            imagettftext($canvas, $size, 0, $x, $baselineY, $color, $font, $character);
            $x += $this->textWidth($character, $font, $size) + (int) round($size * $letterSpacing);
        }
    }

    /**
     * @return list<string>
     */
    private function wrapText(string $text, string $font, int $size, int $maxWidth): array
    {
        $lines = [];
        $line = '';

        foreach (preg_split('/\s+/u', trim($text)) ?: [] as $word) {
            $candidate = trim($line.' '.$word);

            if ($candidate !== '' && $this->textWidth($candidate, $font, $size) <= $maxWidth) {
                $line = $candidate;

                continue;
            }

            if ($line !== '') {
                $lines[] = $line;
            }

            $line = $word;
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines ?: [$text];
    }

    private function textWidth(string $text, string $font, int $size, float $letterSpacing = 0): int
    {
        $box = imagettfbbox($size, 0, $font, $text);
        $width = abs($box[2] - $box[0]);

        if ($letterSpacing > 0) {
            $characterCount = max(0, mb_strlen($text) - 1);
            $width += (int) round($characterCount * $size * $letterSpacing);
        }

        return $width;
    }

    private function fontPath(string $font, ?string $fallback = null): string
    {
        $paths = [
            public_path('fonts/'.$font),
            'C:/Windows/Fonts/'.$font,
            '/usr/share/fonts/truetype/dejavu/'.match ($font) {
                'arialbd.ttf', 'georgiab.ttf' => 'DejaVuSans-Bold.ttf',
                default => 'DejaVuSans.ttf',
            },
        ];

        foreach ($paths as $path) {
            if ($path !== null && File::exists($path)) {
                return $path;
            }
        }

        if ($fallback !== null) {
            return $fallback;
        }

        throw new \RuntimeException('Unable to find a usable TrueType font for certificate rendering.');
    }
}
