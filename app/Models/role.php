<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role extends Model
{
    protected $table = 'role';
    protected $primary = 'id_role';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable= [
        'id_role',
        'label_role',
    ];
    //
    public function user()
    {
        return $this->belongsToMany(role::class, 'user_role', 'id_user', 'role_permission', 'id_permission');
    }
}
