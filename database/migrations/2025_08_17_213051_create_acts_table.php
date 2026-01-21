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
        Schema::create('acts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('length')->min(1)->max(50); // length of act in entries
            $table->foreignId('play_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('act_user', function (Blueprint $table) {
            $table->integer('act_id');
            $table->integer('user_id');
            $table->primary(['act_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acts');
    }
};
