<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

// Agregar imports necesarios
use Illuminate\Support\Facades\Auth;
use App\Models\Audit;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        
    ];

    protected $dates = ['fecha_inicio', 'fecha_fin'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    
    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'email_verified_at' => 'datetime',
    ];
    
    /**
     * Registrar eventos de auditoría
     */

    public function tickets()
        {
            return $this->hasMany(Ticket::class, 'usuario_asignado_id');
        }

    protected static function boot()
    {
        parent::boot();
    
        // Registrar creación de usuarios
        static::created(function ($user) {
            Audit::create([
                'user_id' => Auth::id(),
                'action' => 'creado',
                'model_type' => get_class($user),
                'model_id' => $user->id,
                'changes' => json_encode($user->toArray()),
            ]);
        });

        // Registrar actualización de usuarios
        static::updated(function ($user) {
            Audit::create([
                'user_id' => Auth::id(),
                'action' => 'actualizado',
                'model_type' => get_class($user),
                'model_id' => $user->id,
                'changes' => json_encode($user->getChanges()),
            ]);
        });

        // Registrar eliminación de usuarios
        static::deleted(function ($user) {
            Audit::create([
                'user_id' => Auth::id(),
                'action' => 'eliminado',
                'model_type' => get_class($user),
                'model_id' => $user->id,
                'changes' => json_encode($user->toArray()),
            ]);
        });
    }
}
