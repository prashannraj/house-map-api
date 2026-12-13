<?php

namespace App\Services;

use App\Models\Modules\SystemConfiguration\Models\NumberingConfiguration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ReferenceNumberAllocator
{
    public function allocate(
        string $category,
        string $scopeKey,
        string $resetKey,
        ?string $municipalityId = null,
        ?string $organizationId = null,
        ?string $wardId = null,
    ): string {
        if (trim($scopeKey) === '' || trim($resetKey) === '') {
            throw new InvalidArgumentException('Scope and reset keys are required.');
        }

        return DB::transaction(function () use ($category, $scopeKey, $resetKey, $municipalityId, $organizationId, $wardId): string {
            $configuration = NumberingConfiguration::query()
                ->where('category', $category)
                ->where('is_active', true)
                ->where(function ($query) use ($municipalityId): void {
                    $query->whereNull('municipality_id')
                        ->orWhere('municipality_id', $municipalityId);
                })
                ->where(function ($query) use ($organizationId): void {
                    $query->whereNull('organization_id')
                        ->orWhere('organization_id', $organizationId);
                })
                ->where(function ($query) use ($wardId): void {
                    $query->whereNull('ward_id')
                        ->orWhere('ward_id', $wardId);
                })
                ->orderByRaw('municipality_id IS NULL, organization_id IS NULL, ward_id IS NULL')
                ->lockForUpdate()
                ->first();

            if (! $configuration) {
                throw new InvalidArgumentException("No active numbering configuration exists for category: {$category}");
            }

            $sequence = DB::table('reference_sequences')
                ->where('numbering_configuration_id', $configuration->id)
                ->where('scope_key', $scopeKey)
                ->where('reset_key', $resetKey)
                ->lockForUpdate()
                ->first();

            $nextValue = $configuration->initial_value;

            if ($sequence) {
                $nextValue = (int) $sequence->next_value;
                DB::table('reference_sequences')
                    ->where('id', $sequence->id)
                    ->update([
                        'next_value' => $nextValue + 1,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('reference_sequences')->insert([
                    'id' => (string) Str::uuid7(),
                    'numbering_configuration_id' => $configuration->id,
                    'scope_key' => $scopeKey,
                    'reset_key' => $resetKey,
                    'next_value' => $nextValue + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $number = str_pad((string) $nextValue, (int) $configuration->padding_width, '0', STR_PAD_LEFT);
            $separator = $configuration->separator ?? '';
            $prefix = $configuration->prefix ?? '';

            return $prefix === '' ? $number : $prefix.$separator.$number;
        });
    }
}
