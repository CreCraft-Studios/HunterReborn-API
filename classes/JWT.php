<?php

class JWT
{
    private string $privateKey;
    private string $publicKey;

    public function __construct()
    {
        $this->privateKey = str_replace(['\r\n', '\n'], "\n", $_ENV["JWT_PRIVATE"]);
        $this->publicKey = str_replace(['\r\n', '\n'], "\n", $_ENV["JWT_PUBLIC"]);
    }

    private static function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function decode(string $data): string
    {
        return base64_decode(
            strtr($data, '-_', '+/')
            . str_repeat('=', (4 - strlen($data) % 4) % 4),
            true
        );
    }

    public function sign(array $payload): string
    {
        $header = [
            "typ" => "JWT",
            "alg" => "RS256"
        ];

        $encodedHeader = self::base64url(
            json_encode($header, JSON_THROW_ON_ERROR)
        );

        $encodedPayload = self::base64url(
            json_encode($payload, JSON_THROW_ON_ERROR)
        );

        $input = $encodedHeader . "." . $encodedPayload;

        $key = openssl_pkey_get_private($this->privateKey);

        if ($key === false) {
            throw new RuntimeException("Invalid RSA private key");
        }

        if (!openssl_sign($input, $signature, $key, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException("JWT signing failed");
        }

        return $input . "." . self::base64url($signature);
    }

    public function verify(string $token): array|false
    {
        $parts = explode(".", $token);

        if (count($parts) !== 3) {
            return false;
        }

        [$header, $payload, $signature] = $parts;

        try {
            $decodedHeader = json_decode(
                self::decode($header),
                true,
                flags: JSON_THROW_ON_ERROR
            );

            if (($decodedHeader["alg"] ?? null) !== "RS256") {
                return false;
            }

            $decodedPayload = json_decode(
                self::decode($payload),
                true,
                flags: JSON_THROW_ON_ERROR
            );

            $key = openssl_pkey_get_public($this->publicKey);

            if ($key === false) {
                return false;
            }

            $valid = openssl_verify(
                $header . "." . $payload,
                self::decode($signature),
                $key,
                OPENSSL_ALGO_SHA256
            );

            if ($valid !== 1) {
                return false;
            }

            return $decodedPayload;

        } catch (Throwable $e) {
            return false;
        }
    }
}

?>