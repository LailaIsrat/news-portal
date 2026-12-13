<?php

namespace App\Models;

use App\Manager\ImageUploadManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class Setting extends Model
{
    use HasFactory, HasRoles, SoftDeletes, LogsActivity;

    protected $guarded = [];

    public const IMAGE_PATH = 'uploads/Setting/';

    final public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => "This model has been {$eventName}")
            ->dontSubmitEmptyLogs();
    }

    public function updateSetting(Request $request): Setting
    {
        $data = [
            'website_name'                  => $request->input('website_name'),
            'website_slug'                  => $request->input('website_slug'),
            'website_phone'                 => $request->input('website_phone'),
            'website_email'                 => $request->input('website_email'),
            'website_short_description'     => $request->input('website_short_description'),
            'website_address'               => $request->input('website_address'),
        ];

        $setting = self::first();
        if ($setting) {
            $data['updated_by'] = Auth::id();
        } else {
            $data['created_by'] = Auth::id();
        }

        if ($request->hasFile('website_logo')) {
            if ($setting && $setting->website_logo) {
                ImageUploadManager::deletePhoto(self::IMAGE_PATH . $setting->website_logo);
            }
            $data['website_logo'] = (new ImageUploadManager())
                ->file($request->file('website_logo'))
                ->name($request->input('website_slug'))
                ->path(self::IMAGE_PATH)
                ->auto_size()
                ->upload();
        }
        if ($request->hasFile('website_favicon')) {
            if ($setting && $setting->website_favicon) {
                ImageUploadManager::deletePhoto(self::IMAGE_PATH . $setting->website_favicon);
            }
            $data['website_favicon'] = (new ImageUploadManager())
                ->file($request->file('website_favicon'))
                ->name($request->input('website_slug') . '-favicon')
                ->path(self::IMAGE_PATH)
                ->auto_size()
                ->upload();
        }

        // social media
        // if ($request->has('social_medias')) {
        //     $socialMedias = $request->input('social_medias');
        //     foreach ($socialMedias as $socialMediaData) {
        //         (new SettingSocialMedia)->createOrUpdate(
        //             $setting->id,
        //             $socialMediaData['social_media_id'],
        //             $socialMediaData['social_media_link'],
        //             1
        //         );
        //     }
        //     $setting->settingSocialMedia()->whereNotIn('social_media_id', collect($socialMedias)->pluck('social_media_id'))->delete();
        // }
        $updatedSetting = self::updateOrCreate(
            ['id' => $setting->id ?? null],
            $data
        );

        (new Seo())->storeOrUpdateSeo($request, $updatedSetting);

        return $updatedSetting;
    }


    public function deleteSetting(Setting $setting): void
    {
        $setting->settingSocialMedia()->delete();
        $setting->seo()->delete();

        if ($setting && $setting->website_logo) {
            ImageUploadManager::deletePhoto(self::IMAGE_PATH . $setting->website_logo);
        }
        if ($setting && $setting->website_favicon) {
            ImageUploadManager::deletePhoto(self::IMAGE_PATH . $setting->website_favicon);
        }
        $setting->update(['deleted_by' => Auth::id()]);

        $setting->delete();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(Seo::class, 'seoable');
    }
    // public function settingSocialMedia(): HasMany
    // {
    //     return $this->hasMany(SettingSocialMedia::class);
    // }
}
