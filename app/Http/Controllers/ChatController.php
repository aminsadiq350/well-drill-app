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
        $apiKey = 'a1b11819157a645886b379a737dbf433'; // As provided in the prompt
        $model = 'microsoft/Phi-3-mini-128k-instruct';
        $apiUrl = 'https://api.bytez.com/v1/chat/completions';

        $context = $this->buildContext($wellId, $userMessage);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($apiUrl, [
                'model' => $model,
                'messages' => $context,
            ]);

            if ($response->successful()) {
                $chatResponse = $response->json('choices.0.message.content');
                return response()->json(['reply' => $chatResponse]);
            }

            Log::error('Bytez API error: ' . $response->body());
            return response()->json(['error' => 'Failed to get response from AI model.'], 500);

        } catch (\Exception $e) {
            Log::error('Chat request failed: ' . $e->getMessage());
            return response()->json(['error' => 'An unexpected error occurred.'], 500);
        }
    }

    private function buildContext($wellId, $userMessage)
    {
        $systemPrompt = "You are Drill AI, an expert assistant for well drilling data analysis. Answer the user's questions based on the provided well data. Be concise and helpful.";
<<<<<<< HEAD
        
=======

>>>>>>> refs/remotes/origin/feat/build-well-drilling-platform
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
<<<<<<< HEAD
        
=======

>>>>>>> refs/remotes/origin/feat/build-well-drilling-platform
        $context[] = ['role' => 'user', 'content' => $userMessage];

        return $context;
    }
}