<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    /**
     * Generate social media post content using Gemini
     */
    public function generateSocialMediaPost(string $topic, string $tone, string $style, string $audience): string
    {
        $model = 'gemini-2.5-flash-lite'; // or 'gemini-1.5-pro' for higher-quality responses

        $prompt = <<<PROMPT
                    You are a social media content expert. Generate a compelling social media post based on the following parameters:

                    Topic: {$topic}
                    Tone: {$tone}
                    Style: {$style}
                    Target Audience: {$audience}

                    Create a single, engaging post that is:
                    - Suitable for platforms like Twitter, LinkedIn, Instagram, or Facebook
                    - Between 100-300 characters/words depending on the style
                    - Optimized for engagement
                    - Includes relevant emojis if appropriate for the tone
                    - Includes a call-to-action if suitable for the style

                    Provide only the post content, without any additional explanation or metadata.
                    PROMPT;

        $response = Http::post("{$this->baseUrl}/{$model}:generateContent?key={$this->apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
        ]);

        if ($response->failed()) {
            throw new \Exception('Gemini API Error: ' . $response->body());
        }

        return $response->json('candidates.0.content.parts.0.text') ?? 'No response from Gemini.';
    }
}
