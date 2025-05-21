<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendancesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $attendances;

    public function __construct($attendances)
    {
        $this->attendances = $attendances;
    }

    public function collection()
    {
        return $this->attendances;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nom de l\'employé',
            'Département',
            'Date',
            'Statut',
            'Note'
        ];
    }

    public function map($attendance): array
    {
        // Convertir le statut en texte français
        $statusText = [
            'present' => 'Présent',
            'absent' => 'Absent',
            'late' => 'En retard',
            'half_day' => 'Demi-journée'
        ][$attendance->status] ?? $attendance->status;

        return [
            $attendance->id,
            $attendance->employee->nom,
            $attendance->employee->department->name,
            \Carbon\Carbon::parse($attendance->date)->format('d/m/Y'),
            $statusText,
            $attendance->note ?? '-'
        ];
    }
}
