<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'summer_vacation_special',
            'winter_vacation_special',
            'monsoon_special',
        ];

        $missing = array_values(array_filter(
            $columns,
            static fn (string $column): bool => !Schema::hasColumn('packages', $column)
        ));

        if ($missing === []) {
            return;
        }

        Schema::table('packages', function (Blueprint $table) use ($missing): void {
            foreach ($missing as $column) {
                $table->boolean($column)->default(false);
            }
        });
    }

    public function down(): void
    {
        // A rollback must not remove pre-existing flags or saved season selections.
        throw new \RuntimeException('This additive migration is forward-only to preserve seasonal package data.');
    }
};
