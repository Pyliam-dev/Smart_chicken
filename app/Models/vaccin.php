<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vaccin extends Model
{
    protected $table = 'vaccin';
    protected $primary = 'id_vaccin';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable= [
        'id_vaccin',
        'label_vaccin',
    ];
    //
}
