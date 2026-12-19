@php
    use App\Enum\CommonStatus;

    $formPrefix = isset($tag) ? 'edit-tag-' . $tag->id : 'create-tag';
@endphp

<div class="row g-3">
    <div class="col-md-6">
        {{ html()->label('Name', $formPrefix . '-name')->class('form-label') }}
        <x-required />
        {{ html()->text('name', old('name', $tag->name ?? null))->id($formPrefix . '-name')->class('form-control ' . ($errors->has('name') ? 'is-invalid' : ''))->placeholder('Tag name') }}
        @error('name') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-md-6">
        {{ html()->label('Slug', $formPrefix . '-slug')->class('form-label') }}
        {{ html()->text('slug', old('slug', $tag->slug ?? null))->id($formPrefix . '-slug')->class('form-control slug-input ' . ($errors->has('slug') ? 'is-invalid' : ''))->placeholder('tag-slug')->attribute('data-slug-target', 'true') }}
        @error('slug') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-md-6">
        {{ html()->label('Icon class', $formPrefix . '-icon')->class('form-label') }}
        {{ html()->text('icon', old('icon', $tag->icon ?? null))->id($formPrefix . '-icon')->class('form-control tag-icon-input ' . ($errors->has('icon') ? 'is-invalid' : ''))->placeholder('ri-price-tag-3-line') }}
        <div class="mt-2"><i class="tag-icon-preview fs-4 text-muted" aria-hidden="true"></i></div>
        @error('icon') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-md-6">
        {{ html()->label('Status', $formPrefix . '-status')->class('form-label') }}
        <x-required />
        {{ html()->select('status', CommonStatus::options(), old('status', isset($tag) ? $tag->status->value : CommonStatus::ACTIVE->value))->id($formPrefix . '-status')->class('form-select ' . ($errors->has('status') ? 'is-invalid' : ''))->placeholder('Select status') }}
        @error('status') <x-validation-error :message="$message" /> @enderror
    </div>
</div>

@once
    @push('scripts')
        <script @cspNonce>
            $(function() {
                function updateTagIconPreview(input) {
                    $(input).closest('form').find('.tag-icon-preview')
                        .attr('class', 'tag-icon-preview fs-4 text-muted ' + $(input).val());
                }

                $('.tag-icon-input').each(function() {
                    updateTagIconPreview(this);
                });

                $(document).on('input', '.tag-icon-input', function() {
                    updateTagIconPreview(this);
                });
            });
        </script>
    @endpush
@endonce
