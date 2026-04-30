<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'event_date',
        'description',
        'organizer_name',
        'max_participants',
        'generated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'generated_at' => 'datetime',
        ];
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, function (Builder $builder, string $searchTerm): void {
            $builder->where(function (Builder $nestedQuery) use ($searchTerm): void {
                $nestedQuery
                    ->where('title', 'like', '%'.$searchTerm.'%')
                    ->orWhere('organizer_name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('description', 'like', '%'.$searchTerm.'%');
            });
        });
    }

    public function remainingSlots(): int
    {
        $participantCount = (int) ($this->participants_count ?? $this->participants()->count());

        return max(0, $this->max_participants - $participantCount);
    }

    public function hasGeneratedCertificates(): bool
    {
        $participantCount = (int) ($this->participants_count ?? $this->participants()->count());
        $certificateCount = (int) ($this->certificates_count ?? $this->certificates()->count());

        return $this->generated_at !== null || ($participantCount > 0 && $participantCount === $certificateCount);
    }

    public function statusLabel(): string
    {
        if ($this->hasGeneratedCertificates()) {
            return 'Generated';
        }

        return 'Pending';
    }
}
