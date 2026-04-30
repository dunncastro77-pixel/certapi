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
     * @param  Collection<int, Collection<string, mixed>>  $collection
     */
    public function collection(Collection $collection): void
    {
        $this->rows = $collection
            ->map(fn (Collection $row): array => $this->normalizeRow($row))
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

    /**
     * @param  Collection<string, mixed>  $row
     * @return array{first_name: string, last_name: string, email: string}
     */
    private function normalizeRow(Collection $row): array
    {
        $values = $row->mapWithKeys(function (mixed $value, string|int $heading): array {
            $normalizedHeading = (string) Str::of((string) $heading)
                ->lower()
                ->replace([' ', '-'], '_')
                ->replaceMatches('/[^a-z0-9_]/', '')
                ->trim('_');

            return [$normalizedHeading => trim((string) $value)];
        });

        $firstName = $this->firstFilledValue($values, ['first_name', 'firstname', 'given_name', 'given']);
        $lastName = $this->firstFilledValue($values, ['last_name', 'lastname', 'surname', 'family_name']);

        if ($firstName === '' || $lastName === '') {
            [$firstName, $lastName] = $this->splitFullName(
                $this->firstFilledValue($values, ['full_name', 'name', 'participant_name'])
            );
        }

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => Str::lower($this->firstFilledValue($values, ['gmail_address', 'gmail', 'email', 'email_address'])),
        ];
    }

    /**
     * @param  Collection<string, string>  $values
     * @param  list<string>  $keys
     */
    private function firstFilledValue(Collection $values, array $keys): string
    {
        foreach ($keys as $key) {
            $value = trim((string) $values->get($key, ''));

            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function splitFullName(string $fullName): array
    {
        $nameParts = preg_split('/\s+/', trim($fullName)) ?: [];

        if (count($nameParts) < 2) {
            return [$fullName, ''];
        }

        $lastName = array_pop($nameParts);

        return [implode(' ', $nameParts), $lastName];
    }
}
