<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0144_record', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no');
            $table->string('table_code');
            $table->string('course_name');
            $table->decimal('bill_total', 12, 2)->default(0);
            $table->date('due_on')->nullable();
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0144_record');
    }
};
