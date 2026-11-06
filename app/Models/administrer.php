<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class administrer extends Model
{
    public $table = ['bloc','vaccin'];
    public $primary = ['id_bloc','id_vaccin'];
    private $incrementing = true;
    private $timestamps = true;
    public $fillable = 
    [
        'id_bloc',
        'id_vaccin',
    ];
    //
    public function user()
    {
        return $this->belongsTo(User::class, 'id_bloc', 'id_bloc');
    }
    public function role()
    {
        return $this->belongsTo(role::class, 'id_vaccin', 'id_vaccin');
    }
}
