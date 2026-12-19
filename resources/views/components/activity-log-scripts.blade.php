@once
    @push('scripts')
        <script @cspNonce>
            $(function() {
                function renderPagination(pagination) {
                    if (!pagination || pagination.last_page <= 1 || !pagination.links || pagination.links.length < 2) {
                        return '';
                    }

                    var html = '<nav aria-label="Activity history pages"><ul class="pagination pagination-sm justify-content-center mb-0">';

                    $.each(pagination.links, function(index, link) {
                        var page = null;
                        if (link.url) {
                            page = new URL(link.url, window.location.origin).searchParams.get('page');
                        }

                        var itemClass = 'page-item';
                        if (link.active) itemClass += ' active';
                        if (!link.url) itemClass += ' disabled';

                        var label = $('<span>').text(link.label).html();
                        html += '<li class="' + itemClass + '">' +
                            '<button type="button" class="page-link activity-log-page" data-page="' +
                            (page || '') + '" ' + (!page ? 'disabled' : '') + '>' + label + '</button>' +
                            '</li>';
                    });

                    return html + '</ul></nav>';
                }

                function renderActivities(response) {
                    if (!response.activities || response.activities.length === 0) {
                        return '<div class="alert alert-light border mb-0">No activity history is available.</div>';
                    }

                    var html = '<div class="timeline">';

                    $.each(response.activities, function(index, activity) {
                        var badgeColor = activity.event === 'created' ? 'success' :
                            (activity.event === 'deleted' ? 'danger' : 'info');

                        html += '<article class="card mb-3"><div class="card-body">' +
                            '<div class="d-flex flex-column flex-sm-row justify-content-between gap-2">' +
                            '<h6 class="mb-0"><i class="ri-user-line me-1"></i>' +
                            (activity.causer || 'System') +
                            '<span class="badge bg-' + badgeColor + ' ms-2">' + activity.event + '</span></h6>' +
                            '<time class="small text-muted">' + activity.created_at + '</time></div>' +
                            '<p class="mt-2 mb-0">' + (activity.description || '') + '</p>';

                        if (activity.changes && activity.changes.length > 0) {
                            html += '<div class="table-responsive mt-3"><table class="table table-sm table-bordered mb-0">' +
                                '<thead class="table-light"><tr><th>Field</th><th>Old value</th><th>New value</th></tr></thead><tbody>';

                            $.each(activity.changes, function(changeIndex, change) {
                                var oldValue = change.old && change.old !== 'N/A' ? change.old : '<span class="text-muted">—</span>';
                                var newValue = change.new && change.new !== 'N/A' ? change.new : '<span class="text-muted">—</span>';
                                html += '<tr><th scope="row">' + change.field + '</th><td>' + oldValue + '</td><td>' + newValue + '</td></tr>';
                            });

                            html += '</tbody></table></div>';
                        }

                        html += '</div></article>';
                    });

                    html += '</div>';

                    var pagination = response.pagination;
                    if (pagination) {
                        html += '<div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-3">' +
                            '<small class="text-muted">Showing ' + (pagination.from || 0) + '–' + (pagination.to || 0) +
                            ' of ' + pagination.total + ' activities</small>' + renderPagination(pagination) + '</div>';
                    }

                    return html;
                }

                function loadActivityHistory(container, page) {
                    var content = container.find('.activity-log-content');
                    content.html('<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');

                    $.ajax({
                        url: container.data('activity-log-url'),
                        method: 'GET',
                        dataType: 'json',
                        data: { page: page || 1, per_page: 10 },
                        success: function(response) {
                            if (response.success) {
                                content.html(renderActivities(response));
                            } else {
                                content.html('<div class="alert alert-danger mb-0">Unable to load activity history.</div>');
                            }
                        },
                        error: function(xhr, status, error) {
                            var message = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : 'Unable to load activity history.';
                            content.html('<div class="alert alert-danger mb-0">' + message + '</div>');
                            console.error('Activity log error [' + xhr.status + ']:', error, xhr.responseText);
                        }
                    });
                }

                $(document).on('click', '.activity-log-btn', function() {
                    var button = $(this);
                    var modalContent = $('#activityLogContent' + button.data('model-id')).closest('.activity-log-container');
                    modalContent.data('activity-log-url', button.data('activity-log-url'));
                    loadActivityHistory(modalContent, 1);
                });

                $(document).on('click', '.activity-log-page', function() {
                    var page = $(this).data('page');
                    if (!page) return;
                    loadActivityHistory($(this).closest('.activity-log-container'), page);
                });

                $('.activity-log-history').each(function() {
                    loadActivityHistory($(this), 1);
                });
            });
        </script>
    @endpush
@endonce
