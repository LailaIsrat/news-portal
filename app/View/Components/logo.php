<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use App\Models\Setting;
use Illuminate\View\Component;

class logo extends Component
{
    public string $logoPath;
    public bool $isDefaultLogoImage;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $setting_data = Setting::select('website_logo')->first();

        // Build the logo path
        if ($setting_data && $setting_data->website_logo) {
            $this->logoPath = get_image(Setting::IMAGE_PATH . $setting_data->website_logo);
        } else {
            $this->logoPath = asset('images/default.webp');
        }

        $this->isDefaultLogoImage = str_contains($this->logoPath, 'default.webp');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.logo', [
            'logoPath'           => $this->logoPath,
            'isDefaultLogoImage' => $this->isDefaultLogoImage,
        ]);
    }
}