<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('users')) return;

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) $table->string('phone')->nullable()->after('email');
            if (! Schema::hasColumn('users', 'city')) $table->string('city')->default('Jakarta, Indonesia')->after('phone');
            if (! Schema::hasColumn('users', 'bio')) $table->string('bio')->default('Profesional muda yang antusias dalam pengembangan keterampilan digital.')->after('city');
            if (! Schema::hasColumn('users', 'skills')) $table->json('skills')->nullable()->after('bio');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) return;

        Schema::table('users', function (Blueprint $table) {
            foreach (['phone', 'city', 'bio', 'skills'] as $column) {
                if (Schema::hasColumn('users', $column)) $table->dropColumn($column);
            }
        });
    }
};
