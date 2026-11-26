<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\OrderProductsDelivery;

class RevenuePdfExport implements FromView
{
    public function view(): View
    {
        // Make sure to eager load necessary relationships
        $orders = OrderProductsDelivery::getRevenueReportToPdf();

        return view('exports.revenue_pdf', compact('orders'));
    }
}
