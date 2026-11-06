<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class permission extends Model
{
    protected $table = 'permission';
    protected $primary = 'id_permission';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable= [
        'id_permission',
        'label_permission',
    ];
    //
}
