<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $patient_id
 * @property int $dentist_id
 * @property string $date
 * @property string $time
 * @property string $type
 * @property string $observations
 * @property string $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'dentist_id',
        'date',
        'time',
        'type',
        'observations',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    const STATUSES = ['Agendado', 'Confirmado', 'Concluído', 'Cancelado'];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function dentist(): BelongsTo
    {
        return $this->belongsTo(Dentist::class);
    }

    public function treatment(): HasOne
    {
        return $this->hasOne(Treatment::class);
    }
}
