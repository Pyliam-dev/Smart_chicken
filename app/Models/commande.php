<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class commande extends Model
{
    protected $table = 'commande';
    protected $primary = 'id_commande';
    public $incrementing=true;
    public $timestampstrue=true;
    protected $fillable = [
        'id_commande',
        'date_commande',
        'statut_commande',
        'total_commande',
        'id_user',

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }


    //
}
