<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;

class CustomerController
{
    /**
     * GET /api/customer/profile
     * Get customer profile
     */
    public function getProfile()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $customer = Customer::with('user')->where('user_id', $userId)->first();

        if (!$customer) {
            return $this->jsonResponse(['error' => 'Customer profile not found'], 404);
        }

        return $this->jsonResponse(['customer' => $customer], 200);
    }

    /**
     * PUT /api/customer/profile
     * Update customer profile
     */
    public function updateProfile()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $customer = Customer::where('user_id', $userId)->first();

        if (!$customer) {
            return $this->jsonResponse(['error' => 'Customer profile not found'], 404);
        }

        $customer->update($data);

        return $this->jsonResponse([
            'message' => 'Profile updated successfully',
            'customer' => $customer
        ], 200);
    }

    /**
     * GET /api/customer/products
     * Get available products
     */
    public function getProducts()
    {
        $limit = $_GET['limit'] ?? 20;
        $page = $_GET['page'] ?? 1;
        $offset = ($page - 1) * $limit;

        $products = Product::where('is_available', true)
            ->limit($limit)
            ->offset($offset)
            ->get();

        $total = Product::where('is_available', true)->count();

        return $this->jsonResponse([
            'products' => $products,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]
        ], 200);
    }

    /**
     * GET /api/customer/products/{productId}
     * Get product details
     */
    public function getProductDetail($productId)
    {
        $product = Product::with('farmer')->find($productId);

        if (!$product) {
            return $this->jsonResponse(['error' => 'Product not found'], 404);
        }

        return $this->jsonResponse(['product' => $product], 200);
    }

    /**
     * GET /api/customer/orders
     * Get customer's orders
     */
    public function getOrders()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $customer = Customer::where('user_id', $userId)->first();

        if (!$customer) {
            return $this->jsonResponse(['error' => 'Customer not found'], 404);
        }

        $orders = Order::where('customer_id', $customer->id)
            ->with('farmer', 'product')
            ->orderBy('created_at', 'DESC')
            ->get();

        return $this->jsonResponse(['orders' => $orders], 200);
    }

    /**
     * POST /api/customer/orders
     * Create new order
     */
    public function createOrder()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        // Validate required fields
        if (!isset($data['product_id'], $data['quantity'], $data['delivery_address'])) {
            return $this->jsonResponse([
                'error' => 'product_id, quantity, and delivery_address are required'
            ], 400);
        }

        $customer = Customer::where('user_id', $userId)->first();

        if (!$customer) {
            return $this->jsonResponse(['error' => 'Customer not found'], 404);
        }

        $product = Product::find($data['product_id']);

        if (!$product) {
            return $this->jsonResponse(['error' => 'Product not found'], 404);
        }

        // Create order
        $order = new Order();
        $order->customer_id = $customer->id;
        $order->farmer_id = $product->farmer_id;
        $order->product_id = $product->id;
        $order->quantity = $data['quantity'];
        $order->unit_price = $product->price_per_unit;
        $order->total_amount = $data['quantity'] * $product->price_per_unit;
        $order->delivery_address = $data['delivery_address'];
        $order->delivery_location_latitude = $data['latitude'] ?? null;
        $order->delivery_location_longitude = $data['longitude'] ?? null;
        $order->expected_delivery_date = $data['expected_delivery_date'] ?? null;
        $order->status = 'pending';
        $order->payment_status = 'pending';
        $order->save();

        return $this->jsonResponse([
            'message' => 'Order created successfully',
            'order' => $order
        ], 201);
    }

    /**
     * GET /api/customer/orders/{orderId}
     * Get order details
     */
    public function getOrderDetail($orderId)
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $order = Order::find($orderId);

        if (!$order) {
            return $this->jsonResponse(['error' => 'Order not found'], 404);
        }

        // Verify customer owns this order
        $customer = Customer::where('user_id', $userId)->first();
        if ($order->customer_id !== $customer->id) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 403);
        }

        return $this->jsonResponse(['order' => $order], 200);
    }

    /**
     * PUT /api/customer/orders/{orderId}
     * Update order
     */
    public function updateOrder($orderId)
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $order = Order::find($orderId);

        if (!$order) {
            return $this->jsonResponse(['error' => 'Order not found'], 404);
        }

        // Verify customer owns this order
        $customer = Customer::where('user_id', $userId)->first();
        if ($order->customer_id !== $customer->id) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 403);
        }

        $data = json_decode(file_get_contents('php://input'), true);
        
        // Only allow updating certain fields
        $allowedFields = ['status', 'delivery_address'];
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $order->$key = $value;
            }
        }

        $order->save();

        return $this->jsonResponse([
            'message' => 'Order updated successfully',
            'order' => $order
        ], 200);
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
