<div class="p-2 bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="me-2 animate__animated animate__fadeInLeft" style="display: none" id="index-filter-toggle">
                <button class="btn btn-sm btn-outline-theme index-filter-button">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">
                    <i class="ri-home-9-line"></i>
                    {{ __('Dashboard') }}</a>
            </li>
            @isset($cms_content['module'])
                <li class="breadcrumb-item">
                    <a href="{{ $cms_content['module_url'] ?? '#' }}">{{ $cms_content['module'] }}</a>
                </li>
            @endisset
            @isset($cms_content['sub_module'])
                <li class="breadcrumb-item">
                    <a href="{{ $cms_content['sub_module_url'] ?? 'Dashboard' }}">{{ $cms_content['sub_module'] }}</a>
                </li>
            @endisset
            @isset($cms_content['active_title'])
                <li class="breadcrumb-item active" aria-current="page">{{ $cms_content['active_title'] }}</li>
            @endisset
        </ol>
    </nav>
    @isset($cms_content['button_title'])
        @php
            $__breadcrumbModule = Str::before(request()->route()?->getName() ?? '', '.');
            $__isCreateBtn = isset($cms_content['button_type']) && $cms_content['button_type'] == 'create';
        @endphp
        @if (!$__isCreateBtn || Gate::allows($__breadcrumbModule . '.create'))
            @if ($__isCreateBtn && isset($cms_content['modal_target']))
                <div class="action-buttons">
                    <button class="btn theme-button btn-sm" data-bs-toggle="modal"
                        data-bs-target="{{ $cms_content['modal_target'] }}">
                        <i class="ri-apps-2-add-line" style="font-weight:500"></i>
                        {{ $cms_content['button_title'] }}
                    </button>
                </div>
            @else
                <a href="{{ $cms_content['button_url'] ?? '#' }}">
                    <div class="action-buttons">
                        <button class="btn theme-button btn-sm">
                            @isset($cms_content['button_type'])
                                @if ($cms_content['button_type'] == 'create')
                                    <i class="ri-apps-2-add-line" style="font-weight:500"></i>
                                @elseif($cms_content['button_type'] == 'list')
                                    <i class="fa-solid fa-list"></i>
                                @elseif($cms_content['button_type'] == 'edit')
                                    <i class="fa-solid fa-edit"></i>
                                @elseif($cms_content['button_type'] == 'show')
                                    <i class="fa-solid fa-eye"></i>
                                @elseif($cms_content['button_type'] == 'delete')
                                    <i class="fa-solid fa-trash"></i>
                                @elseif($cms_content['button_type'] == 'back')
                                    <i class="fa-solid fa-arrow-left"></i>
                                @endif
                            @endisset
                            {{ $cms_content['button_title'] }}
                        </button>
                    </div>
                </a>
            @endif
        @endif
    @endisset
</div>
