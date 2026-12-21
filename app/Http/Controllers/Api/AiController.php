<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    private const CATEGORIES = ['ordinary', 'stain', 'color_bleed'];

    public function suggestCare(Request $request): JsonResponse
    {
        $data = $request->validate([
            'notes' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $apiKey = config('services.omniroute.key');
        $model = config('services.omniroute.model');

        if (
            ! $apiKey
            || ! $model
            || $apiKey === 'ISI_API_KEY_DI_RUANG_UJIAN'
            || $model === 'ISI_NAMA_MODEL_DI_RUANG_UJIAN'
        ) {
            return response()->json([
                'message' => 'AI belum aktif karena API key atau nama model resmi belum diatur. Ganti placeholder pada konfigurasi server dengan nilai resmi OmniRoute.',
            ], 503);
        }

        try {
            $response = Http::acceptJson()
                ->withToken($apiKey)
                ->timeout(config('services.omniroute.timeout', 15))
                ->post(config('services.omniroute.endpoint'), [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Klasifikasikan catatan laundry dalam Bahasa Indonesia. Balas hanya JSON valid dengan keys category dan care_instructions. category harus ordinary, stain, atau color_bleed. care_instructions adalah arahan singkat dan hati-hati. Jangan pernah menjanjikan noda akan hilang atau hasil tertentu.',
                        ],
                        ['role' => 'user', 'content' => $data['notes']],
                    ],
                    'temperature' => 0.2,
                ]);
            $response->throw();
        } catch (ConnectionException) {
            return response()->json([
                'message' => 'Layanan AI tidak dapat dihubungi. Silakan pilih kategori dan isi arahan secara manual.',
            ], 503);
        } catch (RequestException) {
            return response()->json([
                'message' => 'Layanan AI gagal memproses permintaan. Silakan pilih kategori dan isi arahan secara manual.',
            ], 502);
        }

        $content = $response->json('choices.0.message.content');
        if (! is_string($content)) {
            return $this->invalidAiResponse();
        }

        $content = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($content));
        $suggestion = json_decode($content, true);

        if (
            ! is_array($suggestion)
            || ! in_array($suggestion['category'] ?? null, self::CATEGORIES, true)
            || ! is_string($suggestion['care_instructions'] ?? null)
            || trim($suggestion['care_instructions']) === ''
            || mb_strlen($suggestion['care_instructions']) > 500
        ) {
            return $this->invalidAiResponse();
        }

        return response()->json([
            'data' => [
                'category' => $suggestion['category'],
                'care_instructions' => trim($suggestion['care_instructions']),
            ],
            'requires_confirmation' => true,
        ]);
    }

    private function invalidAiResponse(): JsonResponse
    {
        return response()->json([
            'message' => 'Jawaban AI tidak sesuai format. Silakan pilih kategori dan isi arahan secara manual.',
        ], 502);
    }
}
