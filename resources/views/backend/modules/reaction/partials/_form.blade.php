@php
    use App\Enum\CommonStatus;
    use App\Models\Reaction;

    $formPrefix = isset($reaction) ? 'edit-reaction-' . $reaction->id : 'create-reaction';
    $selectedIconType = old('icon_type', $reaction->icon_type ?? null);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        {{ html()->label('Name', $formPrefix . '-name')->class('form-label') }}
        <x-required />
        {{ html()->text('name', old('name', $reaction->name ?? null))->id($formPrefix . '-name')->class('form-control ' . ($errors->has('name') ? 'is-invalid' : ''))->placeholder('Reaction name') }}
        @error('name') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-md-6">
        {{ html()->label('Slug', $formPrefix . '-slug')->class('form-label') }}
        {{ html()->text('slug', old('slug', $reaction->slug ?? null))->id($formPrefix . '-slug')->class('form-control slug-input ' . ($errors->has('slug') ? 'is-invalid' : ''))->placeholder('reaction-slug')->attribute('data-slug-target', 'true') }}
        @error('slug') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-md-6">
        {{ html()->label('Icon type', $formPrefix . '-icon-type')->class('form-label') }}
        <x-required />
        {{ html()->select('icon_type', Reaction::ICON_TYPE_LIST, $selectedIconType)->id($formPrefix . '-icon-type')->class('form-select reaction-icon-type ' . ($errors->has('icon_type') ? 'is-invalid' : ''))->placeholder('Select icon type')->attribute('required', true) }}
        @error('icon_type') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-md-6">
        {{ html()->label('Status', $formPrefix . '-status')->class('form-label') }}
        <x-required />
        {{ html()->select('status', CommonStatus::options(), old('status', isset($reaction) ? $reaction->status->value : CommonStatus::ACTIVE->value))->id($formPrefix . '-status')->class('form-select ' . ($errors->has('status') ? 'is-invalid' : ''))->placeholder('Select status') }}
        @error('status') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-12 reaction-font-fields" @if ((int) $selectedIconType !== Reaction::ICON_TYPE_FONT) style="display:none" @endif>
        {{ html()->label('Font icon class', $formPrefix . '-icon')->class('form-label') }}
        <x-required />
        {{ html()->text('icon', old('icon', $reaction->icon ?? null))->id($formPrefix . '-icon')->class('form-control reaction-font-input ' . ($errors->has('icon') ? 'is-invalid' : ''))->placeholder('ri-thumb-up-line') }}
        <div class="mt-2"><i class="reaction-font-preview fs-3 text-muted" aria-hidden="true"></i></div>
        @error('icon') <x-validation-error :message="$message" /> @enderror
    </div>
    <div class="col-12 reaction-svg-fields" @if ((int) $selectedIconType !== Reaction::ICON_TYPE_SVG) style="display:none" @endif>
        {{ html()->label('SVG icon', $formPrefix . '-svg-icon')->class('form-label') }}
        <x-required />
        {{ html()->textarea('svg_icon', old('svg_icon', $reaction->svg_icon ?? null))->id($formPrefix . '-svg-icon')->class('form-control ' . ($errors->has('svg_icon') ? 'is-invalid' : ''))->attribute('rows', 5)->placeholder('<svg viewBox="0 0 24 24">...</svg>') }}
        <div class="mt-3 p-3 border rounded bg-body-tertiary reaction-svg-preview" aria-live="polite"></div>
        @error('svg_icon') <x-validation-error :message="$message" /> @enderror
    </div>
</div>

@once
    @push('scripts')
        <script @cspNonce>
            $(function() {
                function updateReactionFields(select) {
                    var form = $(select).closest('form');
                    var type = String($(select).val());
                    form.find('.reaction-font-fields').toggle(type === '{{ Reaction::ICON_TYPE_FONT }}');
                    form.find('.reaction-svg-fields').toggle(type === '{{ Reaction::ICON_TYPE_SVG }}');
                }

                function updateFontPreview(input) {
                    $(input).closest('form').find('.reaction-font-preview')
                        .attr('class', 'reaction-font-preview fs-3 text-muted ' + $(input).val());
                }

                function updateSvgPreview(textarea) {
                    var preview = $(textarea).closest('form').find('.reaction-svg-preview');
                    if (!preview.length) return;
                    var markup = $(textarea).val().trim();
                    preview.empty();
                    if (!markup) {
                        preview.html('<span class="small text-muted">SVG preview will appear here.</span>');
                        return;
                    }

                    var parsed = new DOMParser().parseFromString(markup, 'image/svg+xml');
                    var svg = parsed.documentElement;
                    if (svg.localName !== 'svg' || parsed.querySelector('parsererror')) {
                        preview.html('<span class="small text-danger">Enter valid SVG markup to preview it.</span>');
                        return;
                    }

                    parsed.querySelectorAll('script, foreignObject, style').forEach(function(element) { element.remove(); });
                    [svg].concat(Array.from(parsed.querySelectorAll('*'))).forEach(function(element) {
                        Array.from(element.attributes).forEach(function(attribute) {
                            if (/^on/i.test(attribute.name) || /^(href|xlink:href)$/i.test(attribute.name)) {
                                element.removeAttribute(attribute.name);
                            }
                        });
                    });
                    svg.setAttribute('width', '48');
                    svg.setAttribute('height', '48');
                    preview[0].appendChild(document.importNode(svg, true));
                }

                $('.reaction-icon-type').each(function() { updateReactionFields(this); });
                $('.reaction-font-input').each(function() { updateFontPreview(this); });
                $('[name="svg_icon"]').each(function() { updateSvgPreview(this); });
                $(document).on('change', '.reaction-icon-type', function() { updateReactionFields(this); });
                $(document).on('input', '.reaction-font-input', function() { updateFontPreview(this); });
                $(document).on('input', '.reaction-svg-fields [name="svg_icon"]', function() { updateSvgPreview(this); });
            });
        </script>
    @endpush
@endonce
