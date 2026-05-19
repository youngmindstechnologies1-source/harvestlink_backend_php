<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController
{
    /**
     * GET /api/products/search
     * Search products
     */
    public function search()
    {
        $query = $_GET['q'] ?? '';
        $category = $_GET['category'] ?? null;
        
        if (strlen($query) < 2) {
            return $this->jsonResponse([
                'error' => 'Search query must be at least 2 characters'
            ], 400);
        }

        $products = Product::where('is_available', true)
            ->where('name', 'LIKE', "%$query%");

        if ($category) {
            $products = $products->where('category', $category);
        }

        $results = $products->get();

        return $this->jsonResponse(['products' => $results], 200);
    }

    /**
     * GET /api/products/category/{category}
     * Get products by category
     */
    public function getByCategory($category)
    {
        $limit = $_GET['limit'] ?? 20;
        $page = $_GET['page'] ?? 1;
        $offset = ($page - 1) * $limit;

        $products = Product::where('category', $category)
            ->where('is_available', true)
            ->limit($limit)
            ->offset($offset)
            ->get();

        $total = Product::where('category', $category)
            ->where('is_available', true)
            ->count();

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

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
