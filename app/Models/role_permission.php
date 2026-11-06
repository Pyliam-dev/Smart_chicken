<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role_permission extends Model
{
    public $table = ['role', 'permission'];
    public $primary = ['id_role', 'id_permission'];
    private $incrementing = true;
    private $timestamps = true;
    public $fillable = 
    [
        'id_role',
        'id_permission',

    ];
    //
    public function role()
    {
        return $this->belongsTo(role::class, 'id_role', 'id_role');
    }
    public function permission()
    {
        return $this->belongsTo(permission::class, 'id_permission', 'id_permission');
    }
}
