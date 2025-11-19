<?php

namespace App\Helpers;

use Exception;

class RSAHelper
{
    /**
     * Build the string to be signed:
     * Sort by ASCII, remove empty values and "sign".
     */
    protected static function buildSignString(array $params): string
    {
        // Remove null, empty string, and the 'sign' field
        $params = array_filter($params, function ($value, $key) {
            return $key !== 'sign' && $value !== '' && $value !== null;
        }, ARRAY_FILTER_USE_BOTH);

        // Sort by ASCII (ksort is ASCII sort for string keys)
        ksort($params);

        // Build key=value&key2=value2...
        $pairs = [];
        foreach ($params as $key => $value) {
            $pairs[] = $key . '=' . $value;
        }

        return implode('&', $pairs);
    }

    /**
     * Retrieve merchant private key from config or ENV.
     */
    protected static function getPrivateKey()
    {
        $privateKey = config('payment.gateways.flashpay.private_key')
            ?? env('FLASHPAY_PRIVATE_KEY');

        if (!$privateKey) {
            throw new Exception("RSA private key not configured.");
        }

        // If base64 encoded, decode it
        if (!str_contains($privateKey, '-----BEGIN')) {
            $privateKey = base64_decode($privateKey);
        }

        $key = openssl_pkey_get_private($privateKey);

        if (!$key) {
            throw new Exception("Invalid RSA private key format.");
        }

        return $key;
    }

    /**
     * Sign parameters using RSA SHA256, return base64 signature
     */
    public static function sign(array $params): string
    {
        $stringToSign = self::buildSignString($params);

        $privateKey = self::getPrivateKey();

        $signature = '';
        $ok = openssl_sign($stringToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        if (!$ok) {
            throw new Exception("RSA signing failed.");
        }

        return base64_encode($signature);
    }

    /**
     * Verify callback signature using platform public key.
     */
    public static function verify(array $params, string $signature): bool
    {
        $publicKey = config('payment.gateways.flashpay.public_key')
            ?? env('FLASHPAY_PUBLIC_KEY');

        if (!$publicKey) {
            return false;
        }

        if (!str_contains($publicKey, '-----BEGIN')) {
            $publicKey = base64_decode($publicKey);
        }

        $key = openssl_pkey_get_public($publicKey);

        if (!$key) {
            return false;
        }

        $stringToVerify = self::buildSignString($params);

        $result = openssl_verify(
            $stringToVerify,
            base64_decode($signature),
            $key,
            OPENSSL_ALGO_SHA256
        );

        return $result === 1;
    }
}
