<?php

namespace App\Services;

use OpenAI;

class ReviewEngine
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
    }

    public function analyzeDiff(string $diffText)
    {
        if (env('OPENAI_API_KEY', 'mock') === 'mock') {
            return [
                'score' => 85,
                'vulnerabilities' => ['None detected in mock mode'],
                'suggestions' => ['Consider extracting this loop into a helper method.'],
                'summary' => 'LGTM. Good use of Laravel collections.'
            ];
        }

        $prompt = "You are a Senior Staff Engineer performing a code review. " .
                  "Review the following GitHub PR diff. Identify performance bottlenecks (e.g. O(n^2)), " .
                  "security issues, and missing tests. " .
                  "Return a JSON object with 'score' (1-100), 'vulnerabilities' (array of strings), " .
                  "'suggestions' (array of strings), and 'summary' (string).\n\n" .
                  "Diff:\n" . substr($diffText, 0, 3000);

        try {
            $result = $this->client->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'response_format' => ['type' => 'json_object']
            ]);

            return json_decode($result->choices[0]->message->content, true);
        } catch (\Exception $e) {
            return [
                'score' => 0,
                'vulnerabilities' => ['Error processing review.'],
                'suggestions' => [],
                'summary' => $e->getMessage()
            ];
        }
    }
}
