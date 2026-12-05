<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The volunteer / blood-donor sign-up code saves these columns, but no migration ever created them
 * (they were added by hand on the live database). Add whichever are missing; skip those that exist.
 */
return new class extends Migration
{
    private array $columns = [
        'division' => 'string',
        'district' => 'string',
        'upazila' => 'string',
        'address' => 'text',
        'edu_qual' => 'string',
        'password' => 'string',
    ];

    public function up(): void
    {
        foreach ($this->columns as $name => $type) {
            if (!Schema::hasColumn('blood_doners', $name)) {
                Schema::table('blood_doners', function (Blueprint $table) use ($name, $type) {
                    $table->{$type}($name)->nullable();
                });
            }
        }

        // The sign-up code never fills `area` or may skip `gender`, so they must accept NULL.
        foreach (['area' => 'varchar(55)', 'gender' => 'varchar(20)'] as $name => $type) {
            if (Schema::hasColumn('blood_doners', $name)) {
                DB::statement("ALTER TABLE `blood_doners` MODIFY `{$name}` {$type} NULL");
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty: these columns may hold live data on servers where they already existed.
    }
};
