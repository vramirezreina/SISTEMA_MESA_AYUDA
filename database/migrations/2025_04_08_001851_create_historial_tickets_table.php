<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   
    public function up()
    {
        Schema::create('historial_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->string('evento'); // ejemplo: creado, asignado, estado cambiado
            $table->text('detalle')->nullable(); // Detalle específico
            $table->foreignId('usuario_id')->nullable()->constrained('users'); // Quién lo hizo
            $table->timestamp('fecha_hora')->useCurrent();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historial_tickets');
    }
}
