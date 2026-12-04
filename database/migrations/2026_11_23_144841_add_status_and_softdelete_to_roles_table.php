<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->unsignedTinyInteger('status')->nullable()->index()->after('guard_name');
            $table->unsignedBigInteger('created_by')->nullable()->index()->after('status');
            $table->unsignedBigInteger('updated_by')->nullable()->index()->after('created_by');
            $table->unsignedBigInteger('deleted_by')->nullable()->index()->after('updated_by');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'created_by', 'updated_by', 'deleted_by']);
            $table->dropSoftDeletes();
        });
    }
};
