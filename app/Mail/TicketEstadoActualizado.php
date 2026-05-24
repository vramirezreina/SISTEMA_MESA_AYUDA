<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class TicketEstadoActualizado extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $usuario;


    public function __construct(Ticket $ticket, $usuario)
    {
        $this->ticket = $ticket;
        $this->usuario = $usuario;
     
    }

    public function build()
    {
        return $this->subject('El estado del ticket #' . $this->ticket->id . ' ha sido actualizado')
                    ->view('emails.ticket_estado_actualizado')
                    ->with([
                        'ticket' => $this->ticket,
                        'usuario' => $this->usuario,
                    ]);

        
    }
}
