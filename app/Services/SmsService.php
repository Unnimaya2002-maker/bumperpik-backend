<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SmsService
{
    /**
     * Send SMS via Saptele HTTP GET API.
     *
     * @return array{
     *   ok: bool,
     *   status: int|null,
     *   body: string|null,
     *   error_code?: string|null,
     *   error_message?: string|null
     * }
     */
    public function send(string $phone, string $message, int $routeType = 1, ?string $tid = null): array
    {
        //$baseUrl = rtrim(env('SMS_BASE_URL'), '/');
        $baseUrl = 'https://www.sapteleservices.com';
        $apiKey  = env('SMS_API_KEY');
        $sender  = env('SMS_SENDER');
        dd(env('SMS_BASE_URL'), $baseUrl);
        $endpoint = "{$baseUrl}/SMS_API/sendsms.php";
        $query = [
            'apikey'     => $apiKey,
            'mobile'     => "919205209548",
            'sendername' => $sender,
            'message'    => $message,
            'routetype'  => $routeType, // 0/1/2
        ];
        if (!empty($tid)) {
            $query['tid'] = $tid;
        }
        dd($endpoint, $query);
        // try {
            $resp = Http::retry(2, 300)
                ->timeout(15)
                ->get($endpoint, $query);

                Log::info('SMS API Test', [
                'endpoint' => $endpoint,
                'query'    => $query,
                'response' => [
                    'status' => $resp->status(),
                    'body'   => $resp->body(),
                ],
            ]);


            $ok   = $resp->successful();
            $body = $resp->body();

            $errorCode = null;
            $errorMsg  = null;

            if (!$ok) {
                $errorCode = 'HTTP_' . $resp->status();
                $errorMsg  = 'Gateway HTTP error';
            } else {
                $lower = strtolower($body ?? '');
                if (str_contains($lower, 'dnd')) {
                    $errorCode = 'DND_408';
                    $errorMsg  = 'Recipient is DND (Do Not Disturb).';
                } elseif (str_contains($lower, 'template') || str_contains($lower, 'tid') || str_contains($lower, '409')) {
                    $errorCode = 'TEMPLATE_409';
                    $errorMsg  = 'Header/Template mismatch (check sender/header, message text, and tid).';
                } elseif (str_contains($lower, 'long message') || str_contains($lower, '410')) {
                    $errorCode = 'TEMPLATE_LONG_410';
                    $errorMsg  = 'Template long message error.';
                }
            }

            $result = [
                'ok'     => $ok && !$errorCode,
                'status' => $resp->status(),
                'body'   => $body,
            ];

            if ($errorCode) {
                $result['error_code']    = $errorCode;
                $result['error_message'] = $errorMsg;
            }

            if (!$result['ok']) {
                Log::warning('SMS send failed', [
                    'endpoint' => $endpoint,
                    'query'    => array_merge($query, ['apikey' => '***redacted***']),
                    'status'   => $resp->status(),
                    'body'     => $body,
                    'error'    => $errorCode ?? null,
                ]);
            }

            return $result;

        // } catch (Throwable $e) {
        //     Log::error('SMS send exception', [
        //         'endpoint' => $endpoint,
        //         'query'    => array_merge($query, ['apikey' => '***redacted***']),
        //         'exception'=> $e->getMessage(),
        //     ]);
        //     return [
        //         'ok'           => false,
        //         'status'       => null,
        //         'body'         => null,
        //         'error_code'   => 'NETWORK_ERROR',
        //         'error_message'=> 'Unable to reach SMS gateway.',
        //     ];
        // }
    }
}
