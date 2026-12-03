<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Tender;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TenderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $tenders = Tender::orderBy('sort_order')->latest()->paginate(20);
        return view('admin.tenders.index', compact('tenders'));
    }

    public function create()
    {
        return view('admin.tenders.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['document'] = $this->uploadDocument($request);

        Tender::create($data);

        return redirect()->route('dashboard.admin.tenders.index')->with('success', 'Tender created successfully.');
    }

    public function show(Tender $tender)
    {
        return redirect()->route('dashboard.admin.tenders.edit', $tender->id);
    }

    public function edit(Tender $tender)
    {
        return view('admin.tenders.edit', compact('tender'));
    }

    public function update(Request $request, Tender $tender)
    {
        $data = $this->validated($request);

        if ($request->hasFile('document')) {
            $this->deleteDocument($tender->document);
            $data['document'] = $this->uploadDocument($request);
        } elseif ($request->boolean('remove_document')) {
            $this->deleteDocument($tender->document);
            $data['document'] = null;
        }

        $tender->update($data);

        return redirect()->route('dashboard.admin.tenders.index')->with('success', 'Tender updated successfully.');
    }

    public function destroy(Tender $tender)
    {
        $this->deleteDocument($tender->document);
        $tender->delete();

        return back()->with('success', 'Tender deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'tender_no' => 'nullable|string|max:255',
            'category' => ['nullable', Rule::in(Tender::CATEGORIES)],
            'procurement_method' => ['nullable', Rule::in(Tender::METHODS)],
            'organization' => 'nullable|string|max:255',
            'project_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'eligibility' => 'nullable|string',
            'required_documents' => 'nullable|string',
            'estimated_value' => 'nullable|string|max:255',
            'tender_security' => 'nullable|string|max:255',
            'document_price' => 'nullable|string|max:255',
            'publish_date' => 'nullable|date',
            'pre_bid_meeting' => 'nullable|date',
            'submission_deadline' => 'nullable|date',
            'opening_date' => 'nullable|date',
            'submission_address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'document' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:20480',
            'sort_order' => 'nullable|integer',
        ]);

        unset($data['document']);
        $data['status'] = $request->boolean('status');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function uploadDocument(Request $request): ?string
    {
        if (!$request->hasFile('document')) {
            return null;
        }

        $file = $request->file('document');
        $name = 'tender_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/tenders'), $name);

        return $name;
    }

    private function deleteDocument(?string $document): void
    {
        if ($document && file_exists(public_path('uploads/tenders/' . $document))) {
            unlink(public_path('uploads/tenders/' . $document));
        }
    }
}
