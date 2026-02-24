<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coordinator extends Model
{
    protected $table = 'coordinator_mst';
    protected $primaryKey = 'coordinator_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'coordinator_name',
        'email',
        'phone',
        'whatsapp_number',
        'dist_id',
        'address',
        'pincode',
        'user_id',
        'highest_qual',
        'cv',
        'education_certificates',
        'photo',
        'aadhar_card',
    ];

    protected $casts = [
        'education_certificates' => 'array',
    ];

    public function setCoordinatorNameAttribute($value)
    {
        $this->attributes['coordinator_name'] = ucwords(strtolower($value));
    }

    public function setAddressAttribute($value)
    {
        $this->attributes['address'] = ucwords(strtolower($value));
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'dist_id', 'DSM_DSCD');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
