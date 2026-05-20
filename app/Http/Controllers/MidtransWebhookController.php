<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Setup Midtrans config
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        try {
            $notification = new Notification();

            $order_id          = $notification->order_id;
            $transaction_status = $notification->transaction_status;
            $fraud_status      = $notification->fraud_status;
            $payment_type      = $notification->payment_type;

            Log::info('Midtrans Webhook', [
                'order_id'           => $order_id,
                'transaction_status' => $transaction_status,
                'fraud_status'       => $fraud_status,
                'payment_type'       => $payment_type,
            ]);

            // Format order_id dari Midtrans: "PRANA-{id}"
            $real_order_id = str_replace('PRANA-', '', $order_id);
            $order = Order::find($real_order_id);

            if (!$order) {
                Log::warning('Midtrans Webhook: Order not found', ['order_id' => $order_id]);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Update status berdasarkan notifikasi Midtrans
            if ($transaction_status == 'capture') {
                if ($fraud_status == 'challenge') {
                    $order->payment_status = 'pending';
                    $order->status         = 'new';
                } elseif ($fraud_status == 'accept') {
                    $order->payment_status = 'paid';
                    $order->status         = 'processing';
                }
            } elseif ($transaction_status == 'settlement') {
                $order->payment_status = 'paid';
                $order->status         = 'processing';
            } elseif ($transaction_status == 'pending') {
                $order->payment_status = 'pending';
                $order->status         = 'new';
            } elseif (in_array($transaction_status, ['deny', 'expire', 'cancel'])) {
                $order->payment_status = 'failed';
                $order->status         = 'cancelled';
            }

            $order->save();

            return response()->json(['message' => 'OK'], 200);

        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return response()->json(['message' => 'Error'], 500);
        }
    }
}