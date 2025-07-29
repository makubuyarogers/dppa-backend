<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DataMinimizationQuiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    // Return full quiz
    public function questionnaire()
    {
        $questions = DataMinimizationQuiz::select('id', 'question', 'option_a', 'option_b', 'option_c', 'option_d')->get();

        return response()->json(['questions' => $questions]);
    }

    // Submit full questionnaire
    public function submit(Request $request)
    {
        $request->validate([
            'answers' => 'required|array',
        ]);

        $user = Auth::user();
        $answers = $request->input('answers');
        $correctCount = 0;
        $results = [];

        foreach ($answers as $quizId => $selectedAnswer) {
            $quiz = DataMinimizationQuiz::find($quizId);

            if (!$quiz) continue;

            $isCorrect = strtoupper($selectedAnswer) === strtoupper($quiz->correct_answer);
            if ($isCorrect) $correctCount++;

            $results[] = [
                'quiz_id' => $quiz->id,
                'question' => $quiz->question,
                'your_answer' => $selectedAnswer,
                'correct_answer' => $quiz->correct_answer,
                'is_correct' => $isCorrect
            ];
        }

        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'answers' => $answers,
            'total_correct' => $correctCount
        ]);

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'results' => $results,
            'total_correct' => $correctCount,
            'total_questions' => count($answers)
        ]);
    }
}
