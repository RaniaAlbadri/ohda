<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement('
            ALTER TABLE handover_records
            MODIFY COLUMN occurred_at
            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ');
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement('
            ALTER TABLE handover_records
            MODIFY COLUMN occurred_at
            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ON UPDATE CURRENT_TIMESTAMP
        ');
    }
};
