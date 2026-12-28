<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_bmis', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id'); // ကိုယ်ပိုင်အမှတ်
            $table->string('rank');        // အဆင့်
            $table->string('name');        // အမည်
            $table->string('department');  // ဌာန
            $table->integer('age');        // အသက်
            $table->decimal('weight', 5, 2); // ကိုယ်အလေးချိန် (KG)
            $table->integer('height_feet');  // အရပ် (ပေ)
            $table->integer('height_inches')->default(0); // အရပ် (လက်မ)
            $table->decimal('bmi', 5, 2);    // BMI
            $table->text('remark')->nullable(); // မှတ်ချက်
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_bmis');
    }
};