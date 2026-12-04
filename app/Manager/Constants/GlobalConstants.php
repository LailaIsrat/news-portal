<?php

namespace App\Manager\Constants;

class GlobalConstants
{
    public const DEFAULT_CACHE_TIME = 60 * 60 * 24;

    public const DEFAULT_PAGINATION = 20;
    public const AXIOS_RESULT_LIMIT = 100;
    public const SEARCH_SUGGESTION_LIMIT = 8;
    public const SEARCH_DEFAULT_PAGINATION = 20;

    public const FRONTEND_PAGINATION_LIMIT = 100;

    public const FRONTEND_HEADER_CATEGORY_LIMIT = 4;
    public const FRONTEND_DEFAULT_LIMIT = 4;

    public const FRONTEND_DASHBOARD_LIMIT = 6;



    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 2;

    public const STATUS_COLOR_LIST = [
        self::STATUS_ACTIVE   => 'badge text-success-style text-uppercase pt-2',
        self::STATUS_INACTIVE => 'badge text-danger-style text-uppercase pt-2',
    ];
}
