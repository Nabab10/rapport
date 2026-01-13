<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Departement extends Model {
    use HasFactory;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','nom'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->id) $model->id = Str::uuid();
        });
    }

    public function communes() {
        return $this->hasMany(Commune::class);
    }
}
