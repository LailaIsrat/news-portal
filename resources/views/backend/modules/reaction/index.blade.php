@extends('backend.layouts.app')
@php
    use App\Enum\CommonStatus;
    use App\Manager\Constants\GlobalConstants;
    use App\Models\Reaction;
@endphp

@section('content')
    <x-error-show />
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route('reaction.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-6 col-lg-4"><label class="form-label" for="reaction-search-name">Name</label><input class="form-control form-control-sm" id="reaction-search-name" name="name" value="{{ $search['name'] ?? '' }}" placeholder="Search reactions"></div>
            <div class="col-sm-4 col-lg-3"><label class="form-label" for="reaction-search-status">Status</label><select class="form-select form-select-sm" id="reaction-search-status" name="status"><option value="">All statuses</option>@foreach (CommonStatus::options() as $value => $label)<option value="{{ $value }}" @selected(($search['status'] ?? '') == $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-auto"><button class="btn theme-button btn-sm" type="submit">Search</button> <a class="btn btn-outline-secondary btn-sm" href="{{ route('reaction.index') }}">Reset</a></div>
        </form>
    </div></div>

    @can('reaction.create')
        <div class="modal fade" id="createReactionModal" tabindex="-1" aria-labelledby="createReactionModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <div class="modal-header"><h2 class="modal-title h5" id="createReactionModalLabel">Create reaction</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">{{ html()->form('POST', route('reaction.store'))->open() }}@include('backend.modules.reaction.partials._form')<div class="mt-4 text-end"><x-create-button /></div>{{ html()->form()->close() }}</div>
        </div></div></div>
    @endcan

    <div class="card border-0 shadow-sm mt-4"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead class="table-thead-background"><tr><th>Reaction</th><th>Icon type</th><th>Icon</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($reactions as $reaction)
                <tr>
                    <td><strong>{{ $reaction->name }}</strong><div class="small text-muted">{{ $reaction->slug }}</div></td>
                    <td>{{ Reaction::ICON_TYPE_LIST[$reaction->icon_type] ?? 'Unknown' }}</td>
                    <td><span class="d-inline-flex align-items-center justify-content-center" style="min-width:2rem;min-height:2rem">@if ((int) $reaction->icon_type === Reaction::ICON_TYPE_FONT)<i class="{{ $reaction->icon }} fs-4" aria-hidden="true"></i>@else{!! $reaction->svg_icon !!}@endif</span></td>
                    <td><span class="{{ GlobalConstants::STATUS_COLOR_LIST[$reaction->status?->value ?? 0] ?? 'badge bg-secondary' }}">{{ $reaction->status?->label() ?? 'Unknown' }}</span></td>
                    <td><div class="d-flex gap-2 align-items-center">
                        @can('reaction.view')<a href="{{ route('reaction.show', $reaction->id) }}" title="View"><x-show-button-icon /></a>@endcan
                        @can('reaction.edit')<button class="btn btn-link p-0" type="button" data-bs-toggle="modal" data-bs-target="#editReactionModal{{ $reaction->id }}" title="Edit"><x-edit-button-icon /></button>@endcan
                        <x-activity-log-button :model="'reaction'" :modelId="$reaction->id" :modelName="$reaction->name" />
                        @can('reaction.delete'){{ html()->form('DELETE', route('reaction.destroy', $reaction->id))->open() }}<button class="btn btn-link p-0 delete-btn" type="button" title="Delete"><x-delete-button-icon /></button>{{ html()->form()->close() }}@endcan
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No reactions found.</td></tr>
            @endforelse
        </tbody>
    </table></div><div class="card-footer bg-transparent"><x-backend-pagination :collection="$reactions" /></div></div>

    @can('reaction.edit')
        @foreach ($reactions as $reaction)
            <div class="modal fade" id="editReactionModal{{ $reaction->id }}" tabindex="-1" aria-labelledby="editReactionModalLabel{{ $reaction->id }}" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
                <div class="modal-header"><h2 class="modal-title h5" id="editReactionModalLabel{{ $reaction->id }}">Edit {{ $reaction->name }}</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">{{ html()->modelForm($reaction, 'PUT', route('reaction.update', $reaction->id))->open() }}@include('backend.modules.reaction.partials._form')<div class="mt-4 text-end"><x-update-button /></div>{{ html()->form()->close() }}</div>
            </div></div></div>
        @endforeach
    @endcan
@endsection

<x-activity-log-scripts />
