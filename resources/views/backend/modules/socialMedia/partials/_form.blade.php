@php
    use App\Enum\CommonStatus;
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
            {{ html()->label('Icon', 'icon')->class('form-label') }}
            <x-required />
            <p class="mb-1"><span class="theme-color">This should be a <strong>Remix icon</strong> class like
                    placeholder.</span></p>

            {{ html()->text('icon')->class('form-control ' . ($errors->has('icon') ? ' is-invalid' : null))->placeholder('<i class="fas fa-corner-up-left"></i>') }}
            @error('icon')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Status', 'status')->class('form-label') }}
            <x-required />
            {{ html()->select('status', CommonStatus::options(), old('status', isset($socialMedia) ? $socialMedia->status->value : CommonStatus::ACTIVE->value))->id('status')->class('form-select ' . ($errors->has('status') ? 'is-invalid' : ''))->placeholder('Select status') }}
            @error('status')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>



</div>
