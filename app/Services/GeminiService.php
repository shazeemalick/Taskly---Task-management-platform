<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKeyPriority;
    protected string $apiKeyWorkflow;
    protected string $apiKeySummary;
    protected string $apiKeyRisk;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKeyPriority = config('gemini.api_key_priority', '');
        $this->apiKeyWorkflow = config('gemini.api_key_workflow', '');
        $this->apiKeySummary = config('gemini.api_key_summary', '');
        $this->apiKeyRisk = config('gemini.api_key_risk', '');
    }

    /**
     * Predict task priority based on title and description.
     */
    public function predictPriority(string $title, ?string $description): string
    {
        if (empty($this->apiKeyPriority)) {
            return 'Medium';
        }

        try {
            $prompt = "Assign a priority level (Low, Medium, or High) to the following task based on its title and description. 
            Title: {$title}
            Description: " . ($description ?? 'No description provided') . "
            Return only one word: Low, Medium, or High.";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeyPriority}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $priority = trim($response->json('candidates.0.content.parts.0.text'));
                return in_array($priority, ['Low', 'Medium', 'High']) ? $priority : 'Medium';
            }
        } catch (\Exception $e) {
            Log::error('Gemini Priority Prediction Error: ' . $e->getMessage());
        }

        return 'Medium';
    }

    /**
     * Analyze all tasks in a workspace and return a prioritized mapping.
     */
    public function batchPrioritizeTasks(string $workspaceName, array $tasks): array
    {
        if (empty($this->apiKeyWorkflow) || empty($tasks)) {
            return [];
        }

        try {
            $taskData = collect($tasks)->map(function ($task) {
                return [
                    'id' => $task['id'],
                    'title' => $task['title'],
                    'description' => $task['description'] ?? '',
                ];
            })->toJson();

            $prompt = "You are a project manager. I have a workspace called '{$workspaceName}'. 
            Here is a list of tasks in JSON format: {$taskData}.
            Analyze all these tasks relative to each other and assign a priority (Low, Medium, or High) to each.
            Return the result ONLY as a JSON object where the keys are the task IDs and the values are the priorities.
            Example: {\"1\": \"High\", \"2\": \"Low\"}";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeyWorkflow}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $rawText = trim($response->json('candidates.0.content.parts.0.text'));
                Log::info('Gemini Raw Batch Response: ' . $rawText);
                
                // Clean markdown code blocks if present
                $json = preg_replace('/^```json\s*|\s*```$/', '', $rawText);
                $result = json_decode($json, true);
                
                if (empty($result)) {
                    Log::error('Gemini JSON Decode Failed or Empty. Raw: ' . $rawText);
                }
                
                return $result ?? [];
            } else {
                Log::error('Gemini API Error: Status ' . $response->status() . ' - Body: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Gemini Batch Prioritization Exception: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Generate a summary for a workspace.
     */
    public function summarizeWorkspace(string $name, array $tasks): string
    {
        if (empty($this->apiKeySummary)) {
            return "Strategy coordination for {$name}.";
        }

        try {
            $taskList = collect($tasks)->pluck('title')->implode(', ');
            $prompt = "Summarize the objectives and current focus of the workspace '{$name}' based on these tasks: {$taskList}. 
            Keep it professional, strategic, and concise (max 2 sentences).";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeySummary}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                return trim($response->json('candidates.0.content.parts.0.text'));
            }
        } catch (\Exception $e) {
            Log::error('Gemini Workspace Summary Error: ' . $e->getMessage());
        }

        return "Strategy coordination for {$name}.";
    }

    /**
     * Perform a tactical risk assessment on the workspace.
     */
    public function analyzeRiskAssessment(string $name, ?string $description, array $tasks): array
    {
        if (empty($this->apiKeyRisk)) {
            return [
                'alarm' => 'AI Intelligence offline.',
                'type' => 'Warning',
                'weak_areas' => ['Operational security compromised.'],
                'suggestions' => ['Establish manual oversight immediately.'],
                'appreciation' => 'Tactical awareness is recommended.'
            ];
        }

        try {
            $taskData = collect($tasks)->map(fn($t) => "[{$t['status']}] {$t['title']} (Priority: {$t['priority']}, Due: " . ($t['due_at'] ?? 'N/A') . ")")->implode("\n");
            
            $prompt = "Act as a High-Level Tactical Analyst. Analyze this workspace:
            Name: {$name}
            Brief: " . ($description ?? 'N/A') . "
            Objectives:\n{$taskData}
            
            Evaluate for:
            1. Duration risks (tight deadlines/missing dates)
            2. Content quality
            3. Resource distribution
            
            Return the analysis strictly as a JSON object with these keys:
            - alarm (A short, punchy alert message)
            - type (Appreciation, Warning, or Critical)
            - weak_areas (An array of specific issues)
            - suggestions (An array of recommended tactical adjustments)
            - appreciation (A short positive note if anything is going well)
            
            Return ONLY the JSON.";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeyRisk}", [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]);

            if ($response->successful()) {
                $rawText = trim($response->json('candidates.0.content.parts.0.text'));
                $json = preg_replace('/^```json\s*|\s*```$/', '', $rawText);
                return json_decode($json, true) ?? [];
            }
        } catch (\Exception $e) {
            Log::error('Gemini Risk Assessment Error: ' . $e->getMessage());
        }

        return ['alarm' => 'Analysis failed.', 'type' => 'Warning'];
    }
}
