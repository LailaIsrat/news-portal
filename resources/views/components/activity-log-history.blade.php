@props(['model', 'modelId', 'modelName' => 'Record'])

@role('Super Admin')
    <section class="card mt-4 activity-log-container activity-log-history"
        data-activity-log-url="{{ route('activity-logs.show', ['model' => $model, 'id' => $modelId]) }}">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="ri-history-line theme-color" aria-hidden="true"></i>
            <h2 class="h5 mb-0">Activity history</h2>
            <span class="text-muted ms-auto">{{ $modelName }}</span>
        </div>
        <div class="card-body">
            <div class="activity-log-content">
                <div class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                        <span class="visually-hidden">Loading activity history...</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endrole
