<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $endpoint;

    public function __construct()
    {
        // Regresamos a leer la llave desde el entorno seguro
        $this->apiKey = env('GEMINI_API_KEY');
        $this->endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";
    }
    public function obtenerRespuesta($prompt)
    {
        try {
            // 3. CORRECCIÓN: Agregamos withoutVerifying() para evitar el cURL error 60 en local
            $response = Http::withoutVerifying()->post("{$this->endpoint}?key={$this->apiKey}", [
                "contents" => [
                    [
                        "role" => "user",
                        "parts" => [
                            ["text" => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? "IA conectada pero sin texto.";
            }

            return "Error {$response->status()}: " . $response->body();

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return "Error local: " . $e->getMessage();
        }
    }
}