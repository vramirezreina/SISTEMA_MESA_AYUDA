<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['Hardware', 'Software', 'Red']);
            $table->text('descripcion');
            $table->string('archivo')->nullable();
            $table->foreignId('usuario_creador_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('usuario_asignado_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('estado', ['abierto', 'pendiente', 'resuelto', 'cerrado'])->default('abierto');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};