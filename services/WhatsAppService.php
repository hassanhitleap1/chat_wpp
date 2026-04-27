<?php

namespace app\services;

use app\models\WhatsappAccount;
use Yii;

class WhatsAppService
{
    private WhatsappAccount $account;
    private string $baseUrl;

    public function __construct(WhatsappAccount $account)
    {
        $this->account = $account;
        $this->baseUrl = "https://graph.facebook.com/{$account->api_version}/{$account->phone_number_id}";
    }

    // ── Send Text ─────────────────────────────────────────────────────────────

    public function sendTextMessage(string $to, string $body): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'text',
            'text'              => ['body' => $body, 'preview_url' => false],
        ];

        $response = $this->post('/messages', $payload);

        if (isset($response['messages'][0]['id'])) {
            return ['success' => true, 'wa_message_id' => $response['messages'][0]['id'], 'error' => null];
        }

        return ['success' => false, 'wa_message_id' => null, 'error' => $this->extractError($response)];
    }

    // ── Send Template ─────────────────────────────────────────────────────────

    public function sendTemplateMessage(string $to, string $templateName, string $langCode = 'en_US', array $components = []): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'template',
            'template'          => [
                'name'       => $templateName,
                'language'   => ['code' => $langCode],
                'components' => $components,
            ],
        ];

        $response = $this->post('/messages', $payload);

        if (isset($response['messages'][0]['id'])) {
            return ['success' => true, 'wa_message_id' => $response['messages'][0]['id'], 'error' => null];
        }

        return ['success' => false, 'wa_message_id' => null, 'error' => $this->extractError($response)];
    }

    // ── Read Receipt ──────────────────────────────────────────────────────────

    public function markAsRead(string $waMessageId): bool
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'status'            => 'read',
            'message_id'        => $waMessageId,
        ];

        $response = $this->post('/messages', $payload);
        return isset($response['success']) && $response['success'];
    }

    // ── Media ─────────────────────────────────────────────────────────────────

    public function getMediaUrl(string $mediaId): ?string
    {
        $url      = "https://graph.facebook.com/{$this->account->api_version}/{$mediaId}";
        $response = $this->get($url);
        return $response['url'] ?? null;
    }

    public function downloadMedia(string $mediaId): ?string
    {
        $mediaUrl = $this->getMediaUrl($mediaId);
        if (!$mediaUrl) {
            return null;
        }

        $ch = curl_init($mediaUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ["Authorization: Bearer {$this->account->access_token}"],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $data     = curl_exec($ch);
        $mimeType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        if (!$data) {
            return null;
        }

        $ext      = $this->mimeToExtension($mimeType);
        $filename = 'media_' . $mediaId . '.' . $ext;
        $dir      = Yii::getAlias('@webroot/uploads/media');

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($path, $data);

        return Yii::getAlias('@web/uploads/media') . '/' . $filename;
    }

    // ── Webhook Verification ──────────────────────────────────────────────────

    public static function verifyWebhookSignature(string $payload, string $signature, string $secret): bool
    {
        if (!str_starts_with($signature, 'sha256=')) {
            return false;
        }
        $expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);
        return hash_equals($expected, $signature);
    }

    // ── HTTP helpers ──────────────────────────────────────────────────────────

    private function post(string $endpoint, array $payload): array
    {
        $url = str_starts_with($endpoint, 'http') ? $endpoint : $this->baseUrl . $endpoint;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                "Authorization: Bearer {$this->account->access_token}",
            ],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $errno    = curl_errno($ch);
        curl_close($ch);

        if ($errno) {
            Yii::error("WhatsAppService cURL error #{$errno} on POST {$url}", __CLASS__);
            return ['error' => ['message' => "cURL error #{$errno}"]];
        }

        return json_decode($response, true) ?? [];
    }

    private function get(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ["Authorization: Bearer {$this->account->access_token}"],
            CURLOPT_TIMEOUT        => 10,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    private function extractError(array $response): string
    {
        return $response['error']['message'] ?? $response['error']['error_data']['details'] ?? 'Unknown API error';
    }

    private function mimeToExtension(?string $mime): string
    {
        return match (true) {
            str_contains((string)$mime, 'jpeg')    => 'jpg',
            str_contains((string)$mime, 'png')     => 'png',
            str_contains((string)$mime, 'gif')     => 'gif',
            str_contains((string)$mime, 'webp')    => 'webp',
            str_contains((string)$mime, 'pdf')     => 'pdf',
            str_contains((string)$mime, 'audio')   => 'ogg',
            str_contains((string)$mime, 'video')   => 'mp4',
            default                                 => 'bin',
        };
    }
}
