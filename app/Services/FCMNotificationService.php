<?php

namespace App\Services;

use Google\Auth\OAuth2;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;

class FCMNotificationService
{
    protected $projectId;
    protected $credentialsPath;

    public function __construct()
    {
        $this->credentialsPath = public_path('firebase/bumperpick-key.json');
        $this->projectId = json_decode(file_get_contents($this->credentialsPath), true)['project_id'];
    }

    public function getAccessToken()
    {
        $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];

        $credentials = new ServiceAccountCredentials(
            $scopes,
            $this->credentialsPath
        );

        $authToken = $credentials->fetchAuthToken();

        return $authToken['access_token'];
    }

    public function sendToTopic($topic, $title, $body)
    {
        $accessToken = $this->getAccessToken();

        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        $message = [
            'message' => [
                'topic' => $topic,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
            ]
        ];

        $response = Http::withToken($accessToken)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, $message);

        return $response->json();
    }

    public function sendToDevice($token, $title, $body, $data = [])
    {
        $accessToken = $this->getAccessToken();

        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        $message = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
            ]
        ];

        if (!empty($data) && is_array($data)) {
            $message['message']['data'] = [];
            foreach ($data as $k => $v) {
                if (is_bool($v)) {
                    $message['message']['data'][$k] = $v ? '1' : '0';
                } elseif (is_scalar($v)) {
                    $message['message']['data'][$k] = (string) $v;
                } else {
                    $message['message']['data'][$k] = json_encode($v);
                }
            }
        }

        $response = Http::withToken($accessToken)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, $message);

        return $response->json();
    }
}
