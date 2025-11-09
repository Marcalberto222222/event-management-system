<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dateTime('registration_start')->nullable()->after('event_date');
            $table->dateTime('registration_end')->nullable()->after('registration_start');
            $table->dateTime('event_end_time')->nullable()->after('event_date');
        });
    }

    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['registration_start', 'registration_end', 'event_end_time']);
        });
    }
};