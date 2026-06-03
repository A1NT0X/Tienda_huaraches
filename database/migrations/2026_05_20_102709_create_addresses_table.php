<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('alias')->nullable(); // ej: "Casa", "Oficina"
            $table->string('street'); // calle
            $table->string('number'); // número exterior
            $table->string('interior')->nullable(); // número interior
            $table->string('colony'); // colonia
            $table->string('city'); // ciudad
            $table->string('state'); // estado
            $table->string('zip_code', 10); // código postal
            $table->string('country')->default('México');
            $table->string('phone')->nullable(); // teléfono de contacto
            $table->boolean('is_default')->default(false); // dirección por defecto
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('addresses');
    }
};