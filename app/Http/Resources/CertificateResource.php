<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->event_id,
            'participant_id' => $this->participant_id,
            'certificate_id' => $this->certificate_id,
            'template' => $this->template,
            'file_path' => $this->pdf_path,
            'verify_url' => route('api.v1.certificates.verify', $this->certificate_id),
            'public_verify_url' => route('certificates.verify', $this->certificate_id),
            'generated_at' => $this->generated_at?->toISOString(),
            'emailed_at' => $this->emailed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'event' => new EventResource($this->whenLoaded('event')),
            'participant' => new ParticipantResource($this->whenLoaded('participant')),
        ];
    }
}
