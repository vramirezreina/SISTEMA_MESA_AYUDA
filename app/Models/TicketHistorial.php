<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketHistorial extends Model
{
    use HasFactory;

    protected $table = 'ticket_historial';
    public $timestamps = false;

    protected $fillable = [
        'ticket_id', 'evento', 'detalle', 'fecha_hora',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
