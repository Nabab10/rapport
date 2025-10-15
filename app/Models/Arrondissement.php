<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Arrondissement extends Model
{
   use HasFactory, HasFactory, HasUuids;
 protected $fillable = [
         'id',
        'nom'
    ];
   public function rapports()
{
    return $this->hasMany(Rapport::class);
}

}
