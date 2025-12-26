<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Subscription; // Asegúrate de importar el modelo Subscription
use App\Models\Evaluation;   // Asumo que este modelo existe por la función evaluations()
use App\Models\Course;      // Asumo que este modelo existe por la función courses()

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
        'is_admin', // Asumo que esto se usa para el middleware
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'is_admin' => 'boolean', 
        ];
    }

    /**
     * Un usuario puede realizar muchas evaluaciones.
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    // --- RELACIONES PARA CURSOS (NUEVAS) ---

    /**
     * Un usuario tiene muchas suscripciones.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Obtiene los cursos a los que el usuario está suscrito.
     * Usamos BelongsToMany a través de la tabla 'subscriptions'.
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'subscriptions', 'user_id', 'course_id')
                    // Esto permite acceder a los campos de la tabla pivote (status, dates)
                    ->withPivot('status', 'start_date', 'end_date')
                    // Importante: Filtramos por el estado 'active' por defecto. 
                    // Si el perfil del usuario solo debe ver cursos activos, manten esta línea.
                    ->wherePivot('status', 'active') 
                    ->withTimestamps();
    }
}