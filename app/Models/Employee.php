<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'address',
        'cin',
        'age',
        'phone',
        'position',
       "date_d'embauche"
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
