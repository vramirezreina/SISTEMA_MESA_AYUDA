<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = ['tipo', 'descripcion', 'archivo', 'usuario_creador_id', 'usuario_asignado_id', 'estado'];

    public function creador()
    {
        return $this->belongsTo(User::class, 'usuario_creador_id');
    }

    public function asignado()
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    public function historial()
    {
        return $this->hasMany(\App\Models\TicketHistorial::class);
    }

    public function auditorias()
    {
        return $this->hasMany(\App\Models\HistorialTicket::class);
    }

    public static function tiposConDescripcion()
    {
        return [
            'Hardware',
            'Software',
            'Red'
        ];
    }


}