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
    protected string $apiKeyTemplates;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

    public function __construct()
    {
        $this->apiKeyPriority = config('gemini.api_key_priority', '');
        $this->apiKeyWorkflow = config('gemini.api_key_workflow', '');
        $this->apiKeySummary = config('gemini.api_key_summary', '');
        $this->apiKeyRisk = config('gemini.api_key_risk', '');
        $this->apiKeyTemplates = config('gemini.api_key_templates', '');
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
    public function analyzeRiskAssessment(string $name, ?string $description, array $tasks, array $members): array
    {
        if (empty($this->apiKeyRisk)) {
            return [
                'alarm' => 'AI Intelligence offline.',
                'type' => 'Warning',
                'weak_areas' => ['Operational security compromised.'],
                'suggestions' => [],
                'appreciation' => 'Tactical awareness is recommended.',
                'readiness_score' => 50,
                'problem_description' => 'Autonomous auditing is currently suspended.',
            ];
        }

        try {
            $taskData = collect($tasks)->map(function ($t) {
                $status = "[{$t['status']}] {$t['title']} (Priority: {$t['priority']}, Due: " . ($t['due_at'] ?? 'N/A') . ")";
                $assignees = !empty($t['assignees']) ? " (Assigned: " . collect($t['assignees'])->pluck('name')->implode(', ') . ")" : "";
                $subtasks = "";
                if (!empty($t['sub_tasks'])) {
                    $subtasks = "\n   - Checkpoints: " . collect($t['sub_tasks'])->map(fn($s) => "{$s['title']} ({$s['status']})")->implode(", ");
                }
                return $status . $assignees . $subtasks;
            })->implode("\n");

            $memberNames = collect($members)->pluck('name')->implode(', ');

            $prompt = "Act as a High-Level Tactical Risk Strategist. Analyze this ecosystem:
            Name: {$name}
            Briefing: " . ($description ?? 'N/A') . "
            Deployed Assets (Members): {$memberNames}
            Tactical Objectives:\n{$taskData}
            
            Evaluate the following vectors with expert precision:
            1. Temporal Velocity (Deadlines & Bottlenecks)
            2. Asset Distribution (Are members utilized correctly?)
            3. Operational Integrity (Objective quality and sub-task depth)
            
            Return the analysis strictly as a JSON object with these EXACT keys:
            - readiness_score (Integer 0-100: 0=Failure, 100=Perfect execution)
            - problem_description (Professional, clear, and direct wording of the primary blocker)
            - alarm (A short, high-impact tactical alert)
            - type (Appreciation, Warning, or Critical)
            - weak_points (An array of specific issues found in the ecosystem)
            - tactical_suggestions (An array of objects: { \"perspective\": \"Tactical/Strategic/Resource\", \"suggestion\": \"Short title\", \"details\": \"Deep actionable detail\" })
            - member_attributions (An array of objects: { \"member_name\": \"Name\", \"insight\": \"Specific tactical direction for this individual\" })
            - appreciation (A short recognition of what is being executed well)
            
            Return ONLY the raw JSON block.";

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

        return [
            'alarm' => 'Audit infrastructure failed.',
            'type' => 'Warning',
            'readiness_score' => 0,
            'problem_description' => 'The intelligence sync could not be established.'
        ];
    }

    /**
     * Generate a professional bio based on user metadata.
     */
    public function generateProfessionalBio(string $name, ?string $title, ?string $skills, ?string $experienceLevel): string
    {
        if (empty($this->apiKeySummary)) {
            return "Professional asset within the Taskly ecosystem.";
        }

        try {
            $prompt = "Act as an Executive Branding Consultant. Craft a premium, high-end professional bio for:
            Name: {$name}
            Title: " . ($title ?? 'Strategic Contributor') . "
            Experience Level: " . ($experienceLevel ?? 'Experienced') . "
            Skills: " . ($skills ?? 'Strategic Coordination, Operational Excellence') . "
            
            The bio should be compelling, strategic, and concise (max 3 sentences). 
            Focus on their ability to orchestrate complex ecosystems and deliver tactical results.
            Return ONLY the bio text.";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeySummary}", [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]);

            if ($response->successful()) {
                return trim($response->json('candidates.0.content.parts.0.text'));
            }
        } catch (\Exception $e) {
            Log::error('Gemini Bio Generation Error: ' . $e->getMessage());
        }

        return "Professional asset dedicated to tactical excellence.";
    }

    /**
     * Generate a complete bundle of objectives based on workspace name and description.
     */
    public function generateWorkflowTemplates(string $name, ?string $description): array
    {
        if (empty($this->apiKeyTemplates)) {
            return [];
        }

        try {
            $prompt = "Act as an Expert Tactical Orchestrator. Given this workspace:
            Name: {$name}
            Mission Briefing: " . ($description ?? 'N/A') . "
            
            Generate a complete bundle of 5 to 6 high-level strategic objectives (A to Z tasks) that would be essential for this project type.
            Each objective must have a clear, professional title and a deep, actionable description.
            
            Return the result STRICTLY as a JSON array of objects with these keys:
            - title (Short, high-impact objective name)
            - description (Actionable tactical detail)
            - priority (Tactical weight: One word - High, Medium, or Low)
            
            Return ONLY the raw JSON block.";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeyTemplates}", [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]);

            if ($response->successful()) {
                $rawText = trim($response->json('candidates.0.content.parts.0.text'));
                
                if (preg_match('/```(?:json)?\s*(.*?)\s*```/s', $rawText, $matches)) {
                    $json = trim($matches[1]);
                } else {
                    $json = $rawText;
                }
                
                $decoded = json_decode($json, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::error('JSON Decode Failed in Templates. Error: ' . json_last_error_msg() . ' Raw: ' . $rawText);
                }
                
                return $decoded ?? [];
            } else {
                Log::error('Gemini API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Gemini Workflow Template Error: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Generate custom objectives based on workspace history.
     */
    public function generateCustomTacticalObjectives(string $name, ?string $description, array $existingTasks, int $count, ?string $instruction = null): array
    {
        if (empty($this->apiKeyTemplates)) {
            return [];
        }

        try {
            $taskData = collect($existingTasks)->map(function ($t) {
                return "[{$t['status']}] {$t['title']} - {$t['description']}";
            })->implode("\n");

            $prompt = "Act as an Expert Tactical Orchestrator. Given this workspace:
            Name: {$name}
            Mission Briefing: " . ($description ?? 'N/A') . "
            Existing History/Tasks:
            {$taskData}";

            if (!empty($instruction)) {
                $prompt .= "\nUser Custom Instructions: {$instruction}\n";
            }

            $prompt .= "
            Generate exactly {$count} NEW high-level strategic objectives that complement the existing history and align strictly with the User Custom Instructions if provided.
            Do not duplicate existing tasks.
            
            Return the result STRICTLY as a JSON array of objects with these keys:
            - title (Short, high-impact objective name)
            - description (Actionable tactical detail)
            - priority (Tactical weight: One word - High, Medium, or Low)
            
            Return ONLY the raw JSON block.";

            $response = Http::post("{$this->baseUrl}?key={$this->apiKeyTemplates}", [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]);

            if ($response->successful()) {
                $rawText = trim($response->json('candidates.0.content.parts.0.text'));
                
                if (preg_match('/```(?:json)?\s*(.*?)\s*```/s', $rawText, $matches)) {
                    $json = trim($matches[1]);
                } else {
                    $json = $rawText;
                }
                
                $decoded = json_decode($json, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::error('JSON Decode Failed. Error: ' . json_last_error_msg() . ' Raw: ' . $rawText);
                }
                
                return $decoded ?? [];
            } else {
                Log::error('Gemini API Error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Gemini Custom Tactical Error: ' . $e->getMessage());
        }

        return [];
    }
}
