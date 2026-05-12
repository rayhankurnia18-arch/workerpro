<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'full_name')) {
                $table->string('full_name')->nullable()->after('user_id');
            }

            if (!Schema::hasColumn('applications', 'phone')) {
                $table->string('phone')->nullable()->after('full_name');
            }

            if (!Schema::hasColumn('applications', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('applications', 'cv_file')) {
                $table->string('cv_file')->nullable()->after('salary');
            }

            if (!Schema::hasColumn('applications', 'certificate_file')) {
                $table->string('certificate_file')->nullable()->after('cv_file');
            }

            if (!Schema::hasColumn('applications', 'applied_at')) {
                $table->timestamp('applied_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $columns = [
                'full_name',
                'phone',
                'address',
                'cv_file',
                'certificate_file',
                'applied_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};