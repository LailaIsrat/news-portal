@extends('backend.layouts.app')
@php
    use App\Manager\Constants\GlobalConstants;
    use App\Models\SocialMedia;
@endphp

@section('content')
    <x-error-show />

    <div class="mt-4 card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $socialMedia->name }}</h5>
            <x-activity-log-button :model="'social-media'" :modelId="$socialMedia->id" :modelName="$socialMedia->name" />
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $socialMedia->name }}</dd>

                <dt class="col-sm-3">Slug</dt>
                <dd class="col-sm-9">{{ $socialMedia->slug }}</dd>

                <dt class="col-sm-3">Icon Type</dt>
                <dd class="col-sm-9">{{ SocialMedia::ICON_TYPE_LIST[$socialMedia->icon_type] ?? 'Unknown' }}</dd>

                <dt class="col-sm-3">Icon</dt>
                <dd class="col-sm-9">
                    @if ((int) $socialMedia->icon_type === SocialMedia::ICON_TYPE_FONT)
                        <i class="{{ $socialMedia->icon }} me-2" aria-hidden="true"></i>
                        <code>{{ $socialMedia->icon }}</code>
                    @else
                        <span class="d-inline-block me-2" style="width: 2rem; height: 2rem;">{!! $socialMedia->svg_icon !!}</span>
                        <pre class="mt-2"><code>{{ $socialMedia->svg_icon }}</code></pre>
                    @endif
                </dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="{{ GlobalConstants::STATUS_COLOR_LIST[$socialMedia->status?->value ?? 0] ?? '' }}">
                        {{ $socialMedia->status?->label() ?? 'N/A' }}
                    </span>
                </dd>

                <dt class="col-sm-3">Created By</dt>
                <dd class="col-sm-9">{{ $socialMedia->createdBy?->name ?? 'System' }}</dd>

                <dt class="col-sm-3">Created At</dt>
                <dd class="col-sm-9">{{ $socialMedia->created_at?->toDayDateTimeString() ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Updated By</dt>
                <dd class="col-sm-9">{{ $socialMedia->updatedBy?->name ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Updated At</dt>
                <dd class="col-sm-9">{{ $socialMedia->updated_at?->toDayDateTimeString() ?? 'N/A' }}</dd>
            </dl>
        </div>
    </div>
@endsection

<x-activity-log-scripts />
