<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handover_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('borrow_request_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('type', 20);
            $table->string('condition', 20);
            $table->text('notes')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->unique(['borrow_request_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_records');
    }
};
