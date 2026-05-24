<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsuariosExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $estado;
    protected $rol;

    public function __construct($estado = null, $rol = null)
    {
        $this->estado = $estado;
        $this->rol = $rol;
    }

    public function collection()
    {
        $query = User::with('roles');

        if ($this->estado) {
            $query->where('estado', $this->estado);
        }

        if ($this->rol) {
            $query->whereHas('roles', function ($q) {
                $q->where('name', $this->rol);
            });
        }

        return $query->get()->map(function ($user) {
            return [
                'Nombre' => $user->name,
                'Correo' => $user->email,
                'Rol' => $user->getRoleNames()->implode(', '),
                'Fecha de registro' => $user->created_at->timezone('America/Bogota')->format('d/m/Y H:i'),
                'Fecha inicio' => $user->fecha_inicio ? $user->fecha_inicio->format('d/m/Y') : 'N/A',
                'Fecha fin' => $user->fecha_fin ? $user->fecha_fin->format('d/m/Y') : 'N/A',
                'Estado' => $user->estado == 'activo' ? '✅ Activo' : '❌ Inactivo',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Correo',
            'Rol',
            'Fecha de registro',
            'Fecha inicio',
            'Fecha fin',
            'Estado',
        ];
    }
}
