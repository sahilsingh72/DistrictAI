<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    protected $table = 'officials_mst';

    protected $fillable = [
        'dist_id',
        'official_name',
        'designation',
        'department',
        'email',
        'phone',
        'status',
    ];

    public function district()
    {
        return $this->belongsTo(District::class, 'dist_id', 'DSM_DSCD');
    }

    public function feedbackRating()
    {
        return $this->hasOne(FeedbackRating::class, 'official_id');
    }
    public function surveyResponse()
    {
        return $this->hasOne(SurveyResponse::class, 'official_id');
    }
}