<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sd_clicks', function (Blueprint $t) {
            $t->id();
            $t->uuid('clid')->index();                  // click id first-party
            $t->string('source', 64)->nullable()->index(); // sd_source/utm_source
            $t->string('utm_source', 64)->nullable()->index();
            $t->string('utm_medium', 64)->nullable()->index();
            $t->string('utm_campaign', 128)->nullable()->index();
            $t->text('full_url')->nullable();
            $t->string('ip', 64)->nullable();
            $t->string('user_agent', 512)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sd_clicks');
    }
};
