@extends('backend.layouts.app')
@php
    use App\Manager\Constants\GlobalConstants;
@endphp

@section('content')
    <x-error-show />
    <section class="card border-0 shadow-sm mt-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                <div class="rounded-circle border bg-body-tertiary d-flex align-items-center justify-content-center"
                    style="width:72px;height:72px">

                    <i class="{{ $tag->icon }} fs-2" aria-hidden="true"></i>
                </div>
                <div>
                    {{-- <p class="small text-muted text-uppercase fw-semibold mb-1">Tag</p> --}}
                    <h1 class="h3 mb-1">
                        {{ $tag->name }}
                    </h1>
                    <span class="text-muted">
                        {{ $tag->slug }}
                    </span>
                </div>
                <span
                    class="ms-sm-auto {{ GlobalConstants::STATUS_COLOR_LIST[$tag->status?->value ?? 0] ?? 'badge bg-secondary' }}">
                    {{ $tag->status?->label() ?? 'Unknown' }}
                </span>
            </div>
            <hr class="my-4">
            <dl class="row mb-0">
                <dt class="col-5 col-md-3 text-muted">Created</dt>
                <dd class="col-7 col-md-9">
                    {{ $tag->createdBy?->name ?? 'System' }} ·
                    {{ $tag->created_at?->toDayDateTimeString() }}
                </dd>
                <dt class="col-5 col-md-3 text-muted">Last updated</dt>
                <dd class="col-7 col-md-9">
                    {{ $tag->updatedBy?->name ?? 'Not updated' }} ·
                    {{ $tag->updated_at?->toDayDateTimeString() }}
                </dd>
            </dl>
        </div>
    </section>
    <x-activity-log-history :model="'tag'" :modelId="$tag->id" :modelName="$tag->name" />
@endsection

<x-activity-log-scripts />
