@extends('backend.layouts.app')
@php
    use App\Manager\Constants\GlobalConstants;
    use App\Models\Reaction;
@endphp

@section('content')
    <x-error-show />
    <section class="card border-0 shadow-sm mt-4"><div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
            <div class="rounded-circle border bg-body-tertiary d-flex align-items-center justify-content-center" style="width:72px;height:72px">
                @if ((int) $reaction->icon_type === Reaction::ICON_TYPE_FONT)<i class="{{ $reaction->icon }} fs-2" aria-hidden="true"></i>@else{!! $reaction->svg_icon !!}@endif
            </div>
            <div><p class="small text-muted text-uppercase fw-semibold mb-1">Reaction</p><h1 class="h3 mb-1">{{ $reaction->name }}</h1><span class="text-muted">{{ $reaction->slug }}</span></div>
            <span class="ms-sm-auto {{ GlobalConstants::STATUS_COLOR_LIST[$reaction->status?->value ?? 0] ?? 'badge bg-secondary' }}">{{ $reaction->status?->label() ?? 'Unknown' }}</span>
        </div>
        <hr class="my-4">
        <dl class="row mb-0"><dt class="col-5 col-md-3 text-muted">Icon type</dt><dd class="col-7 col-md-9">{{ Reaction::ICON_TYPE_LIST[$reaction->icon_type] ?? 'Unknown' }}</dd><dt class="col-5 col-md-3 text-muted">Icon value</dt><dd class="col-7 col-md-9 text-break"><code>{{ (int) $reaction->icon_type === Reaction::ICON_TYPE_FONT ? $reaction->icon : $reaction->svg_icon }}</code></dd><dt class="col-5 col-md-3 text-muted">Created</dt><dd class="col-7 col-md-9">{{ $reaction->createdBy?->name ?? 'System' }} · {{ $reaction->created_at?->toDayDateTimeString() }}</dd><dt class="col-5 col-md-3 text-muted">Last updated</dt><dd class="col-7 col-md-9">{{ $reaction->updatedBy?->name ?? 'Not updated' }} · {{ $reaction->updated_at?->toDayDateTimeString() }}</dd></dl>
    </div></section>
    <x-activity-log-history :model="'reaction'" :modelId="$reaction->id" :modelName="$reaction->name" />
@endsection

<x-activity-log-scripts />
