<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_logs', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement()->comment('Surrogate primary key');
            $table->unsignedInteger('post_id')->comment('posts.id being acted on; no FK');
            $table->unsignedInteger('actor_id')->comment('users.id who triggered this action');
            $table->tinyInteger('action')->unsigned()->comment('1=created 2=approved 3=rejected 4=deleted');
            $table->string('remarks', 1000)->nullable()->comment('Context snapshot e.g. rejection reason');
            $table->datetime('created_at')->useCurrent()->comment('Immutable; set once on INSERT');
            $table->unsignedInteger('created_by')->comment('Same as actor_id; uniform audit convention');
            $table->unsignedInteger('updated_by')->comment('Set to actor_id on insert; row never updated');

            $table->index('post_id', 'idx_logs_post_id');
            $table->index('actor_id', 'idx_logs_actor_id');
            $table->index('action', 'idx_logs_action');
            $table->index('created_at', 'idx_logs_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_logs');
    }
};
