<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('type', 10)->default('contact')->after('id')->index(); // apply | contact
            $table->string('theme')->nullable()->after('email');
            $table->string('format', 50)->nullable()->after('theme');
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['type', 'theme', 'format']);
        });
    }
};
