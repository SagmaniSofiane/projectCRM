<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $table = 'jobs';
    protected $fillable = [
        'title',

        'is_active',
        'description',
        'department_id',
        'status',
        'vacancies'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
