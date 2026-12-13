<?php

namespace App\Exports;

use App\Models\Violation;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ViolationExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private int $number = 0;

    public function collection(): Enumerable
    {
        return Violation::with([
            'student.classroom',
            'category',
            'recorder',
        ])
        ->latest('incident_date')
        ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Kelas',
            'Kategori Pelanggaran',
            'Tanggal Kejadian',
            'Deskripsi',
            'Pencatat',
        ];
    }

    public function map($violation): array
    {
        return [
            ++$this->number,
            $violation->student->name ?? '-',
            $violation->student->classroom->name ?? '-',
            $violation->category->name ?? '-',
            $violation->incident_date,
            $violation->description ?? '-',
            $violation->recorder->name ?? '-',
        ];
    }
}
