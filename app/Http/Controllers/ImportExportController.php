<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;
use League\Csv\Reader;

class ImportExportController extends Controller
{
   

    public function import(Request $request)
    { 
       $request->validate([
        'file' => ['required','file','mimes:csv,txt'],
    ]);

    $csv = Reader::createFromPath($request->file('file')->getRealPath(), 'r');
    $csv->setHeaderOffset(0); // use first row as header

    $errors = [];
    foreach ($csv as $i => $record) {
        try {
            Employee::create([
                'name'         => $record['name'],
                'email'        => $record['email'],
                'department_id'=> $record['department_id'],
                'salary'       => $record['salary'],
                'joining_date' => $record['joining_date'],
            ]);
        } catch (\Exception $e) {
            $errors[] = [
                'row' => $i + 1,
                'error' => $e->getMessage(),
                'values' => $record
            ];
        }
    }

    return back()->with('success', 'Import completed')
                 ->with('import_errors', $errors);
    }

    public function export(Request $request)
    {
        $filters = $request->only(['department_id', 'search']);

    $query = Employee::query();

    if (!empty($filters['department_id'])) {
        $query->where('department_id', $filters['department_id']);
    }

    if (!empty($filters['search'])) {
        $query->where(function($q) use ($filters) {
            $q->where('name', 'like', '%' . $filters['search'] . '%')
              ->orWhere('email', 'like', '%' . $filters['search'] . '%');
        });
    }

    $employees = $query->get();

    $response = new StreamedResponse(function() use ($employees) {
        $handle = fopen('php://output', 'w');
        // CSV Header
        fputcsv($handle, ['Name', 'Email', 'Department ID', 'Salary', 'Joining Date']);

        // Rows
        foreach ($employees as $emp) {
            fputcsv($handle, [
                $emp->name,
                $emp->email,
                $emp->department_id,
                $emp->salary,
                $emp->joining_date,
            ]);
        }

        fclose($handle);
    });

    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="employees_export.csv"');

    return $response;
    }
}
