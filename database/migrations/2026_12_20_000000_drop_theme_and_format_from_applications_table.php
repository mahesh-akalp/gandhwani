<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropIndex(['theme']);
            $table->dropIndex(['format']);
            $table->dropColumn(['theme', 'format']);
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('theme')->nullable()->index()->after('email');
            $table->string('format', 50)->nullable()->index()->after('theme');
        });
    }
};
