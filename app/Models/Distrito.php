<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distrito extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'provincia_id',
    ];

    /**
     * Get the provincia that owns the distrito.
     */
    public function provincia(): BelongsTo
    {
        return $this->belongsTo(Provincia::class);
    }

    /**
     * Get the regiones for the distrito.
     */
    public function regiones(): HasMany
    {
        return $this->hasMany(Region::class);
    }

    /**
     * Get the registros for the distrito.
     */
    public function registros(): HasMany
    {
        return $this->hasMany(Registro::class);
    }
}
