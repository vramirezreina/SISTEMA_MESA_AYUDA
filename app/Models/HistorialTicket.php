<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialTicket extends Model
{
    protected $fillable = ['ticket_id', 'evento', 'detalle', 'usuario_id', 'fecha_hora'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
