<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('email_template_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('email_type')->unique();
            $table->unsignedInteger('template_id')->nullable();
            $table->timestamps();

            $table->foreign('template_id')
                ->references('id')
                ->on('marketing_templates')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_template_mappings');
    }
};
