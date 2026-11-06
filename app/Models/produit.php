<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produit extends Model
{
    protected $table = 'produit';
    protected $primary = 'id_produit';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable= [
        'id_produit',
        'label_produit',
        'description_produit',
        'type_produit',
        'quantite_produit',
        'prix_produit',
        'id_user',
        'id_bloc',

    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function bloc()
    {
        return $this->belongsTo(bloc::class, 'id_bloc', 'id_bloc');
    }
    //
}
