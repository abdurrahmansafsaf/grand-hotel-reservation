<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $column = DB::selectOne(
            "SHOW COLUMNS FROM reservations LIKE 'status'"
        );

        $type = substr($column->Type, 0, -1);

        DB::statement(
            "ALTER TABLE reservations
             MODIFY COLUMN status {$type},'rejected')
             NOT NULL DEFAULT 'pending'"
        );
    }

    public function down(): void
    {
        DB::table('reservations')
            ->where('status', 'rejected')
            ->update(['status' => 'cancelled']);

        $column = DB::selectOne(
            "SHOW COLUMNS FROM reservations LIKE 'status'"
        );

        $type = str_replace(",'rejected'", "", $column->Type);

        DB::statement(
            "ALTER TABLE reservations
             MODIFY COLUMN status {$type}
             NOT NULL DEFAULT 'pending'"
        );
    }
};