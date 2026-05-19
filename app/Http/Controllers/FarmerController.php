<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;

class FarmerController
{
    /**
     * GET /api/farmer/profile/{farmerId}
     * Get farmer profile
     */
    public function getProfile($farmerId)
    {
        $farmer = Farmer::with('user', 'products', 'reviews')
            ->find($farmerId);

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer not found'], 404);
        }

        return $this->jsonResponse(['farmer' => $farmer], 200);
    }

    /**
     * PUT /api/farmer/profile
     * Update farmer profile
     */
    public function updateProfile()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $farmer = Farmer::where('user_id', $userId)->first();

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer profile not found'], 404);
        }

        $farmer->update($data);

        return $this->jsonResponse([
            'message' => 'Profile updated successfully',
            'farmer' => $farmer
        ], 200);
    }

    /**
     * GET /api/farmer/products
     * Get farmer's products
     */
    public function getProducts()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $farmer = Farmer::where('user_id', $userId)->first();

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer not found'], 404);
        }

        $products = Product::where('farmer_id', $farmer->id)->get();

        return $this->jsonResponse(['products' => $products], 200);
    }

    /**
     * POST /api/farmer/products
     * Create new product
     */
    public function createProduct()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $farmer = Farmer::where('user_id', $userId)->first();

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer not found'], 404);
        }

        $data['farmer_id'] = $farmer->id;
        $product = Product::create($data);

        return $this->jsonResponse([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    /**
     * PUT /api/farmer/products/{productId}
     * Update product
     */
    public function updateProduct($productId)
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $product = Product::find($productId);

        if (!$product) {
            return $this->jsonResponse(['error' => 'Product not found'], 404);
        }

        // Verify ownership
        $farmer = Farmer::where('user_id', $userId)->first();
        if ($product->farmer_id !== $farmer->id) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 403);
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $product->update($data);

        return $this->jsonResponse([
            'message' => 'Product updated successfully',
            'product' => $product
        ], 200);
    }

    /**
     * DELETE /api/farmer/products/{productId}
     * Delete product
     */
    public function deleteProduct($productId)
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $product = Product::find($productId);

        if (!$product) {
            return $this->jsonResponse(['error' => 'Product not found'], 404);
        }

        // Verify ownership
        $farmer = Farmer::where('user_id', $userId)->first();
        if ($product->farmer_id !== $farmer->id) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 403);
        }

        $product->delete();

        return $this->jsonResponse(['message' => 'Product deleted successfully'], 200);
    }

    /**
     * GET /api/farmer/orders
     * Get farmer's orders
     */
    public function getOrders()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $farmer = Farmer::where('user_id', $userId)->first();

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer not found'], 404);
        }

        $orders = Order::where('farmer_id', $farmer->id)
            ->with('customer', 'product')
            ->get();

        return $this->jsonResponse(['orders' => $orders], 200);
    }

    /**
     * GET /api/farmer/reviews
     * Get farmer's reviews
     */
    public function getReviews()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $farmer = Farmer::where('user_id', $userId)->first();

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer not found'], 404);
        }

        $reviews = Review::where('farmer_id', $farmer->id)
            ->with('customer')
            ->get();

        return $this->jsonResponse(['reviews' => $reviews], 200);
    }

    /**
     * GET /api/farmer/analytics
     * Get farmer's analytics
     */
    public function getAnalytics()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $farmer = Farmer::where('user_id', $userId)->first();

        if (!$farmer) {
            return $this->jsonResponse(['error' => 'Farmer not found'], 404);
        }

        $analytics = [
            'total_products' => Product::where('farmer_id', $farmer->id)->count(),
            'total_orders' => Order::where('farmer_id', $farmer->id)->count(),
            'total_revenue' => Order::where('farmer_id', $farmer->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
            'average_rating' => Review::where('farmer_id', $farmer->id)
                ->avg('rating'),
            'total_reviews' => Review::where('farmer_id', $farmer->id)->count(),
        ];

        return $this->jsonResponse(['analytics' => $analytics], 200);
    }

    /**
     * GET /api/farmers/search
     * Search farmers
     */
    public function search()
    {
        $query = $_GET['q'] ?? '';
        
        if (strlen($query) < 2) {
            return $this->jsonResponse(['error' => 'Query must be at least 2 characters'], 400);
        }

        $farmers = Farmer::with('user')
            ->whereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%$query%");
            })
            ->orWhere('farm_name', 'LIKE', "%$query%")
            ->get();

        return $this->jsonResponse(['farmers' => $farmers], 200);
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
