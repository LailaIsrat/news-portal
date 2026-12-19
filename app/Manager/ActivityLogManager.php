<?php

namespace App\Manager;

use App\Models\Category;
use App\Models\User;
use BackedEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Models\Activity;

class ActivityLogManager
{
    /**
     * Get activity logs for a given model instance.
     *
     * @param Model $model
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public static function getActivityLogs(Model $model, int $perPage = 10): LengthAwarePaginator
    {
        return $model->activities()
            ->with('causer')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->through(static fn(Activity $activity): array => self::formatActivity($activity, $model));
    }

    /**
     * Format a single activity record for the activity history UI.
     *
     * @return array<string, mixed>
     */
    public static function formatActivity(Activity $activity, Model $model): array
    {
        return [
            'id' => $activity->id,
            'description' => self::formatDescription($activity->description, $activity->event, $model),
            'event' => $activity->event,
            'causer' => $activity->causer ? $activity->causer->name : 'System',
            'created_at' => $activity->created_at->format('M d, Y h:i A'),
            'formatted_time' => $activity->created_at->diffForHumans(),
            'changes' => self::formatChanges($activity->properties, $model),
        ];
    }

    /**
     * Format activity log changes for display.
     *
     * @param $properties
     * @param Model $model
     * @return array
     */
    public static function formatChanges($properties, Model $model): array
    {
        // if ($model instanceof BlogFaq) {
        //     return self::formatBlogFaqChanges($properties, $model);
        // }

        $changes = [];

        // Check for field-specific messages (parent-triggered updates)
        $fieldMessages = [];
        if (isset($properties['attributes']['_field_messages'])) {
            $fieldMessages = $properties['attributes']['_field_messages'];
        }

        // Check for parent deletion
        $parentDeleted = isset($properties['parent_deleted']) && $properties['parent_deleted'];

        if (isset($properties['attributes']) && isset($properties['old'])) {
            // Standard format for updates
            $attributes = $properties['attributes'];
            $old = $properties['old'];

            foreach ($attributes as $key => $value) {
                // Skip internal fields
                if ($key === '_field_messages' || $key === '_custom_message' || $key === '_was_initially_inactive') {
                    continue;
                }

                // Show change if value actually changed OR if there's a parent-triggered message for this field
                $hasFieldMessage = isset($fieldMessages[$key]);
                $valueChanged = isset($old[$key]) && $old[$key] != $value;

                if ($valueChanged || $hasFieldMessage) {
                    $newValue = self::formatValue($value, $key, $model);
                    $oldValue = isset($old[$key]) ? self::formatValue($old[$key], $key, $model) : 'N/A';

                    // Append field-specific custom message if exists
                    if ($hasFieldMessage) {
                        $newValue .= '<br><small class="text-muted fst-italic">' . htmlspecialchars($fieldMessages[$key]) . '</small>';
                    }

                    $changes[] = [
                        'field' => ucfirst(str_replace('_', ' ', $key)),
                        'old' => $oldValue,
                        'new' => $newValue,
                    ];
                }
            }
        } elseif ($parentDeleted) {
            // Special case: Parent deletion
            $customMessage = isset($properties['custom_message']) ? $properties['custom_message'] : null;
            if ($customMessage) {
                $changes[] = [
                    'field' => 'Reason',
                    'old' => null,
                    'new' => '<span class="text-danger">' . htmlspecialchars($customMessage) . '</span>',
                ];
            }
            if (isset($properties['parent_name'])) {
                $changes[] = [
                    'field' => 'Parent Name',
                    'old' => null,
                    'new' => htmlspecialchars($properties['parent_name']),
                ];
            }
        } elseif (isset($properties['attributes'])) {
            // Standard format for created events
            $ignoredFields = ['id', 'created_at', 'updated_at', 'deleted_at', 'product_id'];

            $attributes = $properties['attributes'];
            foreach ($attributes as $key => $value) {
                if (!in_array($key, $ignoredFields)) {
                    $changes[] = [
                        'field' => ucfirst(str_replace('_', ' ', $key)),
                        'old' => null,
                        'new' => self::formatValue($value, $key, $model),
                    ];
                }
            }
        } else {
            // Custom properties format (for manually logged activities)
            $ignoredFields = ['id', 'created_at', 'updated_at', 'deleted_at', 'module', 'action'];

            foreach ($properties as $key => $value) {
                if (!in_array($key, $ignoredFields) && !is_array($value)) {
                    // Check if it's an old/new pair
                    if (str_starts_with($key, 'old_')) {
                        $fieldName = str_replace('old_', '', $key);
                        $newKey = 'new_' . $fieldName;

                        if (isset($properties[$newKey])) {
                            $changes[] = [
                                'field' => ucfirst(str_replace('_', ' ', $fieldName)),
                                'old' => self::formatValue($value, $fieldName, $model),
                                'new' => self::formatValue($properties[$newKey], $fieldName, $model),
                            ];
                        }
                    } elseif (!str_starts_with($key, 'new_')) {
                        // Single value (new addition)
                        $changes[] = [
                            'field' => ucfirst(str_replace('_', ' ', $key)),
                            'old' => null,
                            'new' => self::formatValue($value, $key, $model),
                        ];
                    }
                }
            }
        }

        return $changes;
    }

