<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    /**
     * Estados permitidos para las tareas.
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';

    /**
     * Prioridades disponibles.
     */
    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';

    protected $fillable = [
        'title',
        'description',
        'priority',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relación: una tarea pertenece a un usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Filtrar tareas por estado.
     */
    public function scopeStatus(
        Builder $query,
        ?string $status
    ): Builder {
        return $query->when(
            $status && $status !== 'all',
            fn (Builder $query) => $query->where('status', $status)
        );
    }

    /**
     * Filtrar tareas por prioridad.
     */
    public function scopePriority(
        Builder $query,
        ?string $priority
    ): Builder {
        return $query->when(
            $priority && $priority !== 'all',
            fn (Builder $query) => $query->where('priority', $priority)
        );
    }

    /**
     * Buscar tareas por título o descripción.
     */
    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        return $query->when(
            $search,
            function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%");
                });
            }
        );
    }

    /**
     * Obtener únicamente tareas vencidas.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PENDING)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString());
    }

    /**
     * Ordenar tareas.
     */
    public function scopeSort(
        Builder $query,
        ?string $sortBy = 'created_at',
        ?string $direction = 'desc'
    ): Builder {

        $allowedColumns = [
            'created_at',
            'due_date',
            'priority',
        ];

        $sortBy = in_array($sortBy, $allowedColumns, true)
            ? $sortBy
            : 'created_at';

        $direction = strtolower($direction ?? 'desc') === 'asc'
            ? 'asc'
            : 'desc';

        if ($sortBy === 'priority') {
            return $query->orderByRaw(
                "CASE priority
                    WHEN 'low' THEN 1
                    WHEN 'medium' THEN 2
                    WHEN 'high' THEN 3
                END {$direction}"
            );
        }

        return $query->orderBy($sortBy, $direction);
    }
}
