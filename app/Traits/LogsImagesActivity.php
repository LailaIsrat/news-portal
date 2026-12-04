<?php

namespace App\Traits;

use App\Manager\ImageUploadManager;

trait LogsImagesActivity
{
    /**
     * Static storage for archived image paths
     */
    protected static $archivedImagePaths = [];

    /**
     * Boot the trait and set up event listeners for image archiving
     */
    protected static function bootLogsImagesActivity()
    {
        // After model is updated, update the activity log with archived image path
        static::updated(function ($model) {
            $imageField = $model->getImageFieldName();
            $modelKey = get_class($model) . '_' . $model->id;

            // Check if image was changed and archived path was set
            if (isset(self::$archivedImagePaths[$modelKey]) && $model->wasChanged($imageField)) {
                // Update the last activity log to use the archived path
                $lastActivity = $model->activities()->latest()->first();

                if ($lastActivity && isset($lastActivity->properties['old'][$imageField])) {
                    // Convert collection to array for modification
                    $properties = $lastActivity->properties->toArray();
                    // Store the archived path instead of the original filename
                    $properties['old'][$imageField] = self::$archivedImagePaths[$modelKey];
                    $lastActivity->update(['properties' => $properties]);
                }

                // Clean up
                unset(self::$archivedImagePaths[$modelKey]);
            }
        });
    }

    /**
     * Set the archived image path for this model instance
     */
    protected function setArchivedImagePath(string $path): void
    {
        $modelKey = get_class($this) . '_' . $this->id;
        self::$archivedImagePaths[$modelKey] = $path;
    }

    /**
     * Get the image field name for this model
     * Override this method in your model if using a different field name
     */
    protected function getImageFieldName(): string
    {
        return 'image';
    }
}