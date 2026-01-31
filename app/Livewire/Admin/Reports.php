<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Exports\SalesReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Reports extends Component
{
    public string $period = 'monthly'; // 'daily', 'monthly', 'yearly'
    public string $startDate = '';
    public string $endDate = '';

    public function mount(): void
    {
        $this->authorize('view orders');
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function exportExcel()
    {
        $data = $this->getReportData();
        return Excel::download(new SalesReportExport($data), "sales_report_{$this->period}.xlsx");
    }

    public function exportPdf()
    {
        $data = $this->getReportData();
        $totalTurnover = collect($data)->sum('turnover');
        $totalProfit = collect($data)->sum('profit');
        $totalOrders = collect($data)->sum('order_count');

        $pdf = Pdf::loadView('reports.sales-pdf', [
            'reportData' => $data,
            'totalTurnover' => $totalTurnover,
            'totalProfit' => $totalProfit,
            'totalOrders' => $totalOrders,
            'period' => $this->period,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, "sales_report_{$this->period}.pdf");
    }

    protected function getReportData(): array
    {
        $query = Order::query()
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ]);

        $orders = $query->with('items.product')->get();

        $grouped = [];

        foreach ($orders as $order) {
            $key = match($this->period) {
                'daily' => $order->created_at->format('Y-m-d'),
                'monthly' => $order->created_at->format('Y-m'),
                'yearly' => $order->created_at->format('Y'),
                default => $order->created_at->format('Y-m-d'),
            };

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'label' => $key,
                    'order_count' => 0,
                    'turnover' => 0,
                    'cost' => 0,
                    'profit' => 0,
                ];
            }

            $grouped[$key]['order_count']++;
            $grouped[$key]['turnover'] += $order->total;
            
            // Profit Calculation: (Subtotal - Discount) - Cost
            // Note: Tax is typically excluded from profit calculations as it's a pass-through
            $orderCost = 0;
            foreach ($order->items as $item) {
                $orderCost += ($item->product->cost ?? 0) * $item->quantity;
            }

            $grouped[$key]['cost'] += $orderCost;
            $grouped[$key]['profit'] += ($order->subtotal - $order->discount) - $orderCost;
        }

        // Sort by key descending (newest first)
        krsort($grouped);

        return array_values($grouped);
    }

    #[Layout('components.layouts.admin')]
    public function render(): View
    {
        return view('livewire.admin.reports', [
            'reportData' => $this->getReportData(),
            'totalTurnover' => collect($this->getReportData())->sum('turnover'),
            'totalProfit' => collect($this->getReportData())->sum('profit'),
            'totalOrders' => collect($this->getReportData())->sum('order_count'),
        ]);
    }
}
