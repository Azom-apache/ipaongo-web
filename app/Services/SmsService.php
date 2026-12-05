<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function isConfigured(): bool
    {
        return filled(config('sms.url')) && filled(config('sms.api_key')) && filled(config('sms.sender_id'));
    }

    /**
     * Turn a Bangladeshi mobile number into 8801XXXXXXXXX, or null if it is not one.
     */
    public static function normalize(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if (preg_match('/^8801[3-9]\d{8}$/', $digits)) {
            return $digits;
        }
        if (preg_match('/^01[3-9]\d{8}$/', $digits)) {
            return '88' . $digits;
        }
        if (preg_match('/^1[3-9]\d{8}$/', $digits)) {
            return '880' . $digits;
        }

        return null;
    }

    /**
     * Send one message to many numbers, in batches.
     *
     * @return array{sent:int, failed:int, responses:array}
     */
    public function send(array $numbers, string $message): array
    {
        $sent = 0;
        $failed = 0;
        $responses = [];
        $type = preg_match('/[^\x00-\x7F]/', $message) ? 'unicode' : 'text';

        foreach (array_chunk($numbers, max(1, config('sms.batch_size'))) as $batch) {
            try {
                $response = Http::asForm()->timeout(30)->post(config('sms.url'), [
                    'api_key' => config('sms.api_key'),
                    'type' => $type,
                    'contacts' => implode(config('sms.separator'), $batch),
                    'senderid' => config('sms.sender_id'),
                    'msg' => $message,
                ]);
                $body = trim($response->body());
                $responses[] = $body;

                if ($response->successful() && !$this->looksLikeError($body)) {
                    $sent += count($batch);
                } else {
                    $failed += count($batch);
                }
            } catch (\Throwable $e) {
                Log::error('SMS send failed: ' . $e->getMessage());
                $responses[] = 'ERROR: ' . $e->getMessage();
                $failed += count($batch);
            }
        }

        return compact('sent', 'failed', 'responses');
    }

    private function looksLikeError(string $body): bool
    {
        return $body === '' || preg_match('/error|invalid|fail|denied|insufficient|unauthori[sz]ed/i', $body) === 1;
    }
}
