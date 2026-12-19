<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const INDEX_NAME = 'activity_log_subject_created_at_idx';

    public function up(): void
    {
        Schema::connection(config('activitylog.database_connection'))
            ->table(config('activitylog.table_name'), static function (Blueprint $table): void {
                $table->index(['subject_type', 'subject_id', 'created_at', 'id'], self::INDEX_NAME);
            });
    }

    public function down(): void
    {
        Schema::connection(config('activitylog.database_connection'))
            ->table(config('activitylog.table_name'), static function (Blueprint $table): void {
                $table->dropIndex(self::INDEX_NAME);
            });
    }
};
