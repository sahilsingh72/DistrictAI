<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $table = 'trainer_mst';
    protected $primaryKey = 'id';
    protected $fillable = [
        'trainer_name',
        'email',
        'phone'
    ];

    public function districts()
    {
        return $this->belongsToMany(District::class,'trainer_districts','trainer_id','district_id');
    }
}