<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bloc extends Model
{
    protected $table = 'bloc';
    protected $primary = 'id_bloc';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable= [
        'id_bloc',
        'label_bloc',
    ];
    //

    public function produit()
    {
        return $this->hasMany(produit::class, 'id_bloc', 'id_bloc');
    }
}
