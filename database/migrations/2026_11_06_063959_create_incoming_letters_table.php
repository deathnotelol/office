<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_letters', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no')->unique(); // မှတ်ပုံတင်အမှတ်
            $table->date('received_date');                // ရရှိသည့်ရက်စွဲ
            $table->time('received_time');                // အချိန်
            $table->string('letter_no');                  // စာမှတ်
            $table->date('letter_date');                  // ရက်စွဲ
            $table->string('security_level');             // လိုခြုံမှုအဆင့်အတန်း
            $table->string('priority_level');             // ဦးစားပေးအဆင့်အတန်း
            $table->text('subject');                      // အကြောင်းအရာ
            $table->string('file_path')->nullable();      // တင်မည့် File
            $table->string('file_password')->nullable();  // Password (Optional)
            $table->string('sender_type');                // ပေးပို့သူ (ဝန်ကြီးဌာန / ဌာနတွင်း / အခြား)
            $table->string('sender_department');          // ပေးပို့သောဌာနကြီးဌာန
            $table->date('sender_date');                  // ပေးပို့သောရက်စွဲ
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_letters');
    }
};
