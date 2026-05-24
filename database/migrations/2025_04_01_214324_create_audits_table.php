<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Usuario que realizó la acción
            $table->string('action'); // Acción realizada (creación, actualización, eliminación, etc.)
            $table->string('model_type'); // Tipo de modelo afectado (User, Role, etc.)
            $table->unsignedBigInteger('model_id'); // ID del modelo afectado
            $table->json('changes')->nullable(); // Guarda los cambios en formato JSON
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('audits');
    }
}
