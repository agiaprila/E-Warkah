<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {

            // hapus kolom lama
            $table->dropColumn(['title_number','village','section']);

            // tambah kolom baru
            $table->string('borrower_unit')->after('id');
            $table->string('borrower_name')->after('borrower_unit');
            $table->string('applicant_name')->after('borrower_name');
            $table->string('right_holder_name')->after('applicant_name');
            $table->string('right_number')->after('right_holder_name');

            $table->date('borrow_date')->after('right_number');

            $table->foreignId('village_id')
                  ->after('borrow_date')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->date('return_date')->nullable()->after('village_id');

        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {

            $table->dropColumn([
                'borrower_unit',
                'borrower_name',
                'applicant_name',
                'right_holder_name',
                'right_number',
                'borrow_date',
                'village_id',
                'return_date'
            ]);

            $table->string('title_number');
            $table->string('village');
            $table->string('section');
        });
    }
};
