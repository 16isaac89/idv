<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHouseholdsTable extends Migration
{
    public function up()
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('household_code')->unique();
            $table->unsignedBigInteger('region_id');
            $table->unsignedBigInteger('district_id');
            $table->unsignedBigInteger('county_id');
            $table->unsignedBigInteger('sub_county_id');
            $table->unsignedBigInteger('parish_id');
            $table->unsignedBigInteger('village_id');
            $table->string('household_head_name');
            $table->text('household_head_phone')->nullable();
            $table->string('household_head_phone_hash', 64)->nullable();
            $table->unsignedTinyInteger('household_size')->default(1);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('gps_accuracy', 10, 2)->nullable();
            $table->boolean('consent_captured')->default(false);
            $table->enum('consent_method', ['verbal', 'written', 'digital'])->nullable();
            $table->timestamp('consent_at')->nullable();
            $table->enum('water_source', ['borehole', 'protected_well', 'piped', 'pumped', 'other'])->nullable();
            $table->enum('energy_source', ['solar', 'firewood', 'electricity', 'biogas', 'other'])->nullable();
            $table->enum('land_tenure', ['customary', 'freehold', 'leasehold', 'renting'])->nullable();
            $table->enum('primary_income_activity', ['agriculture', 'trade', 'formal_employment', 'artisan', 'other'])->nullable();
            $table->json('secondary_income_activity')->nullable();
            $table->json('agriculture_crops')->nullable();
            $table->json('livestock_kept')->nullable();
            $table->boolean('fishing_activity')->default(false);
            $table->unsignedTinyInteger('meals_per_day')->nullable();
            $table->json('vulnerability_indicators')->nullable();
            $table->json('asset_ownership')->nullable();
            $table->enum('status', ['draft', 'synced', 'under_review', 'flagged', 'correction_required', 'approved', 'rejected'])->default('draft');
            $table->enum('sync_status', ['pending', 'synced', 'conflict'])->default('pending');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('flagged_reason')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->string('device_id')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('region_id')->references('id')->on('regions')->restrictOnDelete();
            $table->foreign('district_id')->references('id')->on('districts')->restrictOnDelete();
            $table->foreign('county_id')->references('id')->on('counties')->restrictOnDelete();
            $table->foreign('sub_county_id')->references('id')->on('sub_counties')->restrictOnDelete();
            $table->foreign('parish_id')->references('id')->on('parishes')->restrictOnDelete();
            $table->foreign('village_id')->references('id')->on('villages')->restrictOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->setNullOnDelete();
            $table->foreign('reviewed_by')->references('id')->on('users')->setNullOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->setNullOnDelete();
            $table->index('region_id');
            $table->index('district_id');
            $table->index('county_id');
            $table->index('sub_county_id');
            $table->index('parish_id');
            $table->index('village_id');
            $table->index('status');
            $table->index('sync_status');
            $table->index('created_by');
            $table->index('device_id');
            $table->index('household_head_phone_hash');
        });
    }

    public function down()
    {
        Schema::dropIfExists('households');
    }
}
