<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property float $value
 * @property int $estimated_time
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Procedure extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'value',
        'estimated_time',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'estimated_time' => 'integer',
    ];

    public function treatments(): HasMany
    {
        return $this->hasMany(Treatment::class);
    }
}
