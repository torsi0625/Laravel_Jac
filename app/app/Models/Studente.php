<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studente extends Model
{
    protected $table = 'Studente';
    protected $primaryKey = 'matricola';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'cognome',
        'data_nascita',
    ];
}
