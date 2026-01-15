<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class General extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = Str::uuid();
            }
        });
    }

    protected $fillable = [
        'arrondissement_id',
        'commune',
        'departement',
        'client',
        'pays',
        'type_zone',
        'date_debut',
        'date_fin',
        'heure_debut_matine',
        'heure_fin_matine',
        'heure_debut_soiree',
        'heure_fin_soiree',
        'objet_campagne',
        'operateur_concerne',
        'date_mesures',
        'tranche_horaire_mesures',
        'statut',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_mesures' => 'date',
    ];


    public function arrondissement()
    {
        return $this->belongsTo(Arrondissement::class);
    }
}
