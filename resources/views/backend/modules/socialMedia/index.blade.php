@extends('backend.layouts.app')
@php
    use App\Enum\CommonStatus;
    use App\Manager\Constants\GlobalConstants;
@endphp
@section('content')
    <x-error-show />

    <div class="row">
        @include('backend.modules.socialMedia.partials._search')
    </div>

    @can('social-media.create')
        <!-- Create Modal -->
        <div class="modal fade" id="createSocialMediaModal" tabindex="-1" aria-labelledby="createSocialMediaModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createSocialMediaModalLabel">Create New Social Media</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{ html()->form('POST', route('social-media.store'))->acceptsFiles()->open() }}
                        @include('backend.modules.socialMedia.partials._form')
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
    @endcan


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
                @forelse ($socialMedias as $socialMedia)
                    <tr>
                        <th scope="row">
                            <x-serial :serial="$loop->iteration" :collection="$socialMedias" />
                        </th>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <span class="index-icon-style">
                                        @if ((int) $socialMedia->icon_type === App\Models\SocialMedia::ICON_TYPE_FONT)
                                            <i class="{{ $socialMedia->icon }}" aria-hidden="true"></i>
                                        @else
                                            {!! $socialMedia->svg_icon !!}
                                        @endif
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    <strong>{{ $socialMedia->name }}</strong>
                                    <p class="text-success"> {{ $socialMedia->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="{{ GlobalConstants::STATUS_COLOR_LIST[$socialMedia->status->value] }}">
                                {{ $socialMedia->status->label() }}
                            </span>
                        </td>
                        <td>
                            <p><small>{{ $socialMedia->created_at->toDayDateTimeString() }}</small></p>
                            <p class="text-success">
                                <small>
                                    {{ $socialMedia->created_at != $socialMedia->updated_at
                                        ? $socialMedia->updated_at->diffForHumans()
                                        : 'Not updated' }}
                                </small>
                            </p>
                        </td>
                        <td>
                            <ul class="gap-2 mb-0 list-unstyled d-flex align-item-center">
                                @can('social-media.view')
                                    <li>
                                        <a class="p-0 bg-transparent border-0 btn" href="{{ route('social-media.show', $socialMedia->id) }}"
                                            title="View Social Media">
                                            <x-show-button-icon />
                                        </a>
                                    </li>
                                @endcan

                                @can('social-media.edit')
                                    <li>
                                        <button type="button" class="p-0 bg-transparent border-0 btn" data-bs-toggle="modal"
                                            data-bs-target="#editSocialMediaModal{{ $socialMedia->id }}"
                                            style="margin-top:-2px; cursor: pointer;" title="Edit Social Media">
                                            <x-edit-button-icon />
                                        </button>
                                    </li>
                                @endcan

                                <li>
                                    <x-activity-log-button :model="'social-media'" :modelId="$socialMedia->id" :modelName="$socialMedia->name" />
                                </li>

                                @can('social-media.delete')
                                    <li>
                                        {{ html()->form('DELETE', route('social-media.destroy', $socialMedia->id))->open() }}
                                        <button type="button" class="p-0 bg-transparent border-0 btn delete-btn"
                                            style="margin-top:-2px" title="Delete Social Media">
                                            <x-delete-button-icon />
                                        </button>
                                        {{ html()->form()->close() }}
                                    </li>
                                @endcan
                            </ul>
                        </td>
                    </tr>

                    {{-- ********************* --}}
                    @can('social-media.edit')
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editSocialMediaModal{{ $socialMedia->id }}" tabindex="-1"
                            aria-labelledby="editSocialMediaModalLabel{{ $socialMedia->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editSocialMediaModalLabel{{ $socialMedia->id }}">
                                            Edit Social Media
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        {{ html()->modelForm($socialMedia, 'PUT', route('social-media.update', $socialMedia->id))->acceptsFiles()->open() }}
                                        @include('backend.modules.socialMedia.partials._form')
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
                    @endcan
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
            <x-backend-pagination :collection="$socialMedias" />
        </span>
    </div>
@endsection

<x-activity-log-scripts />
