@php
    use App\Models\Brand;
@endphp

<div class="mt-4 row">
    <div class="col-md-6">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Name', 'name')->class('form-label') }}
            <x-required />
            {{ html()->text('name')->class('form-control ' . ($errors->has('name') ? ' is-invalid' : null))->placeholder('Name') }}
            @error('name')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Slug', 'slug')->class('form-label') }}
            {{ html()->text('slug')->class('form-control slug-input ' . ($errors->has('slug') ? ' is-invalid' : null))->placeholder('Slug')->attribute('data-slug-target', 'true') }}
            @error('slug')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Status', 'status')->class('form-label') }}
            <x-required />
            {{ html()->select('status', Brand::STATUS_LIST, old('status', isset($brand) ? $brand->status : Brand::STATUS_ACTIVE))->id('status')->class('form-select ' . ($errors->has('status') ? 'is-invalid' : ''))->placeholder('Select status') }}
            @error('status')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="mt-3 row justify-content-center align-items-center">

        <div class="col-md-6">
            <div class="mb-3">
                {{ html()->label('Logo', 'image')->class('form-label') }}
                <x-required />
                {{ html()->file('image')->class('form-control image-upload-input ' . ($errors->has('image') ? ' is-invalid' : null))->attribute('data-preview-target', 'preview_image') }}
                @error('image')
                    <x-validation-error :message="$message" />
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <x-image-preview :model="$brand ?? null" :imagePath="App\Models\Brand::IMAGE_PATH" altFallback="brand_logo" previewId="preview_image"
                fieldName="image" />
        </div>
    </div>

</div>
