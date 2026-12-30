<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'google_id')
            && Schema::hasColumn('users', 'google_access_token')
            && Schema::hasColumn('users', 'google_refresh_token')
            && Schema::hasColumn('users', 'google_token_expires_at')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->after('spreadsheet_url');
            }
            if (! Schema::hasColumn('users', 'google_access_token')) {
                $table->text('google_access_token')->nullable()->after('google_id');
            }
            if (! Schema::hasColumn('users', 'google_refresh_token')) {
                $table->text('google_refresh_token')->nullable()->after('google_access_token');
            }
            if (! Schema::hasColumn('users', 'google_token_expires_at')) {
                $table->timestamp('google_token_expires_at')->nullable()->after('google_refresh_token');
            }
        });
    }

    public function down(): void
    {
        // The storage migration owns these Google columns.
        // This compatibility migration must not remove them.
    }
};
