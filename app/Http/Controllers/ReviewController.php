<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;

class ReviewController
{
    /**
     * POST /api/reviews
     * Create review
     */
    public function createReview()
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['farmer_id'], $data['rating'])) {
            return $this->jsonResponse([
                'error' => 'farmer_id and rating are required'
            ], 400);
        }

        if ($data['rating'] < 1 || $data['rating'] > 5) {
            return $this->jsonResponse([
                'error' => 'Rating must be between 1 and 5'
            ], 400);
        }

        $review = new Review();
        $review->customer_id = $userId;
        $review->farmer_id = $data['farmer_id'];
        $review->order_id = $data['order_id'] ?? null;
        $review->rating = $data['rating'];
        $review->review_text = $data['review_text'] ?? null;
        $review->save();

        return $this->jsonResponse([
            'message' => 'Review created successfully',
            'review' => $review
        ], 201);
    }

    /**
     * GET /api/reviews/farmer/{farmerId}
     * Get farmer's reviews
     */
    public function getFarmerReviews($farmerId)
    {
        $reviews = Review::where('farmer_id', $farmerId)
            ->with('customer')
            ->get();

        return $this->jsonResponse(['reviews' => $reviews], 200);
    }

    /**
     * PUT /api/reviews/{reviewId}
     * Update review
     */
    public function updateReview($reviewId)
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $review = Review::find($reviewId);

        if (!$review) {
            return $this->jsonResponse(['error' => 'Review not found'], 404);
        }

        if ($review->customer_id !== $userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 403);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (isset($data['rating'])) {
            if ($data['rating'] < 1 || $data['rating'] > 5) {
                return $this->jsonResponse([
                    'error' => 'Rating must be between 1 and 5'
                ], 400);
            }
            $review->rating = $data['rating'];
        }

        if (isset($data['review_text'])) {
            $review->review_text = $data['review_text'];
        }

        $review->save();

        return $this->jsonResponse([
            'message' => 'Review updated successfully',
            'review' => $review
        ], 200);
    }

    /**
     * DELETE /api/reviews/{reviewId}
     * Delete review
     */
    public function deleteReview($reviewId)
    {
        $userId = $_SERVER['HTTP_USER_ID'] ?? null;
        
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $review = Review::find($reviewId);

        if (!$review) {
            return $this->jsonResponse(['error' => 'Review not found'], 404);
        }

        if ($review->customer_id !== $userId) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 403);
        }

        $review->delete();

        return $this->jsonResponse(['message' => 'Review deleted successfully'], 200);
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
