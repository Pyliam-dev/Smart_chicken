<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class user_role extends Model
{
    public $table = ['user','role'];
    public $primary = ['id_user','id_role'];
    private $incrementing = true;
    private $timestamps = true;
    public $fillable = 
    [
        'id_user',
        'id_role',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function role()
    {
        return $this->belongsTo(role::class, 'id_role', 'id_role');
    }
    //


}
