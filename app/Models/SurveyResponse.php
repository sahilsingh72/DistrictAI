<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    protected $fillable = [

        'official_id',

        'computer_proficiency',
        'tools_used',
        'excel_usage',
        'heard_ai',
        'familiar_terms',
        'used_ai_tool',
        'ai_tools_used',

        'time_consuming_tasks',
        'work_challenges',
        'weekly_drafting_time',

        'interest_areas',
        'ai_improves_productivity',

        'aware_risks',
        'prior_ai_training',

        'drafting_communication',
        'excel_data_handling',
        'understanding_ai',
        'digital_tool_usage'
    ];

    protected $casts = [
        'tools_used' => 'array',
        'familiar_terms' => 'array',
        'ai_tools_used' => 'array',
        'time_consuming_tasks' => 'array',
        'work_challenges' => 'array',
        'interest_areas' => 'array',
        'aware_risks' => 'array',
        'excel_usage' => 'array',
    ];

    public function official()
    {
        return $this->belongsTo(Official::class);
    }
}