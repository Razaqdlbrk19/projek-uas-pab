<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     title="API UAS PAB",
 *     version="1.0.0",
 *     description="Dokumentasi API UAS Pemrograman Aplikasi Backend"
 * )
 */
class TestController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/test",
     *     summary="Test API",
     *     tags={"Test"},
     *     @OA\Response(
     *         response=200,
     *         description="API berhasil diakses"
     *     )
     * )
     */
    public function index()
    {
        return response()->json([
            'message' => 'API OK'
        ]);
    }
}
