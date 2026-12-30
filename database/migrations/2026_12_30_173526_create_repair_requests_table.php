<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('repair_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('artisan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('craft');
            $table->string('area');
            $table->string('item_type');
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->enum('status', ['new', 'in_progress', 'completed'])->default('new');
            $table->text('artisan_reply')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_requests');
    }
};
