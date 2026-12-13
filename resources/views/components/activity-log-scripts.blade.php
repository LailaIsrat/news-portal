@once
    @push('scripts')
        <script @cspNonce>
            $(document).ready(function() {
                // Load activity log when the activity-log button is clicked.
                // Using delegated click on the button instead of Bootstrap's show.bs.modal
                // to avoid Bootstrap 5 / jQuery custom-event compatibility issues.
                $(document).on('click', '.activity-log-btn', function() {
                    var button = $(this);
                    var model = button.data('model');
                    var modelId = button.data('model-id');
                    var activityLogUrl = button.data('activity-log-url');
                    var contentDiv = $('#activityLogContent' + modelId);

                    // Show loading spinner
                    contentDiv.html(
                        '<div class="text-center">' +
                        '<div class="spinner-border text-primary" role="status">' +
                        '<span class="visually-hidden">Loading...</span>' +
                        '</div>' +
                        '</div>'
                    );

                    // Fetch activity log data
                    $.ajax({
                        url: activityLogUrl,
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if (response.success && response.activities && response.activities
                                .length > 0) {
                                var html = '<div class="timeline">';

                                $.each(response.activities, function(i, activity) {
                                    var badgeColor = 'info';
                                    if (activity.event === 'created') badgeColor =
                                    'success';
                                    else if (activity.event === 'deleted') badgeColor =
                                        'danger';

                                    html +=
                                    '<div class="mb-3 card"><div class="card-body">';
                                    html += '<div class="d-flex justify-content-between">';
                                    html += '<h6 class="mb-2 card-subtitle">' +
                                        '<i class="ri-user-line"></i> ' + (activity
                                            .causer || 'System') +
                                        ' <span class="badge bg-' + badgeColor + ' ms-2">' +
                                        activity.event + '</span>' +
                                        '</h6>';
                                    html += '<small class="text-muted">' + activity
                                        .created_at + '</small>';
                                    html += '</div>';
                                    html += '<p class="mb-2 card-text">' + (activity
                                        .description || '') + '</p>';

                                    if (activity.changes && activity.changes.length > 0) {
                                        html += '<div class="mt-2 table-responsive">' +
                                            '<table class="table table-sm table-bordered">' +
                                            '<thead class="table-light"><tr>' +
                                            '<th class="activitiy-log-thead">Field</th>' +
                                            '<th class="activitiy-log-thead">Old Value</th>' +
                                            '<th class="activitiy-log-thead">New Value</th>' +
                                            '</tr></thead><tbody>';

                                        $.each(activity.changes, function(j, change) {
                                            var oldValue = (change.old !== null &&
                                                    change.old !== 'N/A') ?
                                                change.old :
                                                '<em class="text-muted">-</em>';
                                            var newValue = (change.new !== null &&
                                                    change.new !== 'N/A') ?
                                                change.new :
                                                '<em class="text-muted">-</em>';

                                            html += '<tr>' +
                                                '<td><strong>' + change.field +
                                                '</strong></td>' +
                                                '<td>' + oldValue + '</td>' +
                                                '<td>' + newValue + '</td>' +
                                                '</tr>';
                                        });

                                        html += '</tbody></table></div>';
                                    }

                                    html += '</div></div>';
                                });

                                html += '</div>';
                                contentDiv.html(html);
                            } else {
                                contentDiv.html(
                                    '<div class="alert alert-info">No activity log found for this record.</div>'
                                    );
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = 'Failed to load activity log. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            contentDiv.html('<div class="alert alert-danger">' + errorMessage +
                                '</div>');
                            console.error('Activity log error [' + xhr.status + ']:', error, xhr
                                .responseText);
                        }
                    });
                });
            });
        </script>
    @endpush
@endonce
