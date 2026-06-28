<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHouseholdStatusLogsTable extends Migration
{
    public function up()
    {
        Schema::create('household_status_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_id');
            $table->string('from_status');
            $table->string('to_status');
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('household_id')->references('id')->on('households')->cascadeOnDelete();
            $table->foreign('changed_by')->references('id')->on('users')->setNullOnDelete();
            $table->index('household_id');
            $table->index('changed_by');
        });
    }

    public function down()
    {
        Schema::dropIfExists('household_status_logs');
    }
}
