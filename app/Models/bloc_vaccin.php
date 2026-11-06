<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bloc_vaccin extends Model
{
    public $table = 'bloc_vaccin';
    public $primary = ['id_bloc','id_vaccin'];
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'id_bloc',
        'id_vaccin',
    ];
    //
    public function bloc()
    {
        return $this->belongsTo(bloc::class, 'id_bloc', 'id_bloc');
    }
    public function vaccin()
    {
        return $this->belongsTo(vaccin::class, 'id_vaccin', 'id_vaccin');
    }
}
