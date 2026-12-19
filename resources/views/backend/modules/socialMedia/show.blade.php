@extends('backend.layouts.app')
@php
    use App\Manager\Constants\GlobalConstants;
    use App\Models\SocialMedia;
@endphp

@section('content')
    <x-error-show />

    <div class="card mt-4 border-0 shadow-sm">
        <div class="card-body p-3 p-md-4">
            <div class="row g-4 align-items-start">
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="rounded-3 border bg-body-tertiary d-flex align-items-center justify-content-center p-4" style="min-height: 180px">
                        @if ((int) $socialMedia->icon_type === SocialMedia::ICON_TYPE_FONT)
                            @if (str_starts_with(trim((string) $socialMedia->icon), '<'))
                                {!! $socialMedia->icon !!}
                            @else
                                <i class="{{ $socialMedia->icon }} display-4" aria-hidden="true"></i>
                            @endif
                        @else
                            <span class="d-inline-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                                {!! $socialMedia->svg_icon !!}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-8 col-lg-9">
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-3">
                        <div>
                            <p class="text-muted text-uppercase small fw-semibold mb-1">Social media</p>
                            <h1 class="h3 mb-1">{{ $socialMedia->name }}</h1>
                            <p class="text-muted mb-0">{{ $socialMedia->slug }}</p>
                        </div>
                        <span class="align-self-start {{ GlobalConstants::STATUS_COLOR_LIST[$socialMedia->status?->value ?? 0] ?? 'badge bg-secondary' }}">
                            {{ $socialMedia->status?->label() ?? 'Unknown' }}
                        </span>
                    </div>

                    <hr class="my-4">

                    <dl class="row mb-0">
                        <dt class="col-5 col-sm-4 text-muted fw-medium">Icon type</dt>
                        <dd class="col-7 col-sm-8">{{ SocialMedia::ICON_TYPE_LIST[$socialMedia->icon_type] ?? 'Unknown' }}</dd>

                        <dt class="col-5 col-sm-4 text-muted fw-medium">Icon value</dt>
                        <dd class="col-7 col-sm-8 text-break">
                            @if ((int) $socialMedia->icon_type === SocialMedia::ICON_TYPE_FONT)
                                <code>{{ $socialMedia->icon }}</code>
                            @else
                                <code>{{ $socialMedia->svg_icon }}</code>
                            @endif
                        </dd>

                        <dt class="col-5 col-sm-4 text-muted fw-medium">Created</dt>
                        <dd class="col-7 col-sm-8">{{ $socialMedia->createdBy?->name ?? 'System' }} · {{ $socialMedia->created_at?->toDayDateTimeString() ?? 'N/A' }}</dd>

                        <dt class="col-5 col-sm-4 text-muted fw-medium">Last updated</dt>
                        <dd class="col-7 col-sm-8">{{ $socialMedia->updatedBy?->name ?? 'Not updated' }} · {{ $socialMedia->updated_at?->toDayDateTimeString() ?? 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <x-activity-log-history :model="'social-media'" :modelId="$socialMedia->id" :modelName="$socialMedia->name" />
@endsection

<x-activity-log-scripts />
