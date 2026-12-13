@php
    use App\Enum\CommonStatus;
@endphp
<div class="mt-4 row">
    <div class="col-md-12">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Role Name', 'name')->class('form-label') }}
            <x-required />
            {{ html()->text('name')->class('form-control ' . ($errors->has('name') ? ' is-invalid' : null))->placeholder('Role Name') }}
            @error('name')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Status', 'status')->class('form-label') }}
            <x-required />
            {{ html()->select('status', CommonStatus::options(), old('status', isset($role) ? $role->status->value : CommonStatus::ACTIVE->value))->id('status')->class('form-select ' . ($errors->has('status') ? 'is-invalid' : ''))->placeholder('Select status') }}
            @error('status')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>
</div>
