<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ParticipantsImport implements SkipsEmptyRows, ToCollection, WithHeadingRow
{
    use Importable;

    /**
     * @var array<int, array{first_name: string, last_name: string, email: string}>
     */
    private array $rows = [];

    /**
     * @param Collection<int, Collection<string, mixed>> $collection
     */
    public function collection(Collection $collection): void
    {
        $this->rows = $collection
            ->map(function (Collection $row): array {
                return [
                    'first_name' => trim((string) $row->get('first_name')),
                    'last_name' => trim((string) $row->get('last_name')),
                    'email' => Str::lower(trim((string) $row->get('gmail_address', $row->get('email')))),
                ];
            })
            ->filter(fn (array $row) => $row['first_name'] !== '' && $row['last_name'] !== '' && str_ends_with($row['email'], '@gmail.com'))
            ->unique('email')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{first_name: string, last_name: string, email: string}>
     */
    public function rows(): array
    {
        return $this->rows;
    }
}
