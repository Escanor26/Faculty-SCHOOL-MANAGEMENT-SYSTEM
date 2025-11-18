<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SelfEvaluationQuestion;

class SelfEvaluationQuestionSeeder extends Seeder
{
     public function run(): void
    {
        $questions = [
            // I. INSTRUCTIONAL COMPETENCE (13)
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Has comprehensive knowledge of his/her subject matter'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Has well-structured lessons'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Uses assessment methods to determine student’s learning progress'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Ensures and encourages students participation'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Uses instructional strategies for problem-solving and critical thinking'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Manages time and activities during class discussion'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Uses effective verbal and non-verbal communication'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Supports effective student communication in various media'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Uses instructional resources to enhance learning'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Maintains a classroom conducive to learning'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Uses digital and online resources professionally'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Addresses individual differences of students'],
            ['category' => 'INSTRUCTIONAL COMPETENCE', 'text' => 'Provides lesson enhancement and remediation programs'],

            // II. PROFESSIONAL GROWTH (6)
            ['category' => 'PROFESSIONAL GROWTH', 'text' => 'Has job mastery and promotes continuous learning'],
            ['category' => 'PROFESSIONAL GROWTH', 'text' => 'Authored a book/workbook adopted by the school'],
            ['category' => 'PROFESSIONAL GROWTH', 'text' => 'Has international or local affiliation/membership'],
            ['category' => 'PROFESSIONAL GROWTH', 'text' => 'Conducted and published research work'],
            ['category' => 'PROFESSIONAL GROWTH', 'text' => 'Attends relevant trainings'],
            ['category' => 'PROFESSIONAL GROWTH', 'text' => 'Shares educational articles or professional reviews'],

            // III. PUNCTUALITY AND ATTENDANCE (2)
            ['category' => 'PUNCTUALITY AND ATTENDANCE', 'text' => 'Punctuality - number of times tardy'],
            ['category' => 'PUNCTUALITY AND ATTENDANCE', 'text' => 'Attendance - number of days absent'],

            // IV. RECORDS DATA MANAGEMENT (3)
            ['category' => 'RECORDS DATA MANAGEMENT', 'text' => 'Is able to submit the required forms and reports on or before the required date'],
            ['category' => 'RECORDS DATA MANAGEMENT', 'text' => 'Collects, processes and manages all reports and forms in updated, accurate and complete manner'],
            ['category' => 'RECORDS DATA MANAGEMENT', 'text' => 'Is able to accomplish and submit quarterly grade on or before the required date'],

            // V. SCHOOL/COMMUNITY PROGRAMS (5)
            ['category' => 'SCHOOL/COMMUNITY PROGRAMS', 'text' => 'Delivers quality, responsive, innovative service'],
            ['category' => 'SCHOOL/COMMUNITY PROGRAMS', 'text' => 'Participates in community projects'],
            ['category' => 'SCHOOL/COMMUNITY PROGRAMS', 'text' => 'Accepts tasks for school programs'],
            ['category' => 'SCHOOL/COMMUNITY PROGRAMS', 'text' => 'Respects cultural differences'],
            ['category' => 'SCHOOL/COMMUNITY PROGRAMS', 'text' => 'Attends school programs and activities'],

            // VI. PROFESSIONAL ATTITUDE AND BEHAVIOR (12)
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Shows moral integrity and professionalism'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Exhibits emotional stability and self-control'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Shares expertise willingly'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Observes good grooming and attire'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Shows sincerity and maturity in dealing with others'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Shows openness to suggestions and criticisms'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Cooperates with others'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Shows positive attitude and respect'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Is resourceful and works independently'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Demonstrates leadership in the workplace'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Makes sound and timely decisions'],
            ['category' => 'PROFESSIONAL ATTITUDE AND BEHAVIOR', 'text' => 'Demonstrates fairness based on ethics'],

            // VII. PLUS FACTORS (Max 1 pt)
            ['category' => 'PLUS FACTOR', 'text' => 'Retention Rate', 'weight' => 0.50],
            ['category' => 'PLUS FACTOR', 'text' => 'Committee Chairmanship', 'weight' => 0.25],
            ['category' => 'PLUS FACTOR', 'text' => 'Involvement in IGP', 'weight' => 0.25],
            ['category' => 'PLUS FACTOR', 'text' => 'Professional Coaching, Peer Assisting, Tutoring', 'weight' => 0.25],
            ['category' => 'PLUS FACTOR', 'text' => 'Dedicated Service', 'weight' => 0.25],
        ];

             foreach ($questions as $data) {
            SelfEvaluationQuestion::create($data);
        }
    }
}
