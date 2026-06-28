<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserLocationAssignmentsTable extends Migration
{
    public function up()
    {
        Schema::create('user_location_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('county_id')->nullable();
            $table->unsignedBigInteger('sub_county_id')->nullable();
            $table->unsignedBigInteger('parish_id')->nullable();
            $table->unsignedBigInteger('village_id')->nullable();
            $table->string('role_scope');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('region_id')->references('id')->on('regions')->restrictOnDelete();
            $table->foreign('district_id')->references('id')->on('districts')->restrictOnDelete();
            $table->foreign('county_id')->references('id')->on('counties')->restrictOnDelete();
            $table->foreign('sub_county_id')->references('id')->on('sub_counties')->restrictOnDelete();
            $table->foreign('parish_id')->references('id')->on('parishes')->restrictOnDelete();
            $table->foreign('village_id')->references('id')->on('villages')->restrictOnDelete();
            $table->index('user_id');
            $table->index('role_scope');
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_location_assignments');
    }
}
