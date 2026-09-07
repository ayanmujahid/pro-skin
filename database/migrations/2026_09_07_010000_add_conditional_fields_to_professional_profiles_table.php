<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('professional_profiles', function (Blueprint $table) {
            $table->string('license_type')->nullable()->after('professional_type');
            $table->string('staff_professional_name')->nullable()->after('business_name');
            $table->text('school_address')->nullable()->after('school_name');
            $table->text('other_profession')->nullable()->after('student_id_upload');
        });
    }

    public function down(): void
    {
        Schema::table('professional_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'license_type',
                'staff_professional_name',
                'school_address',
                'other_profession',
            ]);
        });
    }
};