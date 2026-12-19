@extends('backend.layouts.app')

@section('content')
    <div class="mt-2 card mb-4">
        <div class="card-body">

            <h5 class="mt-3 mb-4 d-flex justify-content-between align-items-center">
                <span>
                    <i class="ri-shield-keyhole-line theme-color"></i> Permissions for : <strong
                        class="theme-color">{{ $rolePermission->name }}</strong>
                </span>

                <span class="theme-color small">{{ count($rolePermissions) }} permissions assigned</span>
            </h5>
            @forelse ($allPermissions as $module => $permissions)
                @if ($loop->first)
                    <table class="table table-bordered table-hover align-middle mb-4">
                        <thead class="table-thead-background">
                            <tr>
                                <th style="width:25%">Module Name</th>
                                <th>Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
                <tr>
                    <td class="fw-semibold text-capitalize text-muted">
                        {{ str_replace(['-', '_'], ' ', $module) }}
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($permissions as $permission)
                                @if (in_array($permission->name, $rolePermissions))
                                    <span class="badge  py-2  px-3"
                                        style="background-color: var(--input-bg-color);    color: var(--theme-color)"><i
                                            class="ri-check-line me-1"></i><strong>{{ $permission->name }}</strong></span>
                                @else
                                    <span class="badge bg-light text-muted border pt-2 pb-1 px-3"><i
                                            class="ri-close-line me-1"></i><strong>{{ $permission->name }}</strong></span>
                                @endif
                            @endforeach
                        </div>
                    </td>
                </tr>
                @if ($loop->last)
                    </tbody>
                    </table>
                @endif
            @empty
                <p class="text-muted">No permissions configured.</p>
            @endforelse
        </div>
    </div>
@endsection
