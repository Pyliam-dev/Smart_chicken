<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{   
    protected $table = 'user';
    protected $primary_key = 'id_user';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable= [
        'id_user',
        'nom_user',
        'prenom_user',
        'email_user',
        'password_user',
        'sexe_user',
        'phone_user',
        'login_user',
        'status_user',

    ];
    public function role()
    {
        return $this->belongsToMany(role::class, 'user_role', 'id_user', 'id_role', 'id_produit', 'id_commande');
    }
    
    //
}
