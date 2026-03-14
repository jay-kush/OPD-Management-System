<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prescription_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id');
            $table->string('drugs')->nullable();
            $table->string('reaction')->nullable();
            $table->string('intensity')->nullable();
            $table->string('duration')->nullable();
            $table->string('informed')->nullable();
            $table->string('complaints')->nullable();
            $table->string('illness')->nullable();
            $table->string('past_history')->nullable();
            $table->string('personal_history')->nullable();
            $table->string('family_history')->nullable();
            $table->string('disease')->nullable();
            $table->string('relationship')->nullable();
            $table->string('physical')->nullable();
            $table->string('systemic')->nullable();
            $table->string('investigation')->nullable();
            $table->string('clinical_notes')->nullable();
            $table->string('diagnosis')->nullable();
            $table->string('stage')->nullable();
            $table->string('type')->nullable();
            $table->string('diagnosis_notes')->nullable();
            $table->string('procedure')->nullable();
            $table->string('other_procedure')->nullable();
            $table->string('advised')->nullable();
            $table->string('examination')->nullable();
            $table->date('next_visit')->nullable();
            $table->longText('medicine_desc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_data');
    }
};
