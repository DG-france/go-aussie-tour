<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** What goaussietours.com shows on its tour cards and tour pages (booked / review numbers, route map) and its FAQ groups. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->unsignedSmallInteger('booked_month')->nullable();
            $t->unsignedSmallInteger('booked_total')->nullable();
            $t->string('map_image')->nullable();
        });
        Schema::table('faqs', function (Blueprint $t) {
            $t->string('topic', 60)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['booked_month', 'booked_total', 'map_image']));
        Schema::table('faqs', fn (Blueprint $t) => $t->dropColumn('topic'));
    }
};
