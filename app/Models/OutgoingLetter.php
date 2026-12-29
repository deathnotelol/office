<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutgoingLetter extends Model
{
    use HasFactory;

    protected $table = 'outgoing_letters';
    protected $casts = [
    'receiver_department' => 'array',
];

    protected $fillable = [
        'registration_no',
        'sent_date',
        'sent_time',
        'letter_no',
        'letter_date',
        'security_level',
        'priority_level',
        'subject',
        'file_path',
        'file_password',
        'from_dept_id',
        'receiver_type',
        'receiver_department',
        'sending_method',
        'remarks',
    ];

    // စာထုတ်ပေးသည့်ဌာန Relationship
    public function department()
    {
        return $this->belongsTo(Department::class, 'from_dept_id');
    }
}