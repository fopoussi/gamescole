<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class AIQuestionGeneratorService
{
    private HttpClientInterface $client;
    private string $apiEndpoint;
    private string $apiKey;

    public function __construct(HttpClientInterface $client, string $aiApiEndpoint, string $aiApiKey)
    {
        $this->client = $client;
        $this->apiEndpoint = $aiApiEndpoint;
        $this->apiKey = $aiApiKey;
    }

    /**
     * Generates a QCM question using an external AI service.
     *
     * @param string $topic      The topic of the question (e.g., "Phishing").
     * @param int    $difficulty The difficulty level (1-5).
     *
     * @return array|null An array with 'question', 'answers', and 'correct_answer_index' keys, or null on failure.
     */
    public function generateQcmQuestion(string $topic, int $difficulty): ?array
    {
        $prompt = $this->createPrompt($topic, $difficulty);

        // In a real implementation, you would make an API call like this:
        /*
        try {
            $response = $this->client->request('POST', $this->apiEndpoint, [
                'auth_bearer' => $this->apiKey,
                'json' => [
                    'model' => 'gpt-3.5-turbo', // or another model
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an assistant that creates educational questions in JSON format.'],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'response_format' => ['type' => 'json_object'],
                ],
            ]);

            $data = $response->toArray();
            $content = json_decode($data['choices'][0]['message']['content'] ?? '', true);

            if (json_last_error() !== JSON_ERROR_NONE || !$this->validateResponse($content)) {
                return null;
            }

            return $content;

        } catch (\Exception $e) {
            // Log the error
            return null;
        }
        */

        // For now, we return a hardcoded mock response to simulate the AI.
        return $this->getMockResponse($topic);
    }

    private function createPrompt(string $topic, int $difficulty): string
    {
        return <<<PROMPT
        Generate a multiple-choice question for a quiz.
        Topic: {$topic}
        Difficulty: {$difficulty}/5

        Provide the output in a JSON object with the following exact keys:
        - "question": A string containing the question text.
        - "answers": An array of 4 strings representing the possible answers.
        - "correct_answer_index": An integer (0-3) indicating the index of the correct answer in the "answers" array.
        PROMPT;
    }

    private function getMockResponse(string $topic): array
    {
        return [
            'question' => "What is the primary purpose of a firewall in the context of '{$topic}'?",
            'answers' => [
                'To speed up internet connection',
                'To block unauthorized network traffic',
                'To store passwords securely',
                'To clean viruses from a computer',
            ],
            'correct_answer_index' => 1,
        ];
    }

    private function validateResponse(?array $data): bool
    {
        if ($data === null) {
            return false;
        }
        return isset($data['question'], $data['answers'], $data['correct_answer_index'])
            && is_string($data['question'])
            && is_array($data['answers'])
            && count($data['answers']) === 4
            && is_int($data['correct_answer_index'])
            && $data['correct_answer_index'] >= 0
            && $data['correct_answer_index'] <= 3;
    }
}
