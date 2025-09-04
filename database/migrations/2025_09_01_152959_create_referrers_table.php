<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('referrals', function (Blueprint $t) {
            $t->id();
            $t->uuid('clid')->nullable()->index();        // click-id first-party
            $t->string('source', 64)->nullable()->index();
            $t->string('sd_source', 64)->nullable()->index();
            $t->string('utm_source', 64)->nullable()->index();
            $t->string('utm_medium', 64)->nullable();
            $t->string('utm_campaign', 128)->nullable();
            $t->string('utm_term', 128)->nullable();
            $t->string('utm_content', 128)->nullable();
            $t->string('gclid', 128)->nullable();
            $t->string('fbclid', 128)->nullable();
            $t->string('ttclid', 128)->nullable();

            $t->text('referrer_url')->nullable();
            $t->string('referrer_host', 191)->nullable()->index();
            $t->string('landing_path', 191)->nullable();
            $t->string('ip', 64)->nullable();
            $t->string('user_agent', 512)->nullable();
            $t->text('full_url')->nullable();

            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('referrals');
    }
};
