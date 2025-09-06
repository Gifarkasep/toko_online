<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class TransactionController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.serverKey');
        Config::$isProduction = filter_var(config('midtrans.isProduction'), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized  = filter_var(config('midtrans.isSanitized'), FILTER_VALIDATE_BOOLEAN);
        Config::$is3ds        = filter_var(config('midtrans.is3ds'), FILTER_VALIDATE_BOOLEAN);
    }

    public function processMidtransPayment(Request $request)
    {
        try {
            $request->validate([
                'name'       => 'required|string',
                'phone'      => 'nullable|string',
                'total'      => 'required|numeric',
                'cart_items' => 'required|json',
            ]);

            $transactionCode = 'TRX-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

            $items = json_decode($request->cart_items, true);
            if (empty($items)) {
                throw new \Exception('Cart items invalid.');
            }

            // Format ulang item_details sesuai Midtrans
            $itemDetails = array_map(function ($item) {
                return [
                    'id'       => $item['id'] ?? uniqid(),
                    'price'    => (int) ($item['price'] ?? 0),
                    'quantity' => (int) ($item['quantity'] ?? 1),
                    'name'     => $item['name'] ?? 'Item',
                ];
            }, $items);

            // Hitung ulang grossAmount biar konsisten
            $grossAmount = array_reduce($itemDetails, function ($carry, $i) {
                return $carry + ($i['price'] * $i['quantity']);
            }, 0);

            $params = [
                'transaction_details' => [
                    'order_id'     => $transactionCode,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $request->name,
                    'phone'      => $request->phone ?? '-',
                ],
                'item_details' => $itemDetails,
            ];

            $snapToken = Snap::getSnapToken($params);

            Transaction::create([
                'code'           => $transactionCode,
                'name'           => $request->name,
                'phone'          => $request->phone ?? '-',
                'external_id'    => $transactionCode,
                'checkout_link'  => $snapToken,
                'barcodes_id'    => 1, // sementara hardcode, nanti bisa diisi sesuai data
                'payment_method' => 'MIDTRANS',
                'payment_status' => 'PENDING',
                'subtotal'       => $grossAmount,
                'total'          => $grossAmount,
            ]);

            return response()->json([
                'snapToken'       => $snapToken,
                'transactionCode' => $transactionCode,
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Payment Error', [
                'message'      => $e->getMessage(),
                'isProduction' => Config::$isProduction,
                'serverKeySet' => (bool) config('midtrans.serverKey'),
            ]);

            return response()->json([
                'error'   => true,
                'message' => 'Gagal membuat pembayaran: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function testPayment()
{
    $params = [
        'transaction_details' => [
            'order_id' => uniqid(),
            'gross_amount' => 10000, // harus integer
        ],
        'item_details' => [
            [
                'id' => 'item-1',
                'price' => 10000,
                'quantity' => 1,
                'name' => 'Testing Item',
            ]
        ],
        'customer_details' => [
            'first_name' => 'Test',
            'email' => 'test@example.com',
        ],
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return response()->json(['snapToken' => $snapToken]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    public function midtransCallback(Request $request)
    {
        try {
            $notification = new Notification();
        } catch (\Throwable $e) {
            Log::error('Midtrans Notification error', ['message' => $e->getMessage()]);
            return response()->json(['message' => 'Notification error'], 400);
        }

        $orderId = $notification->order_id;
        $status_code = $notification->status_code;
        $gross = $notification->gross_amount;

        $trx = Transaction::where('code', $orderId)->first();
        if (!$trx) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $expectedSignature = hash('sha512', $orderId . $status_code . $gross . config('midtrans.serverKey'));
        if ($notification->signature_key !== $expectedSignature) {
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        $transaction_status = $notification->transaction_status;
        $fraud_status = $notification->fraud_status ?? null;

        if ($transaction_status === 'capture') {
            $trx->update(['payment_status' => $fraud_status === 'challenge' ? 'PENDING' : 'SETTLED']);
        } elseif ($transaction_status === 'settlement') {
            $trx->update(['payment_status' => 'SETTLED']);
        } elseif ($transaction_status === 'pending') {
            $trx->update(['payment_status' => 'PENDING']);
        } elseif ($transaction_status === 'deny') {
            $trx->update(['payment_status' => 'FAILED']);
        } elseif ($transaction_status === 'expire') {
            $trx->update(['payment_status' => 'EXPIRED']);
        } elseif ($transaction_status === 'cancel') {
            $trx->update(['payment_status' => 'CANCELED']);
        }

        return response()->json(['message' => 'Callback handled']);
    }

    public function success($transactionCode)
    {
        $transaction = Transaction::where('code', $transactionCode)->first();
        return view('payment.success', compact('transaction'));
    }

    public function failure()
    {
        return view('payment.failure');
    }
}
