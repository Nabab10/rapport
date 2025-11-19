<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PointStatique extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'nom',
        'latitude',
        'longitude',
        'session_id',
        'rapport_id',
    ];

    public function rapport()
    {
        return $this->belongsTo(Rapport::class);
    }
}
