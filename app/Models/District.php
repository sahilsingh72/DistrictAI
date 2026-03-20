<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'dst_mst01'; // table name from SQL file
    protected $primaryKey = 'DSM_DSCD'; // primary key
    public $incrementing = false; // because DSM_DSCD is not auto-increment
    protected $keyType = 'string'; // if DSM_DSCD is varchar, use string, else int
    public $timestamps = false;
    protected $fillable = [
        'DSM_DSCD',
        'DSM_STCD',
        'DSM_DSNM',
        'DSM_training_date',
        'participant_count',
        'DSM_ZONEID',
        'confirmation_path', 
        'confirmation_url',
    ];

    public function trainingUploads()
    {
        return $this->hasMany(TrainingUpload::class, 'dist_id', 'DSM_DSCD');
    }
    public function coordinators()
    {
        return $this->hasMany(Coordinator::class, 'dist_id', 'DSM_DSCD');
    }
    public function trainers()
    {
        return $this->belongsToMany(Trainer::class, 'trainer_districts', 'district_id', 'trainer_id');
    }

}
