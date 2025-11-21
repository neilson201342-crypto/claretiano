<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ufs', function (Blueprint $table) {
            $table->id();
            $table->string('sigla', 2)->unique(); // UF (RR, SP, etc.)
            $table->string('nome', 50);           // Nome do estado
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ufs');
    }
};