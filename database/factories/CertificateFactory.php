<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'participant_id' => Participant::factory(),
            'certificate_id' => 'CERT-'.Str::upper(Str::random(10)),
            'template' => fake()->randomElement(['theme_1', 'theme_2', 'theme_3']),
            'pdf_path' => 'certificates/sample.pdf',
            'qr_code_svg' => '<svg></svg>',
            'generated_at' => now(),
        ];
    }
}
