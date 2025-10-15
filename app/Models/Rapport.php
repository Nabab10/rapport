<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rapport extends Model
{
    use HasFactory, HasFactory, HasUuids;

    protected $fillable = [
        'id',
        'original_name',
        'file_word',
        'download_url_word',
        'type',
        'description',
        'date',
        'arrondissement_id'
,    ];

    public function arrondissement()
    {
        return $this->belongsTo(Arrondissement::class);
    }

}
