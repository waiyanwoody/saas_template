<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     title="MyanSar API",
 *     version="1.0.0",
 *     description="MyanSar AI content generation API documentation"
 * )
 */
class ApiDocTestController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/test",
     *     summary="Test endpoint to verify Swagger setup",
     *     tags={"System"},
     *     @OA\Response(
     *         response=200,
     *         description="Swagger documentation working successfully"
     *     )
     * )
     */
    public function index()
    {
        return response()->json(['message' => 'Swagger is working']);
    }
}
