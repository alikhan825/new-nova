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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('referred_by')->nullable()->after('password');
            $table->string('referral_code')->nullable()->after('referred_by');
            $table->string('photo_url')->nullable()->after('referral_code');
            $table->boolean('uses_two_factor_auth')->default(false)->after('photo_url');
            $table->string('authy_id')->nullable()->after('uses_two_factor_auth');
            $table->string('country_code')->nullable()->after('authy_id');
            $table->string('phone')->nullable()->after('country_code');
            $table->string('two_factor_reset_code')->nullable()->after('phone');
            $table->unsignedBigInteger('current_team_id')->nullable()->after('two_factor_reset_code');
            $table->string('stripe_id')->nullable()->after('current_team_id');
            $table->string('current_billing_plan')->nullable()->after('stripe_id');
            $table->string('card_brand')->nullable()->after('current_billing_plan');
            $table->string('card_last_four', 4)->nullable()->after('card_brand');
            $table->string('card_country')->nullable()->after('card_last_four');
            $table->string('billing_address')->nullable()->after('card_country');
            $table->string('billing_address_line_2')->nullable()->after('billing_address');
            $table->string('billing_city')->nullable()->after('billing_address_line_2');
            $table->string('billing_state')->nullable()->after('billing_city');
            $table->string('billing_zip')->nullable()->after('billing_state');
            $table->string('billing_country')->nullable()->after('billing_zip');
            $table->string('vat_id')->nullable()->after('billing_country');
            $table->text('extra_billing_information')->nullable()->after('vat_id');
            $table->timestamp('trial_ends_at')->nullable()->after('extra_billing_information');
            $table->timestamp('last_read_announcements_at')->nullable()->after('trial_ends_at');
            $table->string('company_name')->nullable()->after('updated_at');
            $table->string('profession')->nullable()->after('company_name');
            $table->ipAddress('last_ip')->nullable()->after('profession');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'referred_by', 'referral_code', 'photo_url', 'uses_two_factor_auth', 'authy_id',
                'country_code', 'phone', 'two_factor_reset_code', 'current_team_id', 'stripe_id',
                'current_billing_plan', 'card_brand', 'card_last_four', 'card_country',
                'billing_address', 'billing_address_line_2', 'billing_city', 'billing_state',
                'billing_zip', 'billing_country', 'vat_id', 'extra_billing_information',
                'trial_ends_at', 'last_read_announcements_at', 'company_name', 'profession', 'last_ip'
            ]);
        });
    }
};
