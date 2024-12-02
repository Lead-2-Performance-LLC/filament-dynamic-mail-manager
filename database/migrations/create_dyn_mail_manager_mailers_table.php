<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dyn_mail_manager_mailers', function (Blueprint $table) {
            $table->id();
            $table->morphs('mailable');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('mailer');
            $table->jsonb('config');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dyn_mail_manager_mailers');
    }
};
