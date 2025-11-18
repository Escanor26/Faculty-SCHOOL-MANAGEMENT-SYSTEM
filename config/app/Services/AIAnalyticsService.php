<?php

namespace App\Services;

class AIAnalyticsService
{
    /**
     * Generate professional recommendations based on section scores.
     */
    public function generateAdvancedRecommendations(array $sectionScores): array
    {
        if (empty($sectionScores)) {
            return [
                'average_rating' => 0,
                'priority_issues' => [],
                'strengths' => [],
                'recommendations' => ['No ratings available.'],
                'bar_graph' => null,
                'line_graph' => null,
            ];
        }

        $sectionWeights = [
            'INSTRUCTIONAL COMPETENCE' => 0.40,
            'PROFESSIONAL GROWTH' => 0.15,
            'PUNCTUALITY AND ATTENDANCE' => 0.15,
            'RECORDS DATA MANAGEMENT' => 0.10,
            'SCHOOL/COMMUNITY PROGRAMS' => 0.10,
            'PROFESSIONAL ATTITUDE AND BEHAVIOR' => 0.10,
            'PLUS FACTOR' => 1.0,
        ];

        $weightedSum = 0;
        $strengths = [];
        $priorityIssues = [];

        foreach ($sectionScores as $section => $score) {
            if ($section === 'PLUS FACTOR') continue;
            $weight = $sectionWeights[$section] ?? 0;
            $weightedSum += $score * $weight;

            if ($score >= 9) {
                $strengths[] = $section;
            } elseif ($score < 7) {
                $priorityIssues[] = $section;
            }
        }

        $weightedSum += $sectionScores['PLUS FACTOR'] ?? 0;
        $average = round($weightedSum, 2);

        $recommendations = [];
        if (!empty($priorityIssues)) {
            $recommendations[] = "Focus on improving: " . implode(", ", $priorityIssues) . ".";
            $recommendations[] = "Consider targeted training or mentorship for development.";
        } else {
            $recommendations[] = "Maintain strong performance across all areas.";
        }

        if (!empty($strengths)) {
            $recommendations[] = "Key strengths: " . implode(", ", $strengths) . ".";
        }

        // Generate chart images
        $barGraph = $this->generateBarGraph($sectionScores);
        $lineGraph = $this->generateLineGraph($sectionScores);

        return [
            'average_rating' => $average,
            'strengths' => $strengths,
            'priority_issues' => $priorityIssues,
            'recommendations' => $recommendations,
            'bar_graph' => $barGraph,
            'line_graph' => $lineGraph,
        ];
    }

    /**
     * Generate a bar graph using QuickChart API and return base64 image.
     */
    private function generateBarGraph(array $data): string
    {
        $labels = array_keys($data);
        $values = array_values($data);

        $chartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => 'Section Scores',
                    'data' => $values,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.7)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1,
                ]],
            ],
            'options' => [
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Evaluation Section Scores (Bar Graph)',
                    ],
                ],
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'max' => 10,
                    ],
                ],
            ],
        ];

        $chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig));
        return 'data:image/png;base64,' . base64_encode(file_get_contents($chartUrl));
    }

    /**
     * Generate a line graph using QuickChart API and return base64 image.
     */
    private function generateLineGraph(array $data): string
    {
        $labels = array_keys($data);
        $values = array_values($data);

        $chartConfig = [
            'type' => 'line',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => 'Trend of Section Scores',
                    'data' => $values,
                    'fill' => false,
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'tension' => 0.3,
                ]],
            ],
            'options' => [
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Evaluation Trend (Line Graph)',
                    ],
                ],
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'max' => 10,
                    ],
                ],
            ],
        ];

        $chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig));
        return 'data:image/png;base64,' . base64_encode(file_get_contents($chartUrl));
    }
}
