<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horse_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('horse_id')->constrained('horses')->cascadeOnDelete();
            $table->string('author_lastname', 255);
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horse_notes');
    }
};
