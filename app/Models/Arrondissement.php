<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Arrondissement extends Model
{
    use HasFactory;

    public $incrementing = false; // UUID
    protected $keyType = 'string';
    protected $fillable = ['id', 'nom', 'commune_id'];

    protected static function boot()
    {
        parent::boot();

        // Générer l'UUID avant création
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = Str::uuid();
            }
        });
    }

    // Relation avec la commune
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }
    public function rapports()
{
    return $this->hasMany(Rapport::class);
}


    /**
     * Crée ou retourne un arrondissement par nom (insensible à la casse)
     */
    public static function firstOrCreateByName($name, $commune_id)
    {
        // Recherche insensible à la casse
        $arrondissement = self::where('commune_id', $commune_id)
            ->whereRaw('LOWER(nom) = ?', [strtolower($name)])
            ->first();

        if (!$arrondissement) {
            $arrondissement = self::create([
                'nom' => $name,
                'commune_id' => $commune_id,
            ]);
        }

        return $arrondissement;
    }

    /**
     * Vérifie si un arrondissement existe déjà pour une commune (insensible à la casse)
     */
    public static function existsByName($name, $commune_id)
    {
        return self::where('commune_id', $commune_id)
            ->whereRaw('LOWER(nom) = ?', [strtolower($name)])
            ->exists();
    }
}
