<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 20);
            $table->text('address');
            $table->string('email')->nullable();
            $table->string('theme');                 // one of the 9 contest themes
            $table->string('format', 50);            // Reel, Short Film, Documentary, Monologue, Memories
            $table->json('urls');                    // one or more public video links
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index('theme');
            $table->index('format');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
