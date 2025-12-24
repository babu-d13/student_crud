<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('student', function (Blueprint $table) {
        $table->string('city', 225)->after('course');
    });
}

public function down()
{
    Schema::table('student', function (Blueprint $table) {
        $table->dropColumn('city');
    });
}

};
