<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpatiePermissionTables extends Migration
{
    public function up()
    {
        Schema::create('spatie_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('guard_name');
            $table->string('title')->nullable();
            $table->timestamps();
        });

        Schema::create('spatie_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('guard_name');
            $table->string('title')->nullable();
            $table->timestamps();
        });

        Schema::create('spatie_role_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['permission_id', 'role_id']);
            $table->foreign('permission_id')->references('id')->on('spatie_permissions')->cascadeOnDelete();
            $table->foreign('role_id')->references('id')->on('spatie_roles')->cascadeOnDelete();
        });

        Schema::create('spatie_model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('model_id');
            $table->string('model_type');
            $table->primary(['role_id', 'model_id', 'model_type']);
            $table->foreign('role_id')->references('id')->on('spatie_roles')->cascadeOnDelete();
            $table->index(['model_id', 'model_type']);
        });

        Schema::create('spatie_model_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('model_id');
            $table->string('model_type');
            $table->primary(['permission_id', 'model_id', 'model_type']);
            $table->foreign('permission_id')->references('id')->on('spatie_permissions')->cascadeOnDelete();
            $table->index(['model_id', 'model_type']);
        });

        Schema::create('spatie_personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spatie_personal_access_tokens');
        Schema::dropIfExists('spatie_model_has_permissions');
        Schema::dropIfExists('spatie_model_has_roles');
        Schema::dropIfExists('spatie_role_has_permissions');
        Schema::dropIfExists('spatie_permissions');
        Schema::dropIfExists('spatie_roles');
    }
}
