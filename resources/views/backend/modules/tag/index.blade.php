@extends('backend.layouts.app')
@php
    use App\Enum\CommonStatus;
    use App\Manager\Constants\GlobalConstants;
@endphp

@section('content')
    <x-error-show />

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('tag.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-lg-4">
                    <label class="form-label" for="tag-search-name">Name</label>
                    <input class="form-control form-control-sm" id="tag-search-name" name="name"
                        value="{{ $search['name'] ?? '' }}" placeholder="Search tags">
                </div>
                <div class="col-sm-4 col-lg-3">
                    <label class="form-label" for="tag-search-status">Status</label>
                    <select class="form-select form-select-sm" id="tag-search-status" name="status">
                        <option value="">All statuses</option>
                        @foreach (CommonStatus::options() as $value => $label)
                            <option value="{{ $value }}" @selected(($search['status'] ?? '') == $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn theme-button btn-sm" type="submit">Search</button>
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('tag.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @can('tag.create')
        <div class="modal fade" id="createTagModal" tabindex="-1" aria-labelledby="createTagModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="createTagModalLabel">Create tag</h2><button class="btn-close"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{ html()->form('POST', route('tag.store'))->open() }}
                        @include('backend.modules.tag.partials._form')
                        <div class="mt-4 text-end"><x-create-button /></div>
                        {{ html()->form()->close() }}
                    </div>
                </div>
            </div>
        </div>
    @endcan

    <div class="card border-0 shadow-sm mt-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-thead-background">
                    <tr>
                        <th>SL</th>
                        <th>Tag</th>
                        <th>Icon</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tags as $tag)
                        <tr>
                            <th scope="row">
                                <x-serial :serial="$loop->iteration" :collection="$tags" />
                            </th>
                            <td>
                                <strong>{{ $tag->name }}</strong>
                                <p class="text-success mb-0">{{ $tag->slug }}</p>
                            </td>
                            <td>
                                <i class="{{ $tag->icon }} fs-4" aria-hidden="true"></i>
                            </td>
                            <td>
                                <span
                                    class="{{ GlobalConstants::STATUS_COLOR_LIST[$tag->status?->value ?? 0] ?? 'badge bg-secondary' }}">{{ $tag->status?->label() ?? 'Unknown' }}</span>
                            </td>
                            <td>
                                <p><small>{{ $tag->created_at->toDayDateTimeString() }}</small></p>
                                <p class="text-success">
                                    <small>
                                        {{ $tag->created_at != $tag->updated_at ? $tag->updated_at->diffForHumans() : 'Not updated' }}
                                    </small>
                                </p>
                            </td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    @can('tag.view')
                                        <a href="{{ route('tag.show', $tag->id) }}" title="View"><x-show-button-icon /></a>
                                    @endcan
                                    @can('tag.edit')
                                        <button class="btn btn-link p-0" type="button" data-bs-toggle="modal"
                                            data-bs-target="#editTagModal{{ $tag->id }}"
                                            title="Edit"><x-edit-button-icon /></button>
                                    @endcan
                                    <x-activity-log-button :model="'tag'" :modelId="$tag->id" :modelName="$tag->name" />
                                    @can('tag.delete')
                                        {{ html()->form('DELETE', route('tag.destroy', $tag->id))->open() }}
                                        <button class="btn btn-link p-0 delete-btn" type="button"
                                            title="Delete"><x-delete-button-icon /></button>
                                        {{ html()->form()->close() }}
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No tags found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-transparent"><x-backend-pagination :collection="$tags" /></div>
    </div>

    @can('tag.edit')
        @foreach ($tags as $tag)
            <div class="modal fade" id="editTagModal{{ $tag->id }}" tabindex="-1"
                aria-labelledby="editTagModalLabel{{ $tag->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title h5" id="editTagModalLabel{{ $tag->id }}">Edit {{ $tag->name }}</h2>
                            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            {{ html()->modelForm($tag, 'PUT', route('tag.update', $tag->id))->open() }}
                            @include('backend.modules.tag.partials._form')
                            <div class="mt-4 text-end"><x-update-button /></div>
                            {{ html()->form()->close() }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endcan
@endsection

<x-activity-log-scripts />
