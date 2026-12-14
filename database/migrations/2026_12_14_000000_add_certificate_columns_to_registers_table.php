<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCertificateColumnsToRegistersTable extends Migration
{
    public function up()
    {
        Schema::table('registers', function (Blueprint $table) {
            $table->string('certificate_no', 50)->nullable()->after('register_cme_type');
            $table->timestamp('certificate_sent_at')->nullable()->after('certificate_no');
        });
    }

    public function down()
    {
        Schema::table('registers', function (Blueprint $table) {
            $table->dropColumn(['certificate_no', 'certificate_sent_at']);
        });
    }
}
