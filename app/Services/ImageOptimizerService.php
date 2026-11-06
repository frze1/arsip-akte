<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageOptimizerService
{
    protected ImageManager $manager;
    protected int $maxBytes = 2097152; // 2MB in bytes

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Optimize and store an uploaded image file or base64 data string.
     * Enforces maximum size <= 2MB.
     *
     * @param UploadedFile|string $input
     * @param string $folder
     * @return string Relative storage path
     */
    public function optimizeAndStore($input, string $folder = 'pengambilan/wajah'): string
    {
        // Handle PDF if uploaded for berkas
        if ($input instanceof UploadedFile && strtolower($input->getClientOriginalExtension()) === 'pdf') {
            $filename = Str::uuid() . '.pdf';
            return $input->storeAs($folder, $filename, 'public');
        }

        // Handle base64 from webcam
        if (is_string($input)) {
            if (str_starts_with($input, 'data:image')) {
                $parts = explode(',', $input, 2);
                $binaryData = base64_decode($parts[1] ?? '');
            } else {
                $binaryData = base64_decode($input);
            }
            $image = $this->manager->read($binaryData);
        } else {
            $image = $this->manager->read($input->getRealPath());
        }

        // Scale down if dimensions are excessively large while preserving aspect ratio
        $image->scaleDown(width: 1600, height: 1600);

        // Progressively compress until size <= 2MB
        $qualities = [85, 75, 65, 55, 45];
        $encoded = null;

        foreach ($qualities as $quality) {
            $encoded = $image->toJpeg($quality);
            if (strlen((string) $encoded) <= $this->maxBytes) {
                break;
            }
            // If still too large, downscale further
            $image->scaleDown(width: 1200, height: 1200);
        }

        if (!$encoded) {
            $encoded = $image->toJpeg(70);
        }

        $filename = Str::uuid() . '.jpg';
        $path = trim($folder, '/') . '/' . $filename;

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }
}

