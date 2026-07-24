<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TripayService
{
    protected string $baseUrl = 'https://tripay.co.id/api-sandbox';

    public function __construct(
        protected ?string $apiKey = null,
        protected ?string $privateKey = null,
        protected ?string $merchantCode = null,
    ) {
        $this->apiKey = $apiKey ?? (string) env('TRIPAY_API_KEY');
        $this->privateKey = $privateKey ?? (string) env('TRIPAY_PRIVATE_KEY');
        $this->merchantCode = $merchantCode ?? (string) env('TRIPAY_MERCHANT_CODE');
    }

    public function getPaymentChannels(): array
    {
        $response = Http::withoutVerifying()
            ->withHeaders($this->headers())
            ->get("{$this->baseUrl}/merchant/payment-channel");

        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengambil channel pembayaran TriPay.');
        }

        $payload = $response->json();

        return $payload['data'] ?? [];
    }

    public function createTransaction(
        Product $product,
        string $paymentMethod,
        string $buyerEmail,
        string $buyerPhone,
    ): array {
        $merchantRef = $product->reference.'-'.time();
        $amount = $product->price;
        $signature = $this->generateSignature($merchantRef, $amount);

        $response = Http::withoutVerifying()
            ->withHeaders($this->headers())
            ->post("{$this->baseUrl}/transaction/create", [
                'method' => $paymentMethod,
                'merchant_ref' => $merchantRef,
                'amount' => $amount,
                'customer_name' => 'Customer',
                'customer_email' => $buyerEmail,
                'customer_phone' => $buyerPhone,
                'order_items' => [
                    [
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => 1,
                    ],
                ],
                'signature' => $signature,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal membuat transaksi TriPay.');
        }

        return $response->json() ?? [];
    }

    public function getDetailTransaction(string $reference): array
    {
        $response = Http::withoutVerifying()
            ->withHeaders($this->headers())
            ->get("{$this->baseUrl}/transaction/detail", [
                'reference' => $reference,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengambil detail transaksi TriPay.');
        }

        return $response->json() ?? [];
    }

    public function generateSignature(string $merchantRef, int $amount): string
    {
        return hash_hmac(
            'sha256',
            $this->merchantCode.$merchantRef.$amount,
            $this->privateKey,
        );
    }

    protected function headers(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->apiKey,
            'Accept' => 'application/json',
        ];
    }
}
