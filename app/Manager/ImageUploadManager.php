<?php

namespace App\Manager;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver;


class ImageUploadManager
{
    public const DEFAULT_IMAGE = 'images/default.webp';
    public const WATERMARK_IMAGE = 'images/assets/watermark.png';
    public UploadedFile|string $file = '';
    public string $name = '';
    public string $path = '';
    public int $width = 0;
    public int $height = 0;
    public string $extension = 'webp';
    public int $quality = 80;
    public bool $watermark = false;


    /**
     * @return string
     */
    final public function upload(): string
    {
        $image_file_name = $this->name . '.' . $this->extension;
        $this->createDirectory();

        $manager = new ImageManager(new Driver());
        $image   = $manager->read($this->file)->cover($this->width, $this->height);

        if ($this->watermark) {
            $image->place(public_path(self::WATERMARK_IMAGE), 'bottom-right', 20, 10);
        }
        $image->save(Storage::disk('public')->path($this->path) . $image_file_name, $this->quality, $this->extension);
        return $image_file_name;
    }


    /**
     * @param string $full_path
     * @return void
     */
    final public static function deletePhoto(string $full_path): void
    {
        if (Storage::disk('public')->exists($full_path)) {
            Storage::disk('public')->delete($full_path);
        }
    }

    /**
     * Archive a photo to activity log folder before deletion
     * @param string $full_path
     * @return string|null Archived path or null if file doesn't exist
     */
    final public static function archivePhotoForActivityLog(string $full_path): ?string
    {
        if (Storage::disk('public')->exists($full_path)) {
            // Create archive directory
            $archivePath = 'activity-logs/' . date('Y/m/');
            $archiveFullPath = Storage::disk('public')->path($archivePath);

            if (!File::exists($archiveFullPath)) {
                File::makeDirectory($archiveFullPath, 0777, true, true);
            }

            // Generate unique filename
            $originalFilename = basename($full_path);
            $archivedFilename = time() . '_' . uniqid() . '_' . $originalFilename;
            $archivedPath = $archivePath . $archivedFilename;

            // Copy file to archive
            Storage::disk('public')->copy($full_path, $archivedPath);

            return $archivedPath;
        }

        return null;
    }

    /**
     * @param UploadedFile|string $file
     * @return $this
     */
    final public function file(UploadedFile|string $file): self
    {
        $this->file = $file;
        return $this;
    }

    /**
     * @param string $name
     * @return $this
     */

    final public function name(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @param string $path
     * @return $this
     */
    final public function path(string $path): self
    {
        $this->path = $path;
        return $this;
    }

    /**
     * @param int $width
     * @return $this
     */
    final public function width(int $width): self
    {
        $this->width = $width;
        return $this;
    }

    /**
     * @param int $height
     * @return $this
     */
    final public function height(int $height): self
    {
        $this->height = $height;
        return $this;
    }

    /**
     * @param int $quality
     * @return $this
     */
    final public function quality(int $quality): self
    {
        $this->quality = $quality;
        return $this;
    }

    /**
     * @param string $extension
     * @return $this
     */
    final public function extension(string $extension): self
    {
        $this->extension = $extension;
        return $this;
    }

    /**
     * @return $this
     */
    final public function auto_size(): self
    {
        $manager      = new ImageManager(new Driver());
        $this->height = $manager->read($this->file)->height();
        $this->width  = $manager->read($this->file)->width();
        return $this;
    }

    /**
     * @return $this
     */
    final public function original_extension(): self
    {
        $this->extension = $this->file->getClientOriginalExtension();
        return $this;
    }

    /**
     * @return void
     */
    final public function createDirectory(): void
    {
        $path = Storage::disk('public')->path(trim($this->path));
        if (!Storage::disk('public')->exists($this->path)) {
            File::makeDirectory($path, 0777, true, true);
        }
    }


    /**
     * @param string $path
     * @param string|null $image
     * @return string
     */
    final public static function prepareImageUrl(string $path, string|null $image): string
    {
        $url = url('storage/' . $path . $image);
        if (empty($image) || !File::exists(Storage::disk('public')->path($path . $image))) {
            $url = url(self::DEFAULT_IMAGE);
        }
        return $url;
    }

    /**
     * @param bool $watermark
     * @return $this
     */
    final public function watermark(bool $watermark): self
    {
        $this->watermark = $watermark;
        return $this;
    }

    /**
     * @param string|null $path
     * @return string
     */
    final public static function get_image(string|null $path): string
    {
        if (!empty($path) && File::isFile(Storage::disk('public')->path($path))) {
            return url(Storage::url($path));
        }
        return url(self::DEFAULT_IMAGE);
    }
}