<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Agregar columna stock si no existe
            if (!Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->default(0);
            }

            // Agregar columna user_id con clave foránea, solo si no existe
            if (!Schema::hasColumn('products', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained();
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stock');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
