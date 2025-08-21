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
        Schema::create('clientes', function (Blueprint $table) {
        $table->id(); 
        $table->string('nombreCompleto', 100);
        $table->string('identificacion', 20)->unique()->nullable();
        $table->string('telefono', 15);
        $table->string('correo', 80)->unique();
        $table->string('direccion', 150)->nullable();
        $table->date('fechaRegistro')->default(DB::raw('CURRENT_DATE'));
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
