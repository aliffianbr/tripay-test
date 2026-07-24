<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Services\TripayService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class InvoiceController extends Controller
{
    public function __construct(
        protected TripayService $tripayService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Invoices/Index', [
            'invoices' => $this->invoiceQuery()->get(),
            'mode' => 'buyer',
        ]);
    }

    public function adminIndex(): Response
    {
        return Inertia::render('Invoices/Index', [
            'invoices' => $this->invoiceQuery()->get(),
            'mode' => 'admin',
        ]);
    }

    public function checkStatus(string $reference): RedirectResponse
    {
        $invoice = Invoice::query()
            ->where('tripay_reference', $reference)
            ->firstOrFail();

        try {
            $response = $this->tripayService->getDetailTransaction($reference);
        } catch (RuntimeException $exception) {
            return redirect()->back()->with('error', $exception->getMessage());
        }

        if (! ($response['success'] ?? false)) {
            return redirect()->back()->with(
                'error',
                $response['message'] ?? 'Gagal mengecek status transaksi TriPay.',
            );
        }

        $invoice->update([
            'raw_response' => $response,
        ]);

        $status = strtoupper((string) ($response['data']['status'] ?? 'UNKNOWN'));

        return redirect()->back()->with('success', "Status transaksi diperbarui: {$status}");
    }

    protected function invoiceQuery()
    {
        return Invoice::query()
            ->with('product')
            ->latest();
    }
}
