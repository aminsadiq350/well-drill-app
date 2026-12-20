<?php

namespace App\Http\Controllers;

use App\Models\Well;
use App\Services\WellContextBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function __construct(private WellContextBuilder $wellContext)
    {
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'well_id' => 'nullable|exists:wells,id',
        ]);

        $userMessage = $request->input('message');
        $wellId = $request->input('well_id');
        $apiKey = config('bytez.api_key');
        $model = config('bytez.api_model');
        $apiUrl = "https://api.bytez.com/models/v2/{$model}";

        $context = $this->buildContext($wellId, $userMessage);

        try {
            Log::info('Sending chat request to Bytez API.', ['endpoint' => $apiUrl, 'model' => $model]);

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

    private function buildContext(?int $wellId, string $userMessage): array
    {
        $systemPrompt = 'You are Drill AI, an expert assistant for well drilling data analysis. '
            . "Answer the user's questions using only the well data provided. Be concise and helpful. "
            . 'Depths are in metres. When you use a reading, state its depth. '
            . 'If the data does not contain the answer, say so instead of guessing.';

        $context = [['role' => 'system', 'content' => $systemPrompt]];

        if ($wellId && $well = Well::find($wellId)) {
            $context[] = ['role' => 'system', 'content' => $this->wellContext->build($well, $userMessage)];
        }

        $context[] = ['role' => 'user', 'content' => $userMessage];

        return $context;
    }
}
