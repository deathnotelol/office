<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outgoing_letters', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no')->unique(); // ထွက်စာမှတ်ပုံတင်အမှတ်
            $table->date('sent_date');                   // ပေးပို့သည့်ရက်စွဲ
            $table->time('sent_time');                   // ပေးပို့သည့်အချိန်
            $table->string('letter_no');                 // စာမှတ်
            $table->date('letter_date');                 // စာရက်စွဲ
            $table->string('security_level');            // လုံခြုံမှုအဆင့်
            $table->string('priority_level');            // ဦးစားပေးအဆင့်
            $table->text('subject');                     // အကြောင်းအရာ
            $table->string('file_path');                 // ဖိုင်လမ်းကြောင်း
            $table->string('file_password')->nullable(); // ဖိုင်စကားဝှက်
            
            // ထွက်စာအတွက် အဓိက အပြောင်းအလဲများ
            $table->unsignedBigInteger('from_dept_id');  // စာထုတ်ပေးသည့်ဌာန (Department ID)
            $table->string('receiver_type');             // လက်ခံသူအမျိုးအစား (ဝန်ကြီးဌာန/ဌာနတွင်း/အခြား)
            $table->string('receiver_department');       // လက်ခံသူအမည်/ဌာန
            $table->string('sending_method');            // ပေးပို့သည့်နည်းလမ်း
            $table->string('remarks')->nullable();       // မှတ်ချက် (လိုအပ်ပါက သုံးရန်)
            
            $table->timestamps();

            // Foreign key (departments table ရှိလျှင်)
            $table->foreign('from_dept_id')->references('id')->on('departments')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outgoing_letters');
    }
};