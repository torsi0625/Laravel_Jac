<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Professore', function (Blueprint $table) {
            $table->increments('matricola');
            $table->string('nome', 50);
            $table->string('cognome', 50);
            $table->string('materia', 100);
            $table->date('data_nascita');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Professore');
    }
};
