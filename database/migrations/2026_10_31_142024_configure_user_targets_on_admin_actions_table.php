<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('item_id')
                ->nullable()
                ->change();

            $table->foreignId('target_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('target_user_name')->nullable();
        });
    }

    public function down(): void
    {
        // منع التراجع إذا كان سيحذف سجلات إجراءات الحسابات.
        if (DB::table('admin_actions')->whereNull('item_id')->exists()) {
            throw new \RuntimeException(
                'Cannot roll back while user administration records exist.'
            );
        }

        Schema::table('admin_actions', function (Blueprint $table) {
            $table->dropForeign(['target_user_id']);
            $table->dropColumn([
                'target_user_id',
                'target_user_name',
            ]);
        });

        Schema::table('admin_actions', function (Blueprint $table) {
            $table->unsignedBigInteger('item_id')
                ->nullable(false)
                ->change();
        });
    }
};
