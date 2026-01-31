<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
   public function up(): void
   {
       Schema::table('horses', function (Blueprint $table) {
           $table->integer('age')->nullable();
           $table->string('breed')->nullable();
       });
   }
   public function down(): void
   {
       Schema::table('horses', function (Blueprint $table) {
           $table->dropColumn(['age', 'breed']);
       });
   }
};
