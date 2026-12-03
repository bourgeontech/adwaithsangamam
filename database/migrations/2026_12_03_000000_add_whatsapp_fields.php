<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWhatsappFields extends Migration
{
    public function up()
    {
        // All columns are nullable or defaulted, so existing inserts are unaffected.
        Schema::table('devotees', function (Blueprint $table) {
            $table->string('source', 20)->nullable();
            $table->string('wa_reg_no', 40)->nullable()->unique();
            $table->integer('head_count')->default(1);
            $table->char('pass_token', 32)->nullable()->unique();
            $table->timestamp('pass_sent_at')->nullable();
            $table->integer('pass_attempts')->default(0);
            $table->timestamp('pass_last_attempt_at')->nullable();
            $table->string('pass_last_error', 255)->nullable();
            $table->timestamp('wa_changed_at')->nullable();
            $table->tinyInteger('details_completed')->default(1);
        });

        Schema::create('app_state', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('devotees', function (Blueprint $table) {
            $table->dropUnique(['wa_reg_no']);
            $table->dropUnique(['pass_token']);
            $table->dropColumn([
                'source', 'wa_reg_no', 'head_count', 'pass_token', 'pass_sent_at',
                'pass_attempts', 'pass_last_attempt_at', 'pass_last_error',
                'wa_changed_at', 'details_completed',
            ]);
        });
        Schema::dropIfExists('app_state');
    }
}
