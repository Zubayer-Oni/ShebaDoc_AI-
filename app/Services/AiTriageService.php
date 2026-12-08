<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiTriageService
{
    public const SPECIALTIES = [
        'General Medicine',
        'Cardiology',
        'Dermatology',
        'Neurology',
        'Pediatrics',
        'Orthopedics',
        'ENT',
        'Mental Health',
        'Gynecology',
    ];

    /**
     * Suggest the best medical specialty based on reported patient symptoms.
     */
    public function suggestSpecialty(string $symptoms): array
    {
        $apiKey = config('services.gemini.api_key');

        if (!empty($apiKey)) {
            try {
                $geminiResult = $this->callGeminiTriage($symptoms, $apiKey);
                if ($geminiResult !== null) {
                    return $geminiResult;
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini API triage failed, falling back to local clinical matcher.', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->fallbackTriage($symptoms);
    }

    /**
     * Generate a short consultation preparation sheet for the patient.
     */
    public function generateVisitPrep(string $symptoms, string $specialty): array
    {
        $apiKey = config('services.gemini.api_key');

        if (!empty($apiKey)) {
            try {
                $geminiPrep = $this->callGeminiVisitPrep($symptoms, $specialty, $apiKey);
                if ($geminiPrep !== null) {
                    return $geminiPrep;
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini API visit prep failed, using local guide.', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->fallbackVisitPrep($symptoms, $specialty);
    }

    protected function callGeminiTriage(string $symptoms, string $apiKey): ?array
    {
        $model = config('services.gemini.model', 'gemini-2.5-flash');
        $specialtiesList = implode(', ', self::SPECIALTIES);

        $prompt = <<<PROMPT
You are a medical appointment triage assistant for ShebaDoc.
Based ONLY on the patient's symptom description, recommend the single most appropriate medical specialty from this exact list:
[{$specialtiesList}]

Patient Symptoms: "{$symptoms}"

Return strictly valid JSON with exactly two keys:
{
  "specialty": "<one exact item from the list>",
  "reason": "<1-2 concise, empathetic sentences explaining why this specialty fits and reminding that this is preliminary guidance, not a diagnosis>"
}
PROMPT;

        $response = Http::timeout(10)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [['text' => $prompt]],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.2,
                ],
            ]);

        if (!$response->successful()) {
            return null;
        }

        $text = $response->json('candidates.0.content.parts.0.text');
        if (empty($text)) {
            return null;
        }

        $decoded = json_decode($text, true);
        if (!is_array($decoded) || empty($decoded['specialty']) || !in_array($decoded['specialty'], self::SPECIALTIES, true)) {
            return null;
        }

        return [
            'specialty' => $decoded['specialty'],
            'reason' => $decoded['reason'] ?? "Based on your reported symptoms, {$decoded['specialty']} is recommended.",
            'source' => 'Gemini AI',
        ];
    }

    protected function callGeminiVisitPrep(string $symptoms, string $specialty, string $apiKey): ?array
    {
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        $prompt = <<<PROMPT
You are preparing a patient for an upcoming {$specialty} teleconsultation at ShebaDoc.
Patient Symptoms: "{$symptoms}"

Return strictly valid JSON with these exact keys:
{
  "summary": "<1-sentence clinical summary of what to mention first>",
  "checklist": ["<item 1>", "<item 2>", "<item 3>"],
  "questions": ["<question 1 for the doctor>", "<question 2 for the doctor>", "<question 3 for the doctor>"],
  "disclaimer": "Preliminary consultation guide only — not a medical diagnosis."
}
PROMPT;

        $response = Http::timeout(10)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [['text' => $prompt]],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.3,
                ],
            ]);

        if (!$response->successful()) {
            return null;
        }

        $text = $response->json('candidates.0.content.parts.0.text');
        $decoded = is_string($text) ? json_decode($text, true) : null;

        if (!is_array($decoded) || empty($decoded['checklist']) || empty($decoded['questions'])) {
            return null;
        }

        return [
            'summary' => $decoded['summary'] ?? "Share symptom duration, severity, and triggers with your {$specialty} specialist.",
            'checklist' => array_slice((array) $decoded['checklist'], 0, 4),
            'questions' => array_slice((array) $decoded['questions'], 0, 4),
            'disclaimer' => $decoded['disclaimer'] ?? 'Preliminary consultation guide only — not a medical diagnosis.',
            'source' => 'Gemini AI',
        ];
    }

    protected function fallbackTriage(string $symptoms): array
    {
        $text = mb_strtolower($symptoms);

        $rules = [
            'Cardiology' => [
                'keywords' => ['chest pain', 'chest tightness', 'chest discomfort', 'palpitation', 'heart', 'blood pressure', 'hypertension', 'shortness of breath', 'pulse', 'arrhythmia'],
                'reason' => 'Symptoms involving the chest, heart rate, or blood pressure are best evaluated by a Cardiologist. Please seek emergency care immediately if pain is severe.',
            ],
            'Dermatology' => [
                'keywords' => ['skin', 'rash', 'itch', 'itchy', 'acne', 'eczema', 'peeling', 'hive', 'allergy', 'hair loss', 'psoriasis', 'fungal'],
                'reason' => 'Skin rashes, itching, peeling, or cutaneous conditions are typically managed by a Dermatologist.',
            ],
            'Neurology' => [
                'keywords' => ['migraine', 'headache', 'dizzy', 'dizziness', 'vertigo', 'numbness', 'tingling', 'seizure', 'tremor', 'memory', 'nerve', 'paralysis', 'stroke'],
                'reason' => 'Persistent headaches, migraines, dizziness, or nerve-related sensations align with a Neurology consultation.',
            ],
            'Orthopedics' => [
                'keywords' => ['joint', 'knee', 'back pain', 'neck pain', 'bone', 'fracture', 'sprain', 'shoulder', 'ankle', 'arthritis', 'muscle', 'spine'],
                'reason' => 'Musculoskeletal discomfort, joint stiffness, or bone and back pain should be assessed by an Orthopedic specialist.',
            ],
            'ENT' => [
                'keywords' => ['ear', 'hearing', 'sinus', 'sinusitis', 'nose', 'throat', 'tonsil', 'voice', 'hoarse', 'tinnitus', 'nasal', 'sneezing'],
                'reason' => 'Symptoms affecting the ear, nose, sinuses, or throat fall under ENT (Otolaryngology) care.',
            ],
            'Mental Health' => [
                'keywords' => ['anxiety', 'anxious', 'depress', 'stress', 'panic', 'insomnia', 'sleep', 'mood', 'overwhelmed', 'sad', 'mental'],
                'reason' => 'Emotional distress, persistent anxiety, mood changes, or sleep difficulties can be supported by a Mental Health specialist.',
            ],
            'Gynecology' => [
                'keywords' => ['period', 'menstrual', 'pregnancy', 'pregnant', 'pelvic', 'pcos', 'ovary', 'vaginal', 'hormonal', 'maternal'],
                'reason' => 'Reproductive, menstrual, or maternal health concerns are best addressed by a Gynecologist.',
            ],
            'Pediatrics' => [
                'keywords' => ['child', 'baby', 'infant', 'toddler', 'kid', 'son', 'daughter', 'pediatric', 'vaccination'],
                'reason' => 'Health concerns for infants, children, or adolescents are specifically handled by a Pediatrician.',
            ],
        ];

        $bestSpecialty = 'General Medicine';
        $bestScore = 0;
        $bestReason = 'General Medicine is the best starting point for evaluating systemic symptoms like fever, fatigue, cough, or general malaise.';

        foreach ($rules as $specialty => $rule) {
            $score = 0;
            foreach ($rule['keywords'] as $keyword) {
                if (str_contains($text, $keyword)) {
                    $score += str_contains($keyword, ' ') ? 2 : 1;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestSpecialty = $specialty;
                $bestReason = $rule['reason'];
            }
        }

        return [
            'specialty' => $bestSpecialty,
            'reason' => $bestReason,
            'source' => 'Smart Clinical Triage',
        ];
    }

    protected function fallbackVisitPrep(string $symptoms, string $specialty): array
    {
        return [
            'summary' => "Be ready to tell your {$specialty} doctor exactly when your symptoms started, how often they occur, and what makes them better or worse.",
            'checklist' => [
                'Note the exact start date and progression of your symptoms.',
                'List any current medications, supplements, or known drug allergies.',
                'Keep recent test reports, blood pressure readings, or temperature logs handy.',
                'Test your camera, microphone, and internet connection before joining the video room.',
            ],
            'questions' => [
                'What are the most likely explanations for these symptoms?',
                'Are any diagnostic tests or lab work recommended before starting treatment?',
                'Which warning signs should prompt an urgent in-person evaluation?',
            ],
            'disclaimer' => 'Preliminary consultation guide only — not a medical diagnosis.',
            'source' => 'Smart Clinical Guide',
        ];
    }
}
