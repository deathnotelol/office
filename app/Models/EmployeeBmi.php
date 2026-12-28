<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBmi extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'rank',
        'name',
        'department',
        'age',
        'weight',
        'height_feet',
        'height_inches',
        'height_cm',
        'bmi',
        'weight_diff',
        'remark'
    ];
}