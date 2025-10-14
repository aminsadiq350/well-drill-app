<?php

namespace App\Http\Controllers;

use App\Models\Well;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'well_id' => 'nullable|exists:wells,id',
        ]);

        $userMessage = $request->input('message');
        $wellId = $request->input('well_id');
        $apiKey = config('bytez.api_key');
        $model = config('bytez.api_model');
        $apiUrl = "https://api.bytez.com/models/v2/{$model}";

        $context = $this->buildContext($wellId, $userMessage);

        try {
            Log::info('Sending chat request to Bytez API.', ['endpoint' => $apiUrl, 'model' => $model, 'context' => $context]);

            $response = Http::withHeaders([
                'Authorization' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post($apiUrl, ['messages' => $context]);

            if ($response->successful()) {
                $output = $response->json('output');
                $chatResponse = $output['content'] ?? 'Sorry, I could not understand the response.';
                Log::info('Received successful response from Bytez API.');
                return response()->json(['reply' => $chatResponse]);
            }

            Log::error('Bytez API error', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
            return response()->json(['error' => 'Failed to get response from AI model.'], 500);
        } catch (\Exception $e) {
            Log::error('Chat request failed: ' . $e->getMessage());
            return response()->json(['error' => 'An unexpected error occurred.'], 500);
        }
    }

    private function buildContext($wellId, $userMessage)
    {
        $systemPrompt = "You are Drill AI, an expert assistant for well drilling data analysis. Answer the user's questions based on the provided well data. Be concise and helpful.";

        $context = [
            ['role' => 'system', 'content' => $systemPrompt]
        ];

        if ($wellId) {
            $well = Well::with('wellDataPoints')->find($wellId);
            if ($well) {
                $wellDataContext = "Here is the data for the selected well '{$well->name}':\n";
                // Provide a summary or a few key data points to the model
                $wellDataContext .= "Total depth records: " . $well->wellDataPoints->count() . ".\n";
                $wellDataContext .= "Depth ranges from " . $well->wellDataPoints->min('depth') . " to " . $well->wellDataPoints->max('depth') . ".\n";
                $wellDataContext .= "Average GR value: " . round($well->wellDataPoints->avg('gr'), 2) . ".\n";
                $context[] = ['role' => 'system', 'content' => $wellDataContext];
            }
        }

        $context[] = ['role' => 'user', 'content' => $userMessage];

        return $context;
    }
}
