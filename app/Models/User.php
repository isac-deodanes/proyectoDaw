<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Added role attribute
        'matricula',
        'telefono',
        'direccion',
        'fecha_nacimiento',
    ];
    public function notas()
    {
        return $this->hasMany(\App\Models\Nota::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function getPromedioGlobalAttribute(): float
{
    // Obtenemos todas las planillas de notas del alumno
    $notas = $this->notas;

    // Si el alumno no tiene ninguna nota, su promedio es 0
    if ($notas->isEmpty()) {
        return 0;
    }

    $promediosPorMateria = $notas->map(function ($nota) {
        return $nota->promedio_final; // Aquí llamamos al accessor del modelo Nota
    });

    $promedioGlobal = $promediosPorMateria->avg();

    return round($promedioGlobal, 2);
}
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
