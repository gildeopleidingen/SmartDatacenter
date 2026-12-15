<?php

namespace App\Services;

class RelayDownlinkService
{
    public static function setFromAlarm($alarm)
    {
        $token = $_ENV['TTN_TOKEN'] ?? getenv('TTN_TOKEN') ?? null;
        $url = $_ENV['TTN_DOWNLINK_URL_2'] ?? getenv('TTN_DOWNLINK_URL_2') ?? null;

        if (!$token || !$url) {
            return [
                'success' => false,
                'response' => 'Missing TTN relay configuration',
                'status' => 0,
                'headers' => []
            ];
        }

        $relayOn = ((int) $alarm === 2);
        $channelMask = 0x0001; // channel 1
        $channelState = $relayOn ? $channelMask : 0x0000;
        $payload = pack('CCnn', 0x01, 0x22, $channelMask, $channelState);

        $envPort = $_ENV['TTN_RELAY_PORT'] ?? getenv('TTN_RELAY_PORT');
        $port = ($envPort !== false && $envPort !== null && $envPort !== '') ? (int) $envPort : 1;

        $data = [
            'downlinks' => [
                [
                    'f_port' => $port,
                    'frm_payload' => base64_encode($payload),
                    'priority' => 'NORMAL',
                    'confirmed' => false
                ]
            ]
        ];

        $options = [
            'http' => [
                'method' => 'POST',
                'header' => [
                    'Authorization: Bearer ' . $token,
                    'Content-Type: application/json'
                ],
                'content' => json_encode($data),
                'ignore_errors' => true,
                'timeout' => 15
            ]
        ];

        $context = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        $status = 0;
        if (!empty($http_response_header)) {
            $statusLine = $http_response_header[0] ?? '';
            preg_match('/HTTP\/\S+\s+(\d{3})/', $statusLine, $matches);
            $status = (int) ($matches[1] ?? 0);
        }

        return [
            'success' => $status >= 200 && $status < 300,
            'relay_on' => $relayOn,
            'response' => $response,
            'status' => $status,
            'headers' => $http_response_header ?? []
        ];
    }
}
