@php
    use App\Enum\CommonStatus;
    use App\Models\SocialMedia;

    $formPrefix = isset($socialMedia) ? 'edit-social-media-' . $socialMedia->id : 'create-social-media';
    $selectedIconType = old('icon_type', $socialMedia->icon_type ?? null);
@endphp

<div class="mt-4 row">
    <div class="col-md-6">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Name', $formPrefix . '-name')->class('form-label') }}
            <x-required />
            {{ html()->text('name', old('name', $socialMedia->name ?? null))->id($formPrefix . '-name')->class('form-control ' . ($errors->has('name') ? 'is-invalid' : ''))->placeholder('Name') }}
            @error('name')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Slug', $formPrefix . '-slug')->class('form-label') }}
            {{ html()->text('slug', old('slug', $socialMedia->slug ?? null))->id($formPrefix . '-slug')->class('form-control slug-input ' . ($errors->has('slug') ? 'is-invalid' : ''))->placeholder('Slug')->attribute('data-slug-target', 'true') }}
            @error('slug')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Icon Type', $formPrefix . '-icon-type')->class('form-label') }}
            <x-required />
            {{ html()->select('icon_type', SocialMedia::ICON_TYPE_LIST, $selectedIconType)->id($formPrefix . '-icon-type')->class('form-select icon-type-select ' . ($errors->has('icon_type') ? 'is-invalid' : ''))->placeholder('Select icon type')->attribute('required', true) }}
            @error('icon_type')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-4 custom-input-group">
            {{ html()->label('Status', $formPrefix . '-status')->class('form-label') }}
            <x-required />
            {{ html()->select('status', CommonStatus::options(), old('status', isset($socialMedia) ? $socialMedia->status->value : CommonStatus::ACTIVE->value))->id($formPrefix . '-status')->class('form-select ' . ($errors->has('status') ? 'is-invalid' : ''))->placeholder('Select status') }}
            @error('status')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-12 font-icon-fields" @if ((int) $selectedIconType !== SocialMedia::ICON_TYPE_FONT) style="display:none" @endif>
        <div class="mb-4 custom-input-group">
            {{ html()->label('Font Icon', $formPrefix . '-icon')->class('form-label') }}
            <x-required />
            <p class="mb-1"><span class="theme-color">Search or enter a Remix Icon class, such as <code>ri-facebook-line</code>.</span></p>
            {{ html()->text('icon', old('icon', $socialMedia->icon ?? null))->id($formPrefix . '-icon')->class('form-control font-icon-input ' . ($errors->has('icon') ? 'is-invalid' : ''))->placeholder('ri-facebook-line')->attribute('list', $formPrefix . '-icon-options') }}
            <datalist id="{{ $formPrefix }}-icon-options">
                <option value="ri-facebook-line"></option>
                <option value="ri-linkedin-line"></option>
                <option value="ri-instagram-line"></option>
                <option value="ri-youtube-line"></option>
                <option value="ri-twitter-x-line"></option>
                <option value="ri-tiktok-line"></option>
            </datalist>
            <div class="mt-2"><i class="font-icon-preview text-muted fs-3" aria-hidden="true"></i></div>
            @error('icon')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>

    <div class="col-md-12 svg-icon-fields" @if ((int) $selectedIconType !== SocialMedia::ICON_TYPE_SVG) style="display:none" @endif>
        <div class="mb-4 custom-input-group">
            {{ html()->label('SVG Icon', $formPrefix . '-svg-icon')->class('form-label') }}
            <x-required />
            {{ html()->textarea('svg_icon', old('svg_icon', $socialMedia->svg_icon ?? null))->id($formPrefix . '-svg-icon')->class('form-control ' . ($errors->has('svg_icon') ? 'is-invalid' : ''))->attribute('rows', 6)->placeholder('<svg viewBox="0 0 24 24">...</svg>') }}
            <div class="mt-3 p-3 border rounded bg-body-tertiary svg-icon-preview" aria-live="polite"></div>
            @error('svg_icon')
                <x-validation-error :message="$message" />
            @enderror
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script @cspNonce>
            $(function() {
                function updateIconFields(select) {
                    var form = $(select).closest('form');
                    var isFontIcon = String($(select).val()) === '{{ SocialMedia::ICON_TYPE_FONT }}';
                    form.find('.font-icon-fields').toggle(isFontIcon);
                    form.find('.svg-icon-fields').toggle(!isFontIcon && String($(select).val()) === '{{ SocialMedia::ICON_TYPE_SVG }}');
                }

                $('.icon-type-select').each(function() {
                    updateIconFields(this);
                });

                $(document).on('change', '.icon-type-select', function() {
                    updateIconFields(this);
                });

                $(document).on('input', '.font-icon-input', function() {
                    var preview = $(this).closest('form').find('.font-icon-preview');
                    preview.attr('class', 'font-icon-preview text-muted fs-3 ' + $(this).val());
                });

                $('.font-icon-input').trigger('input');

                function updateSvgPreview(textarea) {
                    var preview = $(textarea).closest('form').find('.svg-icon-preview');
                    if (!preview.length) {
                        return;
                    }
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

                    parsed.querySelectorAll('script, foreignObject, style').forEach(function(element) {
                        element.remove();
                    });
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

                $(document).on('input', '[name="svg_icon"]', function() {
                    updateSvgPreview(this);
                });

                $('[name="svg_icon"]').each(function() {
                    updateSvgPreview(this);
                });
            });
        </script>
    @endpush
@endonce
