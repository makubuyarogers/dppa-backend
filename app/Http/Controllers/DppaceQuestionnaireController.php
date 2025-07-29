<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DppaceQuestionnaire;

class DppaceQuestionnaireController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'position' => 'required|string',
            'experience' => 'required|string',
            'gender' => 'required|string',
            'age_bracket' => 'required|string',
            'education_level' => 'required|string',
            'aud1' => 'required|integer',
            'aud2' => 'required|integer',
            'aud3' => 'required|integer',
            'aud4' => 'required|integer',
            'usability_comment' => 'nullable|string',
            'sca1' => 'required|integer',
            'sca2' => 'required|integer',
            'sca3' => 'required|integer',
            'unnecessary_data_comment' => 'nullable|string',
            'laa1' => 'required|integer',
            'laa2' => 'required|integer',
            'laa3' => 'required|integer',
            'laa4' => 'required|integer',
            'coc1' => 'required|integer',
            'coc2' => 'required|integer',
            'coc3' => 'required|integer',
            'dppat1' => 'required|integer',
            'dppat2' => 'required|integer',
            'dppat3' => 'required|integer',
            'dppat4' => 'required|integer',
            'template_comment' => 'nullable|string',
            'lda1' => 'required|integer',
            'lda2' => 'required|integer',
            'lda3' => 'required|integer',
            'edu1' => 'required|integer',
            'edu2' => 'required|integer',
            'edu3' => 'required|integer',
            'understanding_comment' => 'nullable|string',
            'quiz_usefulness' => 'nullable|string',
            'badge_motivation' => 'nullable|string',
            'forum_feedback' => 'nullable|string',
            'dppo_contacted' => 'nullable|string',
            'penalty_page_visit' => 'nullable|string',
            'penalty_avoided' => 'nullable|string',
            'penalty_default' => 'nullable|string',
            'vre1' => 'required|integer',
            'vre2' => 'required|integer',
            'vre3' => 'required|integer',
            'unnecessary_feature' => 'nullable|string',
        ]);

        $entry = DppaceQuestionnaire::create($data);

        return response()->json([
            'message' => 'Thank you for your response.',
            'data' => $entry
        ], 201);
    }

    public function index()
    {
        return response()->json(DppaceQuestionnaire::all());
    }
}
