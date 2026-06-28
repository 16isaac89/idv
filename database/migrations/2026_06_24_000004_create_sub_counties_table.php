<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubCountiesTable extends Migration
{
    public function up()
    {
        Schema::create('sub_counties', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('code', 20)->nullable();
            $table->unsignedBigInteger('county_id');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('county_id')->references('id')->on('counties')->restrictOnDelete();
            $table->index('name');
            $table->index('code');
            $table->index('county_id');
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sub_counties');
    }
}
