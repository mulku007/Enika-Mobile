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
    Schema::create('actualities', function (Blueprint $table) {
        $table->string('id_actuality', 50)->primary();
        $table->string('titre', 50);
        $table->date('date');
        $table->string('images'); 
        $table->longText('description'); 
        $table->timestamps();
    });
}

/**
 * Reverse the migrations.
 */
public function down(): void
{
    Schema::dropIfExists('actualities');
}

};
