<?php

class StripePaymentClient
{
    private string $secretKey;

    public function __construct(string $secretKey)
    {
        $this->secretKey = $secretKey;
    }

    public function createPaymentIntent(
        int $amountOre,
        string $description,
        array $metadata = []
    ): array {

        $postFields = [
            'amount' => $amountOre,
            'currency' => 'dkk',
            'description' => $description,
            'automatic_payment_methods[enabled]' => 'true',
        ];

        foreach ($metadata as $key => $value) {
            $postFields['metadata[' . $key . ']'] = (string) $value;
        }

        $ch = curl_init(
            'https://api.stripe.com/v1/payment_intents'
        );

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

        $data = json_decode($raw, true) ?: [];

        if (
            $code < 200 ||
            $code >= 300 ||
            empty($data['id']) ||
            empty($data['client_secret'])
        ) {
            throw new RuntimeException(
                'Stripe PaymentIntent error: ' .
                    ($data['error']['message'] ?? $raw)
            );
        }

        return $data;
    }
    public function retrievePaymentIntent(string $paymentIntentId): array
    {
        $ch = curl_init(
            'https://api.stripe.com/v1/payment_intents/' .
                urlencode($paymentIntentId)
        );

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->secretKey . ':',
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

        $data = json_decode($raw, true) ?: [];

        if (
            $code < 200 ||
            $code >= 300 ||
            empty($data['id'])
        ) {
            throw new RuntimeException(
                'Stripe PaymentIntent retrieval error: ' .
                    ($data['error']['message'] ?? $raw)
            );
        }

        return $data;
    }
}
