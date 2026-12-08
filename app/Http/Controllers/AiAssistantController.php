<?php

namespace App\Http\Controllers;

use App\Services\AiTriageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function __construct(
        protected AiTriageService $aiService
    ) {}

    /**
     * Suggest appropriate medical specialty from reported symptoms.
     */
    public function suggestSpecialty(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'symptoms' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $result = $this->aiService->suggestSpecialty($validated['symptoms']);

        return response()->json([
            'success' => true,
            'specialty' => $result['specialty'],
            'reason' => $result['reason'],
            'source' => $result['source'],
        ]);
    }

    /**
     * Generate patient consultation preparation sheet.
     */
    public function visitPrep(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'symptoms' => ['required', 'string', 'min:3', 'max:2000'],
            'specialty' => ['nullable', 'string', 'max:100'],
        ]);

        $specialty = $validated['specialty'] ?? 'General Medicine';
        $result = $this->aiService->generateVisitPrep($validated['symptoms'], $specialty);

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * Dedicated AI Assistant page view.
     */
    public function index()
    {
        return view('ai-assistant.index', [
            'specialties' => AiTriageService::SPECIALTIES,
        ]);
    }
}
