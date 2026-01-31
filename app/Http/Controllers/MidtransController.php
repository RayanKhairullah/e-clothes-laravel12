<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    protected MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Handle payment notification from Midtrans
     */
    public function notification(Request $request): JsonResponse
    {
        Log::info('Midtrans notification received', $request->all());

        $result = $this->midtrans->handleNotification($request->all());

        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Handle finish redirect from Midtrans
     */
    public function finish(Request $request)
    {
        $orderId = $request->get('order_id');
        
        if ($orderId) {
            // Get transaction status
            $status = $this->midtrans->getTransactionStatus($orderId);
            
            if ($status['success']) {
                $transactionStatus = $status['data']['transaction_status'] ?? 'pending';
                
                if (in_array($transactionStatus, ['capture', 'settlement'])) {
                    return redirect()->route('shop.payment.success', ['order_id' => $orderId])
                        ->with('success', 'Payment successful!');
                }
            }
        }

        return redirect()->route('shop.payment.pending', ['order_id' => $orderId])
            ->with('info', 'Payment is being processed');
    }

    /**
     * Handle unfinish redirect from Midtrans
     */
    public function unfinish(Request $request)
    {
        $orderId = $request->get('order_id');
        
        return redirect()->route('shop.payment.pending', ['order_id' => $orderId])
            ->with('warning', 'Payment not completed. Please complete your payment.');
    }

    /**
     * Handle error redirect from Midtrans
     */
    public function error(Request $request)
    {
        $orderId = $request->get('order_id');
        
        return redirect()->route('shop.payment.failed', ['order_id' => $orderId])
            ->with('error', 'Payment failed. Please try again.');
    }
}
