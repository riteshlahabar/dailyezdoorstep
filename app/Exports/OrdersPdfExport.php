<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\Order;

class OrdersPdfExport implements FromView
{
    public function view(): View
    {
        // Make sure to eager load necessary relationships
        $orders = Order::getExportDataToPdf();

        return view('exports.orders_pdf', compact('orders'));
    }
}
