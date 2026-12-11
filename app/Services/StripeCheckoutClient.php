<?php

class StripeCheckoutClient
{
    private string $secretKey;

    public function __construct(string $secretKey)
    {
        $this->secretKey = $secretKey;
    }

    public function createSession(
        int $amountOre,
        string $description,
        string $successUrl,
        string $cancelUrl,
        array $metadata = []
    ): array {
        $postFields = [
            'mode' => 'payment',
            'currency' => 'dkk',
            'line_items[0][price_data][currency]' => 'dkk',
            'line_items[0][price_data][product_data][name]' => $description,
            'line_items[0][price_data][unit_amount]' => $amountOre,
            'line_items[0][quantity]' => 1,
            'success_url' => $successUrl . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $cancelUrl,
        ];

        foreach ($metadata as $key => $value) {
            $postFields['metadata[' . $key . ']'] = (string) $value;
        }

        $ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->secretKey . ':',
            CURLOPT_POSTFIELDS => http_build_query($postFields),
            CURLOPT_CAINFO => 'C:/wamp64/bin/php/php8.3.28/extras/ssl/cacert.pem',
        ]);

        $raw = curl_exec($ch);

        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException(
                "Stripe cURL error ($curlErrno): $curlError"
            );
        }

        $data = json_decode((string) $raw, true) ?: [];
        if ($code < 200 || $code >= 300 || empty($data['url'])) {
            throw new RuntimeException('Stripe session error: ' . ($data['error']['message'] ?? $raw));
        }

        return $data;
    }

    public function isSessionPaid(string $sessionId): bool
    {
        $ch = curl_init('https://api.stripe.com/v1/checkout/sessions/' . urlencode($sessionId));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->secretKey . ':',
            CURLOPT_CAINFO => 'C:/wamp64/bin/php/php8.3.28/extras/ssl/cacert.pem',
        ]);

        $raw = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code < 200 || $code >= 300) {
            return false;
        }

        $data = json_decode((string) $raw, true) ?: [];
        return ($data['payment_status'] ?? '') === 'paid';
    }
}
