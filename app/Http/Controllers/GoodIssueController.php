<?php

namespace App\Http\Controllers;

use App\Models\GoodIssue;
use App\Models\GoodIssueItem;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class GoodIssueController extends Controller
{
    public function index(Request $request)
    {
        $query = GoodIssue::with('items')->latest();

        if ($request->filled('issue_number')) {
            $query->where('issue_number', $request->issue_number);
        }

        $issues = $query->paginate(20);
        $allIssueNumbers = GoodIssue::pluck('issue_number')->unique();

        return view('good-issue.index', compact('issues', 'allIssueNumbers'));
    }

    public function create()
    {
        $materials = Material::all();
        // Generate nomor otomatis seperti GR-YYYYMMDD-001
        $datePrefix = date('Ymd');
        $last = GoodIssue::where('issue_number', 'LIKE', "GI-{$datePrefix}-%")->latest()->first();
        $newNumber = $last ? str_pad((int) substr($last->issue_number, -3) + 1, 3, '0', STR_PAD_LEFT) : '001';
        $issueNumber = "GI-{$datePrefix}-{$newNumber}";

        return view('good-issue.create', compact('materials', 'issueNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'issue_number' => 'required|unique:good_issues,issue_number',
            'warehouse'    => 'required',
            'items'        => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $issue = GoodIssue::create($request->only([
                'issue_number', 'warehouse', 'vehicle_code', 'issue_date', 'notes'
            ]));

            foreach ($request->items as $item) {
                if (!empty($item['material_name'])) {
                    $issue->items()->create([
                        'material_name' => $item['material_name'],
                        'batch'         => $item['batch'] ?? '-',
                        'qty'           => (float)($item['qty'] ?? 0),
                        'location'      => $item['location'] ?? '-',
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('good-issue.index')->with('success', 'Good Issue saved successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $issue = GoodIssue::with('items')->findOrFail($id);
        return view('good-issue.show', compact('issue'));
    }

    public function destroy($id)
    {
        $issue = GoodIssue::findOrFail($id);
        $issue->items()->delete();
        $issue->delete();
        return back()->with('success', 'Deleted successfully.');
    }

    // PDF Logic (Sama dengan pola Good Receipt)
    public function previewPDF($id)
    {
        $issue = GoodIssue::with('items')->findOrFail($id);
        $pdf = Pdf::loadView('good-issue.pdf', compact('issue'));
        return $pdf->stream('GI-' . $issue->issue_number . '.pdf');
    }

    public function printPDF($id)
    {
        $issue = GoodIssue::with('items')->findOrFail($id);
        $pdf = Pdf::loadView('good-issue.pdf', compact('issue'));
        return $pdf->download('GI-' . $issue->issue_number . '.pdf');
    }
}