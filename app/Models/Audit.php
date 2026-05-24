<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Exports\LogsExport;

class Audit extends Model
{
    use HasFactory;

    protected $table = 'audits'; // Nombre correcto de la tabla

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'changes',
    ];

    protected $casts = [
        'changes' => 'array', // Asegura que 'changes' se convierta en un array automáticamente
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
