<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'candidate_name',
        'position',
        'employee_id',
        'scheduled_at',
        'status',
        'notes',
        'decision',
        'rating',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    /**
     * Récupère l'employé qui mène l'entretien.
     */
public function employee()
{
    return $this->belongsTo(Employee::class, 'employee_id');
}

 
}
