<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement()->comment('Surrogate primary key');
            $table->unsignedInteger('user_id')->comment('Author users.id; no FK');
            $table->string('title', 255)->comment('Post title; indexed for sort/search');
            $table->string('body', 5000)->comment('Post content; capped to bound row size');
            $table->tinyInteger('status')->unsigned()->default(1)->comment('1=pending 2=approved 3=rejected');
            $table->unsignedInteger('approved_by')->nullable()->comment('users.id of approver; NULL until approved');
            $table->string('rejected_reason', 1000)->nullable()->comment('Required when status=3 (rejected)');
            $table->tinyInteger('is_deleted')->unsigned()->default(0)->comment('Soft delete; filter all queries on this');
            $table->datetime('created_at')->useCurrent()->comment('Set once on INSERT');
            $table->datetime('modified_at')->nullable()->useCurrentOnUpdate()->comment('Auto-updated on every UPDATE');
            $table->unsignedInteger('created_by')->comment('users.id of post author');
            $table->unsignedInteger('updated_by')->comment('Last user who modified this row');

            $table->index('user_id', 'idx_posts_user_id');
            $table->index('title', 'idx_posts_title');
            $table->index('status', 'idx_posts_status');
            $table->index('approved_by', 'idx_posts_approved_by');
            $table->index('is_deleted', 'idx_posts_is_deleted');
            $table->index('created_at', 'idx_posts_created_at');
            $table->index(['user_id', 'status'], 'idx_posts_user_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
