<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'title' => $this->title,
            'event_date' => $this->event_date?->toDateString(),
            'description' => $this->description,
            'organizer_name' => $this->organizer_name,
            'max_participants' => $this->max_participants,
            'participants_count' => $this->whenCounted('participants'),
            'certificates_count' => $this->whenCounted('certificates'),
            'remaining_slots' => $this->whenCounted('participants', fn (): int => $this->remainingSlots()),
            'status' => $this->whenCounted('certificates', fn (): string => $this->statusLabel()),
            'generated_at' => $this->generated_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'participants' => ParticipantResource::collection($this->whenLoaded('participants')),
            'certificates' => CertificateResource::collection($this->whenLoaded('certificates')),
        ];
    }
}
