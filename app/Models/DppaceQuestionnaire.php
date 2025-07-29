<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DppaceQuestionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'position', 'experience', 'gender', 'age_bracket', 'education_level',
        'aud1', 'aud2', 'aud3', 'aud4', 'usability_comment',
        'sca1', 'sca2', 'sca3', 'unnecessary_data_comment',
        'laa1', 'laa2', 'laa3', 'laa4',
        'coc1', 'coc2', 'coc3', 'dppat1', 'dppat2', 'dppat3', 'dppat4', 'template_comment',
        'lda1', 'lda2', 'lda3',
        'edu1', 'edu2', 'edu3', 'understanding_comment', 'quiz_usefulness', 'badge_motivation',
        'forum_feedback', 'dppo_contacted',
        'penalty_page_visit', 'penalty_avoided', 'penalty_default',
        'vre1', 'vre2', 'vre3', 'unnecessary_feature'
    ];
}
