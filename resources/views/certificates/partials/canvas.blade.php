@php
    $theme = $certificate['theme'];
    $backgroundImage = $forPdf ? public_path($theme['image']) : asset($theme['image']);
    $canvasStyle = $forPdf
        ? 'width: 297mm; height: 210mm;'
        : 'width: 100%; aspect-ratio: 2000 / 1414;';
    $headingFontSize = $forPdf ? '20pt' : 'clamp(0.65rem, 1.2vw, 1.1rem)';
    $labelFontSize = $forPdf ? '16pt' : 'clamp(0.65rem, 1vw, 0.95rem)';
    $participantFontSize = $forPdf ? '54pt' : 'clamp(1.8rem, 4.4vw, 4.4rem)';
    $descriptionFontSize = $forPdf ? '18pt' : 'clamp(0.7rem, 1.15vw, 1rem)';
    $detailsFontSize = $forPdf ? '16pt' : 'clamp(0.65rem, 1vw, 0.95rem)';
    $smallLabelFontSize = $forPdf ? '11pt' : 'clamp(0.5rem, 0.75vw, 0.72rem)';
    $smallValueFontSize = $forPdf ? '13pt' : 'clamp(0.55rem, 0.9vw, 0.85rem)';
    $verificationFontSize = $forPdf ? '10pt' : 'clamp(0.48rem, 0.72vw, 0.68rem)';
    $signatureFontSize = $forPdf ? '12pt' : 'clamp(0.58rem, 0.9vw, 0.82rem)';
    $signatureLabelFontSize = $forPdf ? '9pt' : 'clamp(0.45rem, 0.68vw, 0.64rem)';
    $footerStyle = $forPdf
        ? 'position: absolute; left: 30mm; right: 30mm; bottom: 58mm; display: table; width: 237mm;'
        : 'position: absolute; left: 10%; right: 10%; bottom: 8%; display: table; width: 80%;';
    $qrSize = $forPdf ? '24mm' : '7vw';
    $qrMinSize = $forPdf ? '24mm' : '64px';
    $signatureWidth = $forPdf ? '62mm' : '20vw';
    $signatureMinWidth = $forPdf ? '62mm' : '230px';
    $signatureMaxWidth = $forPdf ? '62mm' : '280px';
@endphp

<style>
    .certificate-qr svg {
        width: 100%;
        height: auto;
    }

    @if ($forPdf)
        @page {
            margin: 0;
            size: A4 landscape;
        }
    @endif
</style>

<div style="{{ $canvasStyle }} position: relative; overflow: hidden; background: #ffffff; color: {{ $theme['text'] }}; font-family: 'DejaVu Sans', Arial, sans-serif;">
    <img src="{{ $backgroundImage }}" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; display: block;">

    <div style="position: absolute; left: 8%; right: 8%; top: 27%; text-align: center;">
        <div style="font-size: {{ $headingFontSize }}; font-weight: bold; letter-spacing: 0.34em; text-transform: uppercase; color: {{ $theme['accent'] }};">
            Certificate of Participation
        </div>

        <div style="margin-top: {{ $forPdf ? '18px' : '1.5vw' }}; font-size: {{ $labelFontSize }};">
            This certificate is proudly presented to
        </div>

        <div style="margin: {{ $forPdf ? '20px' : '1.8vw' }} auto {{ $forPdf ? '14px' : '1.2vw' }}; max-width: 78%; border-bottom: 2px solid {{ $theme['accent'] }}; padding-bottom: {{ $forPdf ? '8px' : '0.8vw' }}; font-family: Georgia, 'Times New Roman', serif; font-size: {{ $participantFontSize }}; line-height: 1.05; font-weight: bold; overflow-wrap: break-word; color: {{ $theme['accent'] }};">
            {{ $certificate['participant_name'] }}
        </div>

        <div style="margin: 0 auto; max-width: 68%; font-size: {{ $descriptionFontSize }}; line-height: 1.65; overflow-wrap: break-word;">
            {{ $certificate['description'] }}
        </div>

        <div style="margin: {{ $forPdf ? '15px' : '1.2vw' }} auto 0; max-width: 70%; font-size: {{ $detailsFontSize }}; line-height: 1.55; overflow-wrap: break-word;">
            Awarded for <strong>{{ $certificate['event_title'] }}</strong> held on
            <strong>{{ $certificate['event_date'] }}</strong>, facilitated by
            <strong>{{ $certificate['organizer_name'] }}</strong>.
        </div>
    </div>

    <div style="{{ $footerStyle }}">
        <div style="display: table-cell; width: 42%; vertical-align: bottom; text-align: left;">
            <div style="font-size: {{ $smallLabelFontSize }}; font-weight: bold; letter-spacing: 0.18em; text-transform: uppercase; color: {{ $theme['accent'] }};">
                Certificate ID
            </div>
            <div style="margin-top: 6px; font-size: {{ $smallValueFontSize }}; font-weight: bold;">
                {{ $certificate['certificate_id'] }}
            </div>
            <div style="margin-top: 8px; font-size: {{ $verificationFontSize }};">
                Verify: {{ $certificate['verification_url'] }}
            </div>
        </div>

        <div style="display: table-cell; width: 16%; vertical-align: bottom; text-align: center;">
            <div class="certificate-qr" style="display: inline-block; width: {{ $qrSize }}; min-width: {{ $qrMinSize }}; height: {{ $qrSize }}; padding: {{ $forPdf ? '2mm' : '6px' }}; background: #ffffff; border: 1px solid #e5e7eb;">
                @if ($forPdf)
                    <img src="{{ $certificate['qr_code_data_uri'] }}" alt="Certificate QR code" style="width: 100%; height: 100%; display: block;">
                @else
                    {!! $certificate['qr_code_svg'] !!}
                @endif
            </div>
        </div>

        <div style="display: table-cell; width: 42%; vertical-align: bottom; text-align: right;">
            <div style="display: inline-block; width: {{ $signatureWidth }}; min-width: {{ $signatureMinWidth }}; max-width: {{ $signatureMaxWidth }}; text-align: center;">
                <div style="border-bottom: 2px solid {{ $theme['text'] }}; padding: 0 16px 7px; font-size: {{ $signatureFontSize }}; font-weight: bold;">
                    {{ $certificate['organizer_name'] }}
                </div>
                <div style="margin-top: 8px; font-size: {{ $signatureLabelFontSize }}; letter-spacing: 0.14em; text-transform: uppercase;">
                    Facilitator
                </div>
            </div>
        </div>
    </div>
</div>
