<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('game');
            $table->text('description')->nullable();
            $table->text('rules')->nullable();
            $table->string('format')->default('single_elimination');
            $table->string('banner')->nullable();
            $table->string('prize_pool')->default('0 €');
            $table->decimal('entry_fee', 8, 2)->default(0.00);
            $table->boolean('is_vip')->default(false);
            $table->integer('max_participants')->default(8);
            $table->dateTime('start_date');
            $table->string('status')->default('open'); // draft, open, in_progress, completed, cancelled
            $table->foreignId('winner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
