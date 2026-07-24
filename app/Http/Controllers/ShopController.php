<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Product;
use App\Services\TripayService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ShopController extends Controller
{
    public function __construct(
        protected TripayService $tripayService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Shop/Index', [
            'products' => Product::query()->latest()->get(),
        ]);
    }

    public function checkoutData(Product $product): Response
    {
        try {
            $paymentChannels = $this->tripayService->getPaymentChannels();
        } catch (RuntimeException $exception) {
            return Inertia::render('Shop/Index', [
                'products' => Product::query()->latest()->get(),
                'checkoutProduct' => $product,
                'paymentChannels' => [],
                'checkoutError' => $exception->getMessage(),
            ]);
        }

        return Inertia::render('Shop/Index', [
            'products' => Product::query()->latest()->get(),
            'checkoutProduct' => $product,
            'paymentChannels' => $paymentChannels,
        ]);
    }

    public function store(Request $request, Product $product): SymfonyResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'string'],
            'buyer_email' => ['required', 'email'],
            'buyer_phone' => ['required', 'string', 'max:20'],
        ]);

        try {
            $response = $this->tripayService->createTransaction(
                $product,
                $validated['payment_method'],
                $validated['buyer_email'],
                $validated['buyer_phone'],
            );
        } catch (RuntimeException $exception) {
            return redirect()->back()->with('error', $exception->getMessage());
        }

        if (! ($response['success'] ?? false)) {
            return redirect()->back()->with(
                'error',
                $response['message'] ?? 'Gagal membuat transaksi TriPay.',
            );
        }

        $data = $response['data'] ?? [];

        Invoice::create([
            'product_id' => $product->id,
            'tripay_reference' => $data['reference'] ?? $data['merchant_ref'] ?? '',
            'buyer_email' => $validated['buyer_email'],
            'buyer_phone' => $validated['buyer_phone'],
            'raw_response' => $response,
        ]);

        $checkoutUrl = $data['checkout_url'] ?? null;

        if (! $checkoutUrl) {
            return redirect()->route('invoices.index')
                ->with('success', 'Transaksi berhasil dibuat.');
        }

        return Inertia::location($checkoutUrl);
    }
}