    // private static function formatBlogFaqChanges($properties, BlogFaq $model): array
    // {
    //     $changes = [];
    //     $fieldOrder = [
    //         'question' => 'Question',
    //         'answer' => 'Answer',
    //         'sort_order' => 'Sort order',
    //         'created_by' => 'Created by',
    //         'updated_by' => 'Updated by',
    //     ];

    //     $attributes = $properties['attributes'] ?? [];
    //     $old = $properties['old'] ?? null;

    //     foreach ($fieldOrder as $key => $label) {
    //         if (!array_key_exists($key, $attributes)) {
    //             continue;
    //         }

    //         if (is_array($old) && array_key_exists($key, $old) && $old[$key] == $attributes[$key]) {
    //             continue;
    //         }

    //         $changes[] = [
    //             'field' => $label,
    //             'old' => is_array($old) && array_key_exists($key, $old)
    //                 ? self::formatValue($old[$key], $key, $model)
    //                 : null,
    //             'new' => self::formatValue($attributes[$key], $key, $model),
    //         ];
    //     }

    //     return $changes;
    // }

    /**
     * Format value for display.
     *
     * @param string $fieldName
     * @param Model $model
     * @return string
     */
    private static function formatValue($value, string $fieldName = '', Model $model = null): string
    {
        if (is_null($value)) {
            return 'N/A';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        // Format date fields
        if (in_array($fieldName, ['updated_at', 'created_at', 'deleted_at']) && $value) {
            try {
                return Carbon::parse($value)->format('M d, Y h:i A');
            } catch (\Exception $e) {
                return (string) $value;
            }
        }

        if ($fieldName === 'icon_type' && $model) {
            $modelClass = get_class($model);
            if (defined("{$modelClass}::ICON_TYPE_LIST")) {
                $iconTypeList = constant("{$modelClass}::ICON_TYPE_LIST");
                if (isset($iconTypeList[$value])) {
                    return $iconTypeList[$value];
                }
            }
            return (string) $value;
        }
        // Format price fields
        // if (in_array($fieldName, ['price', 'new_price', 'old_price', 'amount']) && is_numeric($value)) {
        //     return '$' . number_format($value, 2);
        // }

        // if (in_array($fieldName, ['rating']) && is_numeric($value)) {
        //     return number_format($value);
        // }


        // Format status field using the enum cast defined on the model.
        if (in_array($fieldName, ['status', 'new_status', 'old_status'], true)) {
            $statusEnum = $model?->getCasts()['status'] ?? null;

            if (is_string($statusEnum) && enum_exists($statusEnum) && is_subclass_of($statusEnum, BackedEnum::class)) {
                $status = $statusEnum::tryFrom($value);

                if ($status && method_exists($status, 'label')) {
                    return $status->label();
                }
            }

            return (string) $value;
        }

        // Format type field
        // if ($fieldName === 'type' && $model) {
        //     $modelClass = get_class($model);
        //     if (defined("{$modelClass}::TYPE_LIST")) {
        //         $typeList = constant("{$modelClass}::TYPE_LIST");
        //         return $typeList[$value] ?? (string) $value;
        //     }
        // }

        // Format is_checkbox field
        // if ($fieldName === 'is_checkbox' && $model) {
        //     $modelClass = get_class($model);
        //     if (defined("{$modelClass}::IS_CHECKBOX_LIST")) {
        //         $isCheckboxList = constant("{$modelClass}::IS_CHECKBOX_LIST");
        //         return $isCheckboxList[$value] ?? (string) $value;
        //     }
        // }

        // Format is show on homepage field
        // if ($fieldName === 'is_show_on_homepage' && $model) {
        //     $modelClass = get_class($model);
        //     if (defined("{$modelClass}::IS_SHOW_ON_HOMEPAGE_LIST")) {
        //         $isShowOnHomepageList = constant("{$modelClass}::IS_SHOW_ON_HOMEPAGE_LIST");
        //         return $isShowOnHomepageList[$value] ?? (string) $value;
        //     }
        // }

        // Format image field
        if ($fieldName === 'image' && $model && $value) {
            $modelClass = get_class($model);
            $imagePath = '';

            // Check if it's an archived image path (stored in activity log)
            if (str_starts_with($value, 'activity-logs/')) {
                $imagePath = $value;
            } elseif (defined("{$modelClass}::IMAGE_PATH")) {
                // Regular image path
                $imagePath = constant("{$modelClass}::IMAGE_PATH") . $value;
            }

            if ($imagePath) {
                return '<img class="img-thumbnail" src="' . get_image($imagePath) . '" alt="' . ($model->slug ?? 'Image') . '" loading="lazy" decoding="async" style="max-width: 100px; max-height: 100px;" />';
            }
        }
        // Format category_id field
        // if ($fieldName === 'category_id' && $model && $value) {
        //     try {
        //         $category = Category::find($value);
        //         return $category ? $category->name : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }

        // if ($fieldName === 'blog_category_id' && $model && $value) {
        //     try {
        //         $category = BlogCategory::find($value);
        //         return $category ? $category->name : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }


        // Format parent_price_plan_id field
        // if ($fieldName === 'parent_price_plan_id' && $model && $value) {
        //     try {
        //         $pricePlan = PricePlan::find($value);
        //         return $pricePlan ? $pricePlan->name : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }
        // Format created_by field
        if ($fieldName === 'created_by' && $model && $value) {
            try {
                $user = User::find($value);
                return $user ? $user->name : (string) $value;
            } catch (\Exception $e) {
                return (string) $value;
            }
        }

        // Format updated_by field
        if ($fieldName === 'updated_by' && $model && $value) {
            try {
                $user = User::find($value);
                return $user ? $user->name : (string) $value;
            } catch (\Exception $e) {
                return (string) $value;
            }
        }

        // Format deleted_by field
        if ($fieldName === 'deleted_by' && $model && $value) {
            try {
                $user = User::find($value);
                return $user ? $user->name : (string) $value;
            } catch (\Exception $e) {
                return (string) $value;
            }
        }

        // Format user_id field
        if ($fieldName === 'user_id' && $model && $value) {
            try {
                $user = User::find($value);
                return $user ? $user->name : (string) $value;
            } catch (\Exception $e) {
                return (string) $value;
            }
        }

        // Format product_id field
        // if ($fieldName === 'product_id' && $model && $value) {
        //     try {
        //         $product = \App\Models\Product::find($value);
        //         return $product ? $product->name : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }

        // Format price_plan_id field
        // if ($fieldName === 'price_plan_id' && $value) {
        //     try {
        //         $pricePlan = PricePlan::find($value);
        //         return $pricePlan ? $pricePlan->name : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }

        // Format pricing_attribute_id field
        // if ($fieldName === 'pricing_attribute_id' && $value) {
        //     try {
        //         $pricingAttribute = PricingAttribute::find($value);
        //         return $pricingAttribute ? $pricingAttribute->name : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }

        // Format product_price_plane_id field
        // if ($fieldName === 'product_price_plane_id' && $value) {
        //     try {
        //         $plane = ProductPricePlane::find($value);
        //         return $plane ? ($plane->product_price_plan_name ?? 'Plan #' . $value) : (string) $value;
        //     } catch (\Exception $e) {
        //         return (string) $value;
        //     }
        // }

        // Format payment_method field
        // if ($fieldName === 'payment_method' && $value) {
        //     if (class_exists('App\Models\Order')) {
        //         $paymentMethods = \App\Models\Order::PAYMENT_METHOD_LIST;
        //         return $paymentMethods[$value] ?? ucfirst($value);
        //     }
        //     return ucfirst($value);
        // }

        return (string) $value;
    }

    /**
     * Get event badge color based on event type.
     *
     * @param string $event
     * @return string
     */
    public static function getEventBadgeColor(string $event): string
    {
        return match ($event) {
            'created' => 'success',
            'updated' => 'info',
            'deleted' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get activity logs with nested relationships for a given model instance.
     * This method fetches activities from the main model and its related models.
     *
     * @param Model $model
     * @param array $relationships Array of relationship method names to include activities from
     * @return Collection
     */
    public static function getActivityLogsWithRelationships(Model $model, array $relationships = []): Collection
    {
        // Get main model activities
        $mainActivities = $model->activities()
            ->with('causer')
            ->orderBy('created_at', 'desc')
            ->get();

        // Collect all activities
        $allActivities = collect([$mainActivities]);

        // Get activities from related models
        foreach ($relationships as $relationship) {
            if (method_exists($model, $relationship)) {
                $relatedModels = $model->$relationship;

                // Handle single model or collection
                if ($relatedModels instanceof Collection) {
                    foreach ($relatedModels as $relatedModel) {
                        $activities = $relatedModel->activities()
                            ->with('causer')
                            ->get();
                        $allActivities->push($activities);
                    }
                } elseif ($relatedModels instanceof Model) {
                    $activities = $relatedModels->activities()
                        ->with('causer')
                        ->get();
                    $allActivities->push($activities);
                }
            }
        }

        // Flatten and sort all activities
        $sortedActivities = $allActivities
            ->flatten()
            ->sortByDesc('created_at')
            ->values();

        // Format activities
        return $sortedActivities->map(function ($activity) {
            return [
                'id' => $activity->id,
                'description' => self::formatDescription($activity->description, $activity->event, $activity->subject),
                'event' => $activity->event,
                'causer' => $activity->causer ? $activity->causer->name : 'System',
                'properties' => $activity->properties,
                'created_at' => $activity->created_at->format('M d, Y h:i A'),
                'formatted_time' => $activity->created_at->diffForHumans(),
                'changes' => self::formatChanges($activity->properties, $activity->subject),
            ];
        });
    }

    /**
     * Get nested relationship activities recursively.
     * Useful for deeply nested relationships like Product -> ProductPricePlane -> ProductPricePlaneDetail
     *
     * @param Model $model
     * @param array $nestedRelationships Array with relationship structure
     * @return Collection
     */
    public static function getNestedActivityLogs(Model $model, array $nestedRelationships = []): Collection
    {
        // Get main model activities
        $allActivities = $model->activities()
            ->with('causer')
            ->get();

        // Process nested relationships
        foreach ($nestedRelationships as $relationship => $childRelationships) {
            if (method_exists($model, $relationship)) {
                $relatedModels = $model->$relationship;

                // Handle collection or single model
                if ($relatedModels instanceof Collection) {
                    foreach ($relatedModels as $relatedModel) {
                        // Get this level's activities
                        $levelActivities = $relatedModel->activities()->with('causer')->get();
                        $allActivities = $allActivities->merge($levelActivities);

                        // Recursively get child activities
                        if (is_array($childRelationships) && !empty($childRelationships)) {
                            $childActivities = self::getNestedActivityLogsRecursive($relatedModel, $childRelationships);
                            $allActivities = $allActivities->merge($childActivities);
                        }
                    }
                } elseif ($relatedModels) {
                    $levelActivities = $relatedModels->activities()->with('causer')->get();
                    $allActivities = $allActivities->merge($levelActivities);

                    if (is_array($childRelationships) && !empty($childRelationships)) {
                        $childActivities = self::getNestedActivityLogsRecursive($relatedModels, $childRelationships);
                        $allActivities = $allActivities->merge($childActivities);
                    }
                }
            }
        }

        // Sort and format
        return $allActivities
            ->sortByDesc('created_at')
            ->values()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'description' => self::formatDescription($activity->description, $activity->event, $activity->subject),
                    'event' => $activity->event,
                    'causer' => $activity->causer ? $activity->causer->name : 'System',
                    'properties' => $activity->properties,
                    'created_at' => $activity->created_at->format('M d, Y h:i A'),
                    'formatted_time' => $activity->created_at->diffForHumans(),
                    'changes' => self::formatChanges($activity->properties, $activity->subject),
                ];
            });
    }

