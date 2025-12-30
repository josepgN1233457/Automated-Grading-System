<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiGradingService
{
    public static function gradeWithRubric(string $prompt): array
    {
        $apiKey = config('services.openai.key');
        $model  = config('services.openai.model', 'gpt-4o-mini');

        if (!$apiKey) {
            throw new \Exception('OpenAI API key missing');
        }

        $response = Http::withToken($apiKey)
            ->timeout(120)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a strict grading engine. Return JSON only.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
            ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API error: '.$response->body());
        }

        $text = $response->json()['choices'][0]['message']['content'] ?? '';

        // 🔴 CRITICAL: strip non-JSON
        $text = trim($text);
        $text = preg_replace('/^.*?({)/s', '$1', $text);
        $text = preg_replace('/(```json|```)/', '', $text);

        $json = json_decode($text, true);

        if (!is_array($json)) {
            throw new \Exception('Invalid JSON returned by OpenAI: '.$text);
        }

        return $json;
    }
}
