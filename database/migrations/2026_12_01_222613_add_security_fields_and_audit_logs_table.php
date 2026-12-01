<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('admin')->after('email');$table->string('phone')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('phone');$table->boolean('two_factor_enabled')->default(true)->after('is_active');
            $table->string('otp_code')->nullable()->after('two_factor_enabled');$table->timestamp('otp_expires_at')->nullable()->after('otp_code');
            $table->timestamp('last_login_at')->nullable()->after('otp_expires_at');$table->string('last_login_ip')->nullable()->after('last_login_at');
        });

        Schema::create('admin_audit_logs', function (Blueprint $table) {$table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();$table->string('email');
            $table->string('action'); // LOGIN_SUCCESS, OTP_SENT, LOGIN_FAILED, UNAUTHORIZED_EMAIL, LOGOUT, SETTINGS_UPDATED$table->string('status'); // SUCCESS, WARNING, BLOCKED
            $table->string('ip_address')->nullable();$table->text('user_agent')->nullable();
            $table->text('description')->nullable();$table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin_audit_logs');
        Schema::table('users', function (Blueprint $table) {$table->dropColumn([
                'role', 'phone', 'is_active', 'two_factor_enabled',
                'otp_code', 'otp_expires_at', 'last_login_at', 'last_login_ip'
            ]);
        });
    }
};