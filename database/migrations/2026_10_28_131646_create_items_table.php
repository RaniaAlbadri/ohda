<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->text('description');

            // new, good, used
            $table->string('condition', 20)->default('good');

            // published, paused, archived
            $table->string('status', 20)->default('published');

            $table->string('pickup_area', 150);
            $table->text('usage_rules')->nullable();
            $table->unsignedSmallInteger('max_borrow_days')->default(7);

            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
