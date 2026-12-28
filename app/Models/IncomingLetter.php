<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingLetter extends Model
{
    use HasFactory;

    protected $table = 'incoming_letters';

    protected $fillable = [
        'registration_no',
        'received_date',
        'received_time',
        'letter_no',
        'letter_date',
        'security_level',
        'priority_level',
        'subject',
        'file_path',
        'file_password',
        'sending_method',
        'sender_type',
        'sender_department',
        'sender_date',
        'letter_action_dept',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'letter_action_dept', 'id');
    }
}