<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Violation;
use App\Exports\ViolationExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function getReportData(): array
    {
        return [
            'totalStudents' => Student::count(),

            'totalViolations' => Violation::count(),

            'lightViolations' => Violation::whereHas('category', function ($query) {
                $query->where('severity', 'ringan');
            })->count(),

            'mediumViolations' => Violation::whereHas('category', function ($query) {
                $query->where('severity', 'sedang');
            })->count(),

            'heavyViolations' => Violation::whereHas('category', function ($query) {
                $query->where('severity', 'berat');
            })->count(),

            'violations' => Violation::with([
                'student.classroom',
                'category',
                'recorder',
            ])->latest('incident_date')->get(),
        ];
    }

    public function index()
    {
        $data = $this->getReportData();

        $data['violations'] = Violation::with([
            'student.classroom',
            'category',
            'recorder',
        ])->latest('incident_date')->paginate(15);

        return view('reports.index', $data);
    }

    public function exportExcel()
    {
        return Excel::download(
            new ViolationExport,
            'laporan-sikap-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf()
    {
        $data = $this->getReportData();

        $pdf = Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-sikap-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}
