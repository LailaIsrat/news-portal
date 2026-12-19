@props(['model', 'modelId', 'modelName' => 'Record'])

@role('Super Admin')
    <button type="button" class="p-0 bg-transparent border-0 btn activity-log-btn" data-bs-toggle="modal"
        data-bs-target="#activityLogModal{{ $modelId }}" data-model="{{ $model }}"
        data-model-id="{{ $modelId }}" data-activity-log-url="{{ route('activity-logs.show', ['model' => $model, 'id' => $modelId]) }}"
        style="margin-top:-2px; cursor: pointer;" title="Activity Log">
        <i class="ri-history-line text-muted me-2"></i>
    </button>

    <!-- Activity Log Modal -->
    <div class="modal fade activity-log-modal" id="activityLogModal{{ $modelId }}" tabindex="-1"
        aria-labelledby="activityLogModalLabel{{ $modelId }}" aria-hidden="true" data-model="{{ $model }}"
        data-model-id="{{ $modelId }}">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="activityLogModalLabel{{ $modelId }}">
                        Activity Log - {{ $modelName }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    <div class="activity-log-container" id="activityLogContent{{ $modelId }}">
                        <div class="activity-log-content">
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endrole
