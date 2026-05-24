<?php

namespace App\Exports;

use App\Models\Audit;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LogsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Audit::latest()->get(['id', 'user_id', 'action', 'model_type', 'model_id', 'changes', 'created_at']);
    }

    public function headings(): array
    {
        return ["ID", "Usuario", "Acción", "Modelo", "ID Modelo", "Cambios", "Fecha"];
    }

    public function map($log): array
{
    $cambios = json_decode($log->changes, true) ?? [];

    // Convertimos los cambios a un formato legible
    $cambiosTexto = collect($cambios)->map(function ($value, $field) {
        if (is_array($value)) {
            $oldValue = $value[0] ?? 'N/A';
            $newValue = $value[1] ?? 'N/A';

            // Si el campo es una fecha, se formatea
            if (in_array($field, ['fecha_inicio', 'fecha_fin'])) {
                $oldValue = $oldValue ? \Carbon\Carbon::parse($oldValue)->format('d/m/Y H:i') : 'N/A';
                $newValue = $newValue ? \Carbon\Carbon::parse($newValue)->format('d/m/Y H:i') : 'N/A';
            }

            // Si el campo es estado, se muestra con etiquetas más claras
            if ($field == 'estado') {
                $oldValue = $oldValue == 'activo' ? 'Activo' : 'Inactivo';
                $newValue = $newValue == 'activo' ? 'Activo' : 'Inactivo';
            }

            return ucfirst($field) . ": " . $oldValue . " → " . $newValue;
        }
        return ucfirst($field) . ": " . $value;
    })->implode("\n"); // Cada cambio en una nueva línea

    return [
        $log->id,
        $log->user?->name ?? 'Desconocido',
        ucfirst($log->action),
        optional(app($log->model_type)::find($log->model_id))->name ?? 'Desconocido',
        $cambiosTexto, // Cambios en formato legible en lugar de JSON crudo
        $log->created_at->format('d/m/Y H:i'),
    ];
}

}
