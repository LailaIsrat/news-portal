<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class Seo extends Model
{
    use HasFactory, HasRoles, LogsActivity;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        // Log SEO activities on the parent model (seoable)
        static::created(function ($seo) {
            if ($seo->seoable) {
                $userId = Auth::id() ?? 1; // Default to user ID 1 (Super Admin) in seeders

                activity()
                    ->performedOn($seo->seoable)
                    ->causedBy($userId)
                    ->event('created')
                    ->withProperties([
                        'attributes' => $seo->only(['seo_title', 'seo_description', 'seo_keywords', 'meta_title', 'meta_description', 'meta_keywords']),
                    ])
                    ->log('SEO details created');
            }
        });

        // Use updating (before save) to capture old values
        static::updating(function ($seo) {
            // Check if seoable relationship exists (check foreign keys instead of loading relation)
            if ($seo->seoable_type && $seo->seoable_id && $seo->isDirty()) {
                $oldValues = [];
                $newValues = [];

                foreach (['seo_title', 'seo_description', 'seo_keywords', 'meta_title', 'meta_description', 'meta_keywords'] as $field) {
                    if ($seo->isDirty($field)) {
                        $oldValues[$field] = $seo->getOriginal($field);
                        $newValues[$field] = $seo->$field;
                    }
                }

                if (!empty($oldValues)) {
                    $userId = Auth::id() ?? 1; // Default to user ID 1 (Super Admin) in seeders

                    // Load the seoable model for logging
                    $seoableModel = $seo->seoable;

                    activity()
                        ->performedOn($seoableModel)
                        ->causedBy($userId)
                        ->event('updated')
                        ->withProperties([
                            'attributes' => $newValues,
                            'old' => $oldValues,
                        ])
                        ->log('SEO details updated');
                }
            }
        });

        static::deleted(function ($seo) {
            if ($seo->seoable) {
                $userId = Auth::id() ?? 1; // Default to user ID 1 (Super Admin) in seeders

                activity()
                    ->performedOn($seo->seoable)
                    ->causedBy($userId)
                    ->event('deleted')
                    ->withProperties([
                        'old' => $seo->only(['seo_title', 'seo_description', 'seo_keywords', 'meta_title', 'meta_description', 'meta_keywords']),
                    ])
                    ->log('SEO details deleted');
            }
        });
    }

    final public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
        // ->dontLogIfAttributesChangedOnly(['updated_at']);
    }

    final public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    final public function storeOrUpdateSeo(Request $request, Model $seoable): void
    {
        $title           = $request->input('seo_title');
        $keywords        = $request->input('seo_keywords');
        $description     = $request->input('seo_description');
        $metaTitle       = $request->input('meta_title');
        $metaKeywords    = $request->input('meta_keywords');
        $metaDescription = $request->input('meta_description');

        if (empty($title) && empty($keywords) && empty($description) && empty($metaTitle) && empty($metaKeywords) && empty($metaDescription)) {
            return;
        }

        $seoData = [
            'seo_title'    => $title,
            'seo_description' => $description,
            'seo_keywords'    => $keywords,
            'meta_title'       => $metaTitle,
            'meta_keywords'    => $metaKeywords,
            'meta_description' => $metaDescription,
        ];

        if ($seoable->seo) {
            // Get the SEO model instance
            $seoModel = $seoable->seo;
            // Manually set the seoable relationship to ensure it's available in the updating event
            $seoModel->setRelation('seoable', $seoable);
            // Update through model instance to trigger events
            $seoModel->update($seoData);
        } else {
            $seoable->seo()->create($seoData);
        }
    }
}