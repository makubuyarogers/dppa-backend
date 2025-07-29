<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataMinimizationQuiz;

class DataMinimizationQuizSeeder extends Seeder
{
    public function run()
    {
        $questions = [
            [
                'question' => 'What does data minimization mean in the context of handling patient data?',
                'option_a' => 'Collecting the minimum amount of data necessary for billing purposes only.',
                'option_b' => 'Gathering as much data as possible to cover all potential future needs.',
                'option_c' => 'Collecting only the data necessary to fulfill specific, stated purposes.',
                'option_d' => 'Deleting old data from the system on a regular basis.',
                'correct_answer' => 'C'
            ],
            [
                'question' => 'Which of the following is an example of data minimization?',
                'option_a' => 'Recording detailed personal histories of patients not relevant to their treatment.',
                'option_b' => 'Storing all data from patients indefinitely.',
                'option_c' => 'Asking patients only for information directly relevant to treatment.',
                'option_d' => 'Using patient data for marketing without their consent.',
                'correct_answer' => 'C'
            ],
            [
                'question' => 'When collecting data, what should be considered to ensure adherence to data minimization?',
                'option_a' => 'Potential for future research using the data.',
                'option_b' => 'Specific requirements of the healthcare provider.',
                'option_c' => 'Necessity and relevance of each piece of data.',
                'option_d' => 'Preferences of the data management team.',
                'correct_answer' => 'C'
            ],
            [
                'question' => 'Which practice violates the principle of data minimization?',
                'option_a' => 'Reviewing data to ensure it’s not excessive.',
                'option_b' => 'Collecting extra data "just in case".',
                'option_c' => 'Limiting data collection to what is necessary.',
                'option_d' => 'Regular audits to remove unnecessary data.',
                'correct_answer' => 'B'
            ],
            [
                'question' => 'How should changes in the purpose of data usage be handled?',
                'option_a' => 'Change purpose without notifying patients.',
                'option_b' => 'Collect new data when the purpose expands.',
                'option_c' => 'Reassess necessity with each change in purpose.',
                'option_d' => 'Use data for any new purpose as long as it benefits the provider.',
                'correct_answer' => 'C'
            ],
            [
                'question' => 'Why is data minimization important in handling personal data?',
                'option_a' => 'Facilitates accumulation of more data.',
                'option_b' => 'Reduces risk of data breaches.',
                'option_c' => 'Avoids compliance with regulations.',
                'option_d' => 'Maximizes marketing data.',
                'correct_answer' => 'B'
            ],
            [
                'question' => 'The data minimization principle comprises three parts: Adequate, Relevant and…?',
                'option_a' => 'Unlimited',
                'option_b' => 'Limited',
                'option_c' => 'Extensive',
                'option_d' => 'Dynamic',
                'correct_answer' => 'B'
            ],
            [
                'question' => 'How does data minimization affect patient trust?',
                'option_a' => 'Reduces trust as patients feel ignored.',
                'option_b' => 'Increases trust because only necessary data is taken.',
                'option_c' => 'No effect on trust.',
                'option_d' => 'Discourages sharing necessary data.',
                'correct_answer' => 'B'
            ],
        ];

        foreach ($questions as $q) {
            DataMinimizationQuiz::create($q);
        }
    }
}

