@extends('backend.layouts.app')

@section('content')
    <x-error-show />

    <div class="mb-3 d-flex justify-content-end">
        <form method="POST" action="{{ route('role-permission.regenerate') }}">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm"
                onclick="return confirm('This will add any new permissions defined in PermissionManager and remove any stale ones that no longer exist. Roles will lose stale permissions automatically. Continue?')"
                title="Sync permissions from PermissionManager: adds new, removes stale">
                <i class="ri-refresh-line me-1"></i> Regenerate Permissions
            </button>
        </form>
    </div>

    <div class="mt-4 card">
        <table class="table table-hover table-striped">
            <thead class="table-thead-background">
                <tr>
                    <th>SL</th>
                    <th>Role Name</th>
                    <th class="text-center">Permissions Assigned</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <th scope="row">
                            <x-serial :serial="$loop->iteration" :collection="$roles" />
                        </th>
                        <td><strong>{{ $role->name }}</strong></td>
                        <td class="text-center">
                            {{ $role->permissions_count }}
                        </td>
                        <td>
                            <ul class="gap-2 mb-0 list-unstyled d-flex align-item-center">
                                <li>
                                    <a href="{{ route('role-permission.show', $role->id) }}"
                                        class="p-0 bg-transparent border-0 btn" title="View Permissions">
                                        <x-show-button-icon />
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('role-permission.edit', $role->id) }}"
                                        class="p-0 bg-transparent border-0 btn" title="Manage Permissions">
                                        <x-edit-button-icon />
                                    </a>
                                </li>
                                {{-- <li>
                                    {{ html()->form('DELETE', route('role-permission.destroy', $role->id))->open() }}
                                    <button type="button" class="p-0 bg-transparent border-0 btn delete-btn"
                                        style="margin-top:-2px" title="Reset All Permissions">
                                        <x-delete-button-icon />
                                    </button>
                                    {{ html()->form()->close() }}
                                </li> --}}
                            </ul>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            <p class="text-danger">No roles found.</p>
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
