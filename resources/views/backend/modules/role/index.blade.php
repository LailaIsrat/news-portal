@extends('backend.layouts.app')
@php
    use App\Manager\Constants\GlobalConstants;
@endphp

@section('content')
    <x-error-show />

    <div class="row">
        @include('backend.modules.role.partials._search')
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createRoleModal" tabindex="-1" aria-labelledby="createRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createRoleModalLabel">Create New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ html()->form('POST', route('role.store'))->acceptsFiles()->open() }}
                    @include('backend.modules.role.partials._form')
                    <div class="mt-4 row justify-content-center">
                        <div class="col-md-6">
                            <div class="d-grid">
                                <x-create-button />
                            </div>
                        </div>
                    </div>
                    {{ html()->form()->close() }}
                </div>
            </div>
        </div>
    </div>


    <div class="mt-4 card">
        <table class="table table-hover table-striped">
            <thead class="table-thead-background">
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Date Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <th scope="row">
                            <x-serial :serial="$loop->iteration" :collection="$roles" />
                        </th>
                        <td>
                            <strong>{{ $role->name }}</strong>
                        </td>
                        <td>
                            <span class="{{ GlobalConstants::STATUS_COLOR_LIST[$role->status?->value ?? 0] ?? '' }}">
                                {{ $role->status?->label() ?? 'N/A' }}
                            </span>
                        </td>

                        <td>
                            <p><small>{{ $role->created_at->toDayDateTimeString() }}</small></p>
                            <p class="text-success">
                                <small>
                                    {{ $role->created_at != $role->updated_at ? $role->updated_at->diffForHumans() : 'Not updated' }}
                                </small>
                            </p>
                        </td>
                        <td>
                            <ul class="gap-2 mb-0 list-unstyled d-flex align-item-center">
                                <li>
                                    <button type="button" class="p-0 bg-transparent border-0 btn" data-bs-toggle="modal"
                                        data-bs-target="#editRoleModal{{ $role->id }}"
                                        style="margin-top:-2px; cursor: pointer;" title="Edit Role">
                                        <x-edit-button-icon />
                                    </button>
                                </li>

                                <li>
                                    <x-activity-log-button :model="'role'" :modelId="$role->id" :modelName="$role->name" />
                                </li>

                                <li>
                                    {{ html()->form('DELETE', route('role.destroy', $role->id))->open() }}
                                    <button type="button" class="p-0 bg-transparent border-0 btn delete-btn"
                                        style="margin-top:-2px" title="Delete Role">
                                        <x-delete-button-icon />
                                    </button>
                                    {{ html()->form()->close() }}
                                </li>
                            </ul>
                        </td>
                    </tr>

                    {{-- ********************* --}}
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1"
                        aria-labelledby="editRoleModalLabel{{ $role->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editRoleModalLabel{{ $role->id }}">
                                        Edit Role
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {{ html()->modelForm($role, 'PUT', route('role.update', $role->id))->acceptsFiles()->open() }}
                                    @include('backend.modules.role.partials._form')
                                    <div class="mt-4 row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="d-grid">
                                                <x-update-button />
                                            </div>
                                        </div>
                                    </div>
                                    {{ html()->form()->close() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- */********************** --}}
                @empty
                    <tr>
                        <td colspan="12" class="text-center">
                            <p class="text-danger">No Data Found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <span class="px-2">
            <x-backend-pagination :collection="$roles" />
        </span>
    </div>
@endsection

<x-activity-log-scripts />
