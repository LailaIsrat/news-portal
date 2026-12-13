<?php

namespace App\Observers;

use App\Models\SocialMedia;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SocialMediaObserver
{
    public function created(SocialMedia $socialMedia)
    {
        Cache::flush();
    }
    /**
     * Handle the SocialMedia "updated" event.
     *
     * @param  \App\Models\SocialMedia $socialMedia
     * @return void
     */
    public function updated(SocialMedia $socialMedia)
    {
        // SettingSocialMedia::query()->where('social_media_id', $socialMedia->id)
        //     ->update(['status' => $socialMedia->status]);
        Cache::flush();
    }

    /**
     * Handle the SocialMedia "deleted" event.
     *
     * @param  \App\Models\SocialMedia $socialMedia
     * @return void
     */
    public function deleted(SocialMedia $socialMedia)
    {
        // SettingSocialMedia::query()->where('social_media_id', $socialMedia->id)->delete();
        Cache::flush();
    }
}
