<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'fecha',
        'soldier_id',
        'cuartel_id',
    ];

    public function soldier (): BelongsTo
    {
        return $this->belongsTo(Soldier::class);
    }

    public function cuartel (): BelongsTo
    {
        return $this->belongsTo(Cuartel::class);
    }
    
}
