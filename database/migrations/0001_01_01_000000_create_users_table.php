<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement()->comment('Surrogate primary key');
            $table->string('name', 100)->comment('Full display name');
            $table->string('email', 150)->unique()->comment('Login email; system-wide unique');
            $table->string('password_hash', 255)->comment('Bcrypt hash; never plain text');
            $table->tinyInteger('role')->unsigned()->default(1)->comment('1=author 2=manager 3=admin');
            $table->tinyInteger('is_active')->unsigned()->default(1)->comment('1=active 0=deactivated');
            $table->datetime('created_at')->useCurrent()->comment('Set once on INSERT');
            $table->datetime('modified_at')->nullable()->useCurrentOnUpdate()->comment('Auto-updated on every UPDATE');
            $table->unsignedInteger('created_by')->comment('Admin who created this user');
            $table->unsignedInteger('updated_by')->comment('Last user who modified this record');

            $table->index('role', 'idx_users_role');
            $table->index('is_active', 'idx_users_is_active');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
