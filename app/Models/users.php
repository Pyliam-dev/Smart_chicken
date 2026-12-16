<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    // Custom table and primary-key names used by this application.
    protected $table = 'user';
    protected $primaryKey = 'id_user';

    public $incrementing = true;
    public $timestamps = true;

    // Fields that may be populated by controller create/update operations.
    protected $fillable = [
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

    // Never expose the password hash in API JSON responses.
    protected $hidden = [
        'password_user',
    ];

    /**
     * Roles assigned to this user.
     */
    public function role()
    {
        return $this->belongsToMany(role::class, 'user_role', 'id_user', 'id_role', 'id_produit', 'id_commande');
    }
}
