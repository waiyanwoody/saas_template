<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeminiService;
use App\Models\Generation;

/**
 * @OA\Post(
 *     path="/api/generate",
 *     summary="Generate AI social media post",
 *     tags={"AI"},
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"topic","tone","style","audience"},
 *             @OA\Property(property="topic", type="string", example="New cafe opening in Yangon"),
 *             @OA\Property(property="tone", type="string", example="Friendly"),
 *             @OA\Property(property="style", type="string", example="Casual"),
 *             @OA\Property(property="audience", type="string", example="Young Adults")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="AI-generated social media post",
 *         @OA\JsonContent(
 *             @OA\Property(property="output", type="string", example="☕ Our new cafe is open in Yangon! Come grab your latte..."),
 *         )
 *     ),
 *     @OA\Response(response=403, description="Unauthorized"),
 *     @OA\Response(response=500, description="Gemini API Error")
 * )
 */
class AIController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function generate(Request $request)
    {
        $request->validate([
            'topic' => 'required|string',
            'tone' => 'required|string',
            'style' => 'required|string',
            'audience' => 'required|string',
        ]);

        try {
            $output = $this->gemini->generateSocialMediaPost(
                $request->input('topic'),
                $request->input('tone'),
                $request->input('style'),
                $request->input('audience')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        // Save to DB (optional)
        // Generation::create([
        //     'user_id' => $request->user()->id,
        //     'prompt' => $request->input('topic'),
        //     'output' => $output,
        //     'tone' => $request->input('tone'),
        //     'content_type' => $request->input('style'),
        //     'audience' => $request->input('audience'),
        // ]);

        return response()->json(['output' => $output]);
    }
}
