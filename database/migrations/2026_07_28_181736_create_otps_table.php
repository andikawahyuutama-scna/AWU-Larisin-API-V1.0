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
        Schema::create('otps', function (Blueprint $table) {
            $table->id();
          
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('code', 6);

            $table->enum('type', [
                'register',
                'login',
                'forgot_password',
                'change_email'
            ]);

            $table->timestamp('expired_at');

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            /*
             * Index
             */

            $table->index('user_id');
            $table->index('code');
            $table->index('type');
            $table->index('expired_at');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
    }
};
