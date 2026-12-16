<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The CRM audit_logs table predates the foundation audit schema and records the
 * event name in `action`. Foundation modules (roles-permissions) also record and
 * query it as `event`, so carry both columns.
 */
return new class() extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('audit_logs') || Schema::hasColumn('audit_logs', 'event')) {
            return;
        }

        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->string('event')->nullable()->index();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('audit_logs') && Schema::hasColumn('audit_logs', 'event')) {
            Schema::table('audit_logs', function (Blueprint $table): void {
                $table->dropIndex(['event']);
                $table->dropColumn('event');
            });
        }
    }
};
