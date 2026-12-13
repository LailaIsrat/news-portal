@extends('backend.layouts.app')

@section('content')
    <x-error-show />
    {{ html()->form('PUT', route('role-permission.update', $rolePermission->id))->open() }}

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mt-3 mb-4"> <i class="ri-shield-keyhole-line theme-color"></i> Manage Permissions for Role : <strong
                    class="theme-color">{{ $rolePermission->name }}</strong></h5>

            {{-- Select All / Deselect All --}}
            <div class="mb-3 d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll">
                    <i class="ri-checkbox-multiple-line me-1"></i>{{ __('Select All') }}
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">
                    <i class="ri-checkbox-blank-line me-1"></i>{{ __('Deselect All') }}
                </button>
            </div>

            @forelse($allPermissions as $module => $permissions)
                @if ($loop->first)
                    <table class="table table-bordered table-hover align-middle mb-4">
                        <thead class="table-thead-background">
                            <tr>
                                <th style="width:25%">Module Name</th>
                                <th class="ps-5">Permissions</th>
                                <th style="width:15%" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
                <tr>
                    <td class="fw-semibold text-uppercase text-muted">
                        {{ str_replace(['-', '_'], ' ', $module) }}
                    </td>
                    <td class="ps-5">
                        <div class="d-flex flex-column gap-2">
                            @foreach ($permissions as $permission)
                                @php
                                    $action = explode('.', $permission->name)[1] ?? $permission->name;
                                @endphp
                                <div class="form-check permission-item" data-module="{{ $module }}">
                                    <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                        {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                    <label class="form-check-label text-capitalize" for="perm_{{ $permission->id }}">
                                        @switch($action)
                                            @case('view')
                                                <i class="ri-eye-line text-info me-1"></i>
                                            @break

                                            @case('create')
                                                <i class="ri-add-circle-line text-success me-1"></i>
                                            @break

                                            @case('edit')
                                                <i class="ri-edit-line text-warning me-1"></i>
                                            @break

                                            @case('delete')
                                                <i class="ri-delete-bin-line text-danger me-1"></i>
                                            @break

                                            @default
                                                <i class="ri-key-line me-1"></i>
                                        @endswitch
                                        {{ $action }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-secondary toggle-module"
                            data-module="{{ $module }}">
                            {{ __('Toggle Select') }}
                        </button>
                    </td>
                </tr>
                @if ($loop->last)
                    </tbody>
                    </table>
                @endif
                @empty
                    <div class="alert alert-warning">
                        {{ __('No permissions found. Please run the PermissionSeeder first.') }}
                    </div>
                @endforelse

            </div>
            <div class="d-flex justify-content-center pb-5">
                <button type="submit" class="btn btn-primary px-5">
                    <i class="ri-save-line me-1"></i>{{ __('Save Permissions') }}
                </button>
            </div>
        </div>

        {{ html()->form()->close() }}

    @endsection

    @push('scripts')
        <script @cspNonce>
            document.getElementById('selectAll').addEventListener('click', function() {
                document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = true);
            });

            document.getElementById('deselectAll').addEventListener('click', function() {
                document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
            });

            document.querySelectorAll('.toggle-module').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const module = this.dataset.module;
                    const checkboxes = document.querySelectorAll(
                        `.permission-item[data-module="${module}"] .permission-checkbox`);
                    const allChecked = [...checkboxes].every(cb => cb.checked);
                    checkboxes.forEach(cb => cb.checked = !allChecked);
                });
            });
        </script>
    @endpush
