<?php

namespace App\Utils;

use Cloudinary\Cloudinary;
use Cloudinary\Transformation\Resize;

class CloudinaryUtil
{
    private $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key' => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ]
        ]);
    }

    /**
     * Upload file to Cloudinary
     */
    public function upload($filePath, $folder = 'harvestlink'): ?array
    {
        try {
            $response = $this->cloudinary->uploadApi()->upload(
                $filePath,
                [
                    'folder' => $folder,
                    'resource_type' => 'auto',
                    'quality' => 'auto',
                ]
            );

            return [
                'url' => $response['secure_url'],
                'public_id' => $response['public_id'],
                'format' => $response['format'],
            ];
        } catch (\Exception $e) {
            \Log::error('Cloudinary Upload Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete file from Cloudinary
     */
    public function delete($publicId): bool
    {
        try {
            $this->cloudinary->uploadApi()->destroy($publicId);
            return true;
        } catch (\Exception $e) {
            \Log::error('Cloudinary Delete Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get secure URL with transformations
     */
    public function getTransformedUrl($publicId, $width = null, $height = null): string
    {
        $url = "https://res.cloudinary.com/" . env('CLOUDINARY_CLOUD_NAME') . "/image/upload/";
        
        if ($width || $height) {
            $url .= "c_fill,w_" . ($width ?? 'auto') . ",h_" . ($height ?? 'auto') . "/";
        }

        return $url . $publicId;
    }
}
