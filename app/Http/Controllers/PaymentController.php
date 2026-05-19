<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use App\Models\Order;

class PaymentController
{
    private $razorpayKeyId;
    private $razorpayKeySecret;

    public function __construct()
    {
        $this->razorpayKeyId = env('RAZORPAY_KEY_ID');
        $this->razorpayKeySecret = env('RAZORPAY_KEY_SECRET');
    }

    /**
     * POST /api/payments/create-order
     * Create Razorpay order
     */
    public function createOrder()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['amount'], $data['order_id'])) {
            return $this->jsonResponse([
                'error' => 'amount and order_id are required'
            ], 400);
        }

        try {
            $api = new Api($this->razorpayKeyId, $this->razorpayKeySecret);

            $razorpayOrder = $api->order->create([
                'amount' => (int)($data['amount'] * 100), // Convert to paise
                'currency' => 'INR',
                'receipt' => 'order_' . $data['order_id'],
                'notes' => [
                    'order_id' => $data['order_id'],
                ],
            ]);

            // Update order with Razorpay ID
            $order = Order::find($data['order_id']);
            if ($order) {
                $order->payment_id = $razorpayOrder->id;
                $order->save();
            }

            return $this->jsonResponse([
                'razorpay_order_id' => $razorpayOrder->id,
                'amount' => $data['amount'],
                'currency' => 'INR',
            ], 200);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'error' => 'Failed to create payment order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/payments/verify
     * Verify Razorpay payment
     */
    public function verifyPayment()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'])) {
            return $this->jsonResponse([
                'error' => 'Missing payment verification details'
            ], 400);
        }

        try {
            // Verify signature
            $attributes = [
                'razorpay_order_id' => $data['razorpay_order_id'],
                'razorpay_payment_id' => $data['razorpay_payment_id'],
            ];

            $api = new Api($this->razorpayKeyId, $this->razorpayKeySecret);
            $api->utility->verifyPaymentSignature($attributes + [
                'razorpay_signature' => $data['razorpay_signature'],
            ]);

            // Update order payment status
            $order = Order::where('payment_id', $data['razorpay_order_id'])->first();
            if ($order) {
                $order->payment_status = 'paid';
                $order->status = 'confirmed';
                $order->save();
            }

            return $this->jsonResponse([
                'message' => 'Payment verified successfully',
                'order' => $order,
            ], 200);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'error' => 'Payment verification failed: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * GET /api/payments/status/{paymentId}
     * Get payment status
     */
    public function getPaymentStatus($paymentId)
    {
        try {
            $api = new Api($this->razorpayKeyId, $this->razorpayKeySecret);
            $payment = $api->payment->fetch($paymentId);

            return $this->jsonResponse([
                'payment_id' => $payment->id,
                'status' => $payment->status,
                'amount' => $payment->amount / 100,
                'currency' => $payment->currency,
            ], 200);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'error' => 'Failed to fetch payment status: ' . $e->getMessage()
            ], 500);
        }
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
