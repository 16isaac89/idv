<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndividualsTable extends Migration
{
    public function up()
    {
        Schema::create('individuals', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('household_id');
            $table->string('full_name');
            $table->text('nin')->nullable();
            $table->string('nin_hash', 64)->nullable();
            $table->text('phone_number')->nullable();
            $table->enum('sex', ['male', 'female']);
            $table->unsignedTinyInteger('age')->default(0);
            $table->enum('age_group', ['child', 'teen', 'youth', 'adult', 'elderly'])->default('child');
            $table->enum('age_band', ['0_11', '12_17', '18_30', '31_45', '46_69', '70_100'])->default('0_11');
            $table->enum('relationship_to_head', ['head', 'spouse', 'child', 'parent', 'sibling', 'other']);
            $table->enum('education_level', ['none', 'dropout', 'primary', 'secondary', 'university', 'masters', 'phd', 'doctorate'])->nullable();
            $table->enum('employment_status', ['employer', 'employee', 'unemployed', 'not_interested'])->nullable();
            $table->enum('body_health_status', ['abled', 'disabled', 'refugee', 'immigrant'])->nullable();
            $table->boolean('voter_status')->default(false);
            $table->enum('voter_category', ['new_voter', 'old_voter', 'not_eligible', 'unknown'])->default('unknown');
            $table->boolean('has_nin')->default(false);
            $table->boolean('is_refugee')->default(false);
            $table->boolean('is_immigrant')->default(false);
            $table->boolean('is_disabled')->default(false);
            $table->boolean('crime_in_family')->nullable();
            $table->unsignedTinyInteger('crime_rate_scale')->nullable();
            $table->unsignedTinyInteger('crime_age')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('device_id')->nullable();
            $table->enum('sync_status', ['pending', 'synced', 'conflict'])->default('pending');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('household_id')->references('id')->on('households')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->setNullOnDelete();
            $table->index('household_id');
            $table->index('nin_hash');
            $table->index('sex');
            $table->index('age_group');
            $table->index('age_band');
            $table->index('relationship_to_head');
            $table->index('voter_status');
            $table->index('has_nin');
            $table->index('created_by');
            $table->index('sync_status');
            $table->index('device_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('individuals');
    }
}
