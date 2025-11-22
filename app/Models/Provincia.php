<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provincia extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Get the distritos for the provincia.
     */
    public function distritos(): HasMany
    {
        return $this->hasMany(Distrito::class);
    }

    /**
     * Get the registros for the provincia.
     */
    public function registros(): HasMany
    {
        return $this->hasMany(Registro::class);
    }
}
