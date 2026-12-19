@extends('backend.layouts.app')

@section('content')
    <x-error-show />

    <div class="row">
        @include('backend.modules.user.partials._search')
    </div>


    <div class="mt-4 card">
        <table class="table table-hover table-striped">
            <thead class="table-thead-background">
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Current Roles</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <th scope="row">
                            <x-serial :serial="$loop->iteration" :collection="$users" />
                        </th>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @forelse($user->roles as $role)
                                <span class="badge me-1 pb-2 text-dark pt-2"
                                    style="background-color: rgba(6, 95, 70, 0.2);"><strong>{{ $role->name }}</strong></span>
                            @empty
                                <span class="text-muted fst-italic">No role</span>
                            @endforelse
                        </td>
                        <td>
                            <button type="button" class="p-0 bg-transparent border-0 btn" data-bs-toggle="modal"
                                data-bs-target="#assignRoleModal{{ $user->id }}"
                                style="margin-top:-2px; cursor: pointer;" title="Assign Roles">
                                <x-edit-button-icon />
                            </button>
                        </td>
                    </tr>

                    <!-- Assign Role Modal -->
                    <div class="modal fade" id="assignRoleModal{{ $user->id }}" tabindex="-1"
                        aria-labelledby="assignRoleModalLabel{{ $user->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="assignRoleModalLabel{{ $user->id }}">
                                        Assign Roles &mdash; <strong>{{ $user->name }}</strong>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    {{ html()->form('POST', route('role-assign-post', $user->id))->open() }}
                                    @method('POST')
                                    <div class="row">
                                        @foreach ($roles as $role)
                                            <div class="col-md-6 mb-2">
                                                <div class="form-check">
                                                    {{ html()->checkbox('roles[]', $user->roles->contains('name', $role->name), $role->name)->class('form-check-input')->id("role_{$user->id}_{$role->id}") }}
                                                    {{ html()->label($role->name, "role_{$user->id}_{$role->id}")->class('form-check-label') }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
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
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            <p class="text-danger">No users found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <span class="px-2">
            <x-backend-pagination :collection="$users" />
        </span>
    </div>
@endsection
