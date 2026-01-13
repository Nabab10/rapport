<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Commune extends Model {
    use HasFactory;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','nom','departement_id'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) $model->id = Str::uuid();
        });
    }

    public function departement() {
        return $this->belongsTo(Departement::class);
    }

    public function arrondissements() {
        return $this->hasMany(Arrondissement::class);
    }

    // Création automatique si inexistante
    public static function firstOrCreateByName($name, $departement_id) {
        return self::firstOrCreate(
            ['nom' => $name, 'departement_id' => $departement_id]
        );
    }
}
