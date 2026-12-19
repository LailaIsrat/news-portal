@php
    use App\Manager\Constants\GlobalConstants;
@endphp
{{ html()->form('get', route('role-assign'))->id('search_form')->open() }}
{{ html()->hidden('per_page')->value($search['per_page'] ?? GlobalConstants::SEARCH_DEFAULT_PAGINATION) }}
<div class="px-2 border-0 card">
    <div class="mt-4 row justify-content-center align-items-end">
        <div class="mb-4 col-md-3">
            {{ html()->label('Name', 'name')->class('form-label') }}
            {{ html()->text('name', $search['name'] ?? null)->class('form-control form-control-sm')->placeholder(__('Enter Name')) }}
        </div>
        <div class="mb-4 col-md-3">
            {{ html()->label('Email', 'email')->class('form-label') }}
            {{ html()->text('email', $search['email'] ?? null)->class('form-control form-control-sm')->placeholder('Search by email') }}
        </div>
        <div class="mb-4 col-md-3">
            {{ html()->label('Role', 'role')->class('form-label') }}
            {{ html()->select('role', $roles->pluck('name', 'name')->prepend('All Roles', ''), $search['role'] ?? null)->class('form-select form-select-sm') }}
        </div>
        <div class="mb-4 col-md-3">
            {{ html()->label(__('Order By'), 'order_by_column')->class('form-label') }}
            {{ html()->select('order_by_column', $columns, $search['order_by_column'] ?? null)->class('form-select form-select-sm')->placeholder(trans('Sort Order By')) }}
        </div>
        <div class="mb-4 col-md-3">
            {{ html()->label(__('ASC/DESC'), 'order_by')->class('form-label') }}
            {{ html()->select('order_by', ['asc' => trans('ASC'), 'desc' => trans('DESC')], $search['order_by'] ?? null)->placeholder(trans('Select ASC/DESC'))->class('form-select form-select-sm') }}
        </div>
        <x-search-submit-reset-button />
    </div>
</div>
{{ html()->form()->close() }}