    private static function formatDescription(?string $description, ?string $event, ?Model $subject): ?string
    {
        if ($subject instanceof BlogFaq && $event) {
            return "Blog Faq details {$event}";
        }

        return $description;
    }

    /**
     * Helper method for recursive activity fetching
     *
     * @param Model $model
     * @param array $relationships
     * @return Collection
     */
    private static function getNestedActivityLogsRecursive(Model $model, array $relationships): Collection
    {
        $allActivities = collect();

        foreach ($relationships as $key => $value) {
            // Handle both indexed ['relationship'] and associative ['relationship' => [children]]
            if (is_int($key)) {
                $relationship      = $value;
                $childRelationships = [];
            } else {
                $relationship      = $key;
                $childRelationships = is_array($value) ? $value : [];
            }

            if (method_exists($model, $relationship)) {
                $relatedModels = $model->$relationship;

                if ($relatedModels instanceof Collection) {
                    foreach ($relatedModels as $relatedModel) {
                        $levelActivities = $relatedModel->activities()->with('causer')->get();
                        $allActivities = $allActivities->merge($levelActivities);

                        if (!empty($childRelationships)) {
                            $childActivities = self::getNestedActivityLogsRecursive($relatedModel, $childRelationships);
                            $allActivities = $allActivities->merge($childActivities);
                        }
                    }
                } elseif ($relatedModels) {
                    $levelActivities = $relatedModels->activities()->with('causer')->get();
                    $allActivities = $allActivities->merge($levelActivities);

                    if (!empty($childRelationships)) {
                        $childActivities = self::getNestedActivityLogsRecursive($relatedModels, $childRelationships);
                        $allActivities = $allActivities->merge($childActivities);
                    }
                }
            }
        }

        return $allActivities;
    }
}
