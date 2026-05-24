<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TicketsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $creador;
    protected $estado;
    protected $tipo;
    protected $rango;

    public function __construct($creador = null, $estado = null, $tipo = null, $rango = null)
    {
        $this->creador = $creador;
        $this->estado = $estado;
        $this->tipo = $tipo;
        $this->rango = $rango;
    }

    public function collection()
    {
        $query = Ticket::with(['creador', 'asignado']);

        if ($this->creador) {
            $query->where('usuario_creador_id', $this->creador);
        }

        if ($this->estado) {
            $query->where('estado', $this->estado);
        }

        if ($this->tipo) {
            $query->where('tipo', $this->tipo);
        }

        if ($this->rango) {
            $fechaInicio = now();

            switch ($this->rango) {
                case 'mensual':
                    $fechaInicio->subMonth();
                    break;
                case 'bimensual':
                    $fechaInicio->subMonths(2);
                    break;
                case 'trimestral':
                    $fechaInicio->subMonths(3);
                    break;
                case 'semestral':
                    $fechaInicio->subMonths(6);
                    break;
            }

            $query->where('created_at', '>=', $fechaInicio);
        }

        return $query->get()->map(function ($ticket) {
            return [
                'ID' => $ticket->id,
                'Asunto' => $ticket->asunto,
                'Tipo' => ucfirst($ticket->tipo),
                'Estado' => ucfirst($ticket->estado),
                'Creador' => $ticket->creador?->name ?? 'N/A',
                'Asignado a' => $ticket->asignado?->name ?? 'Sin asignar',
                'Fecha de creación' => $ticket->created_at->timezone('America/Bogota')->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Asunto',
            'Tipo',
            'Estado',
            'Creador',
            'Asignado a',
            'Fecha de creación',
        ];
    }
}
