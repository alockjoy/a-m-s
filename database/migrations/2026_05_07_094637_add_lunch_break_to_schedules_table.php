<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLunchBreakToSchedulesTable extends Migration
{
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {

            $table->integer('lunch_break')
                  ->default(1)
                  ->after('time_out');

        });
    }

    public function down()
    {
        Schema::table('schedules', function (Blueprint $table) {

            $table->dropColumn('lunch_break');

        });
    }
}