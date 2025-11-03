<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->integer('parent_id')->default('0');
            $table->string('type');
            $table->integer('branch_id')->default('0');
            $table->integer('cash_register_id')->default('0');
            $table->string('lang');
            $table->string('mode', 100)->default('light');
            $table->integer('plan_id')->nullable();
            $table->date('plan_expire_date')->nullable();
            $table->integer('is_active')->default('1');
            $table->float('storage_limit')->default(0);
            $table->integer('user_status')->default('0');
            $table->rememberToken();
            $table->timestamps();
            $table->datetime('last_login_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
