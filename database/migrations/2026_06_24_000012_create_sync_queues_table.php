<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSyncQueuesTable extends Migration
{
    public function up()
    {
        Schema::create('sync_queues', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->unsignedBigInteger('user_id');
            $table->string('device_id');
            $table->enum('action', ['create', 'update', 'delete']);
            $table->string('record_type');
            $table->uuid('record_uuid');
            $table->json('payload')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->index('user_id');
            $table->index('device_id');
            $table->index('status');
            $table->index('record_type');
            $table->index('record_uuid');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sync_queues');
    }
}
