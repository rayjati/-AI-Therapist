<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Message; // Import model Message
use Exception;

class ChatController extends Controller
{
    /**
     * Mengambil riwayat pesan dari database
     */
    public function getHistory()
    {
        try {
            $messages = Message::orderBy('created_at', 'asc')->get();
            return response()->json($messages);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil mood terakhir untuk ditampilkan di MoodCard.vue
     */
    public function getLastMood()
    {
        try {
            $lastMessage = Message::latest()->first();
            return response()->json([
                'mood' => $lastMessage ? $lastMessage->mood : 'CALM',
                'updated_at' => $lastMessage ? $lastMessage->created_at->diffForHumans() : 'Just now'
            ]);
        } catch (Exception $e) {
            return response()->json(['mood' => 'CALM'], 200);
        }
    }

    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        $apiKey = env('GEMINI_API_KEY');
        $userMessage = $request->input('message');

        try {
            /**
             * Prompt dimodifikasi agar AI memberikan label mood di akhir jawaban.
             */
            $prompt = "Kamu adalah AI Therapist yang ramah. Jawab dengan empati: " . $userMessage . 
                      ". Di akhir jawabanmu, tambahkan tepat satu label mood dalam kurung kotak dari pilihan berikut: [CALM], [HAPPY], [SAD], [ANXIOUS], [TIRED].";

            $response = Http::withoutVerifying() 
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $fullReply = $data['candidates'][0]['content']['parts'][0]['text'];

                    // Logika untuk mengambil label mood (misal: [SAD]) dari teks AI
                    $mood = 'CALM'; // Default jika tidak terdeteksi
                    if (preg_match('/\[(CALM|HAPPY|SAD|ANXIOUS|TIRED)\]/i', $fullReply, $matches)) {
                        $mood = strtoupper($matches[1]);
                        // Hapus label [MOOD] dari teks jawaban agar tidak tampil di chat user
                        $aiReply = trim(str_replace($matches[0], '', $fullReply));
                    } else {
                        $aiReply = $fullReply;
                    }

                    // SIMPAN KE DATABASE (Termasuk kolom mood)
                    Message::create([
                        'user_message' => $userMessage,
                        'ai_response'  => $aiReply,
                        'mood'         => $mood,
                    ]);

                    return response()->json([
                        'reply' => $aiReply,
                        'mood'  => $mood
                    ]);
                }
            }

            $errorData = $response->json();
            return response()->json([
                'reply' => 'Ada kendala pada sistem AI: ' . ($errorData['error']['message'] ?? 'Gagal menghubungi server.'),
                'debug' => $errorData 
            ], $response->status());

        } catch (Exception $e) {
            return response()->json([
                'reply' => 'Terjadi kesalahan sistem di server.',
                'error_detail' => $e->getMessage() 
            ], 500);
        }
    }
}