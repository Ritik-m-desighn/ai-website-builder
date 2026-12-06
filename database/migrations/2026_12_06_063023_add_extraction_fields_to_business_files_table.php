<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_files', function (Blueprint $table) {
            $table->longText('extracted_text')->nullable();
            $table->string('extraction_status')->default('pending');
            $table->text('extraction_error')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('business_files', function (Blueprint $table) {
            $table->dropColumn([
                'extracted_text',
                'extraction_status',
                'extraction_error',
            ]);
        });
    }
};