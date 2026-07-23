<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InvoiceController extends Controller
{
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

    protected function invoiceQuery()
    {
        return Invoice::query()
            ->with('product')
            ->latest();
    }
}
