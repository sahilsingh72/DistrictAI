<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'official_id',

        'q1','q2','q3','q4','q5',
        'q6','q7','q8','q9','q10',
        'q11','q12','q13','q14','q15',
        'q16','q17','q18','q19','q20'
    ];

    /**
     * Relationship: Rating belongs to Official
     */
    public function official()
    {
        return $this->belongsTo(Official::class);
    }

    /**
     * Calculate overall average
     */
    public function getAverageAttribute()
    {
        $total = 0;
        $count = 0;

        for ($i = 1; $i <= 20; $i++) {
            if ($this->{'q'.$i} !== null) {
                $total += $this->{'q'.$i};
                $count++;
            }
        }

        return $count > 0 ? round($total / $count, 2) : 0;
    }
}