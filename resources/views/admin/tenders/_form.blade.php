@php
    $tender = $tender ?? null;
    $dt = fn ($field) => old($field, $tender && $tender->$field ? $tender->$field->format('Y-m-d\TH:i') : '');
@endphp

<h5 class="mb-3 text-primary">Basic Information</h5>
<div class="row">
    <div class="col-md-8 form-group">
        <label>Tender Title <span class="text-danger">*</span></label>
        <input type="text" name="title" required class="form-control" value="{{ old('title', $tender->title ?? '') }}"
            placeholder="Procurement of Educational Materials for Rural Schools">
    </div>
    <div class="col-md-4 form-group">
        <label>Tender / Reference No</label>
        <input type="text" name="tender_no" class="form-control" value="{{ old('tender_no', $tender->tender_no ?? '') }}"
            placeholder="IPAO/PROC/2026/001">
    </div>
    <div class="col-md-4 form-group">
        <label>Category</label>
        <select name="category" class="form-control">
            <option value="">-- Select --</option>
            @foreach (\App\Tender::CATEGORIES as $item)
                <option value="{{ $item }}" @selected(old('category', $tender->category ?? '') === $item)>{{ $item }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 form-group">
        <label>Procurement Method</label>
        <select name="procurement_method" class="form-control">
            <option value="">-- Select --</option>
            @foreach (\App\Tender::METHODS as $item)
                <option value="{{ $item }}" @selected(old('procurement_method', $tender->procurement_method ?? '') === $item)>{{ $item }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 form-group">
        <label>Location / Delivery Place</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $tender->location ?? '') }}"
            placeholder="Dhaka, Bangladesh">
    </div>
    <div class="col-md-6 form-group">
        <label>Procuring Organization</label>
        <input type="text" name="organization" class="form-control"
            value="{{ old('organization', $tender->organization ?? 'Illiteracy and Poverty Alleviation Assistance Organization (IPAO NGO)') }}">
    </div>
    <div class="col-md-6 form-group">
        <label>Project Name</label>
        <input type="text" name="project_name" class="form-control" value="{{ old('project_name', $tender->project_name ?? '') }}">
    </div>
    <div class="col-md-12 form-group">
        <label>Description / Scope of Work</label>
        <textarea name="description" id="description" class="form-control">{{ old('description', $tender->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6 form-group">
        <label>Eligibility Criteria <small class="text-muted">(one per line)</small></label>
        <textarea name="eligibility" rows="6" class="form-control">{{ old('eligibility', $tender->eligibility ?? '') }}</textarea>
    </div>
    <div class="col-md-6 form-group">
        <label>Required Documents <small class="text-muted">(one per line)</small></label>
        <textarea name="required_documents" rows="6" class="form-control"
            placeholder="Valid Trade License&#10;TIN / BIN Certificate&#10;Bank Solvency Certificate">{{ old('required_documents', $tender->required_documents ?? '') }}</textarea>
    </div>
</div>

<h5 class="mb-3 mt-2 text-primary">Financial</h5>
<div class="row">
    <div class="col-md-4 form-group">
        <label>Estimated Value</label>
        <input type="text" name="estimated_value" class="form-control" value="{{ old('estimated_value', $tender->estimated_value ?? '') }}"
            placeholder="BDT 5,00,000">
    </div>
    <div class="col-md-4 form-group">
        <label>Tender Security / Earnest Money</label>
        <input type="text" name="tender_security" class="form-control" value="{{ old('tender_security', $tender->tender_security ?? '') }}"
            placeholder="BDT 10,000 (Pay Order / Bank Guarantee)">
    </div>
    <div class="col-md-4 form-group">
        <label>Tender Document Price</label>
        <input type="text" name="document_price" class="form-control" value="{{ old('document_price', $tender->document_price ?? '') }}"
            placeholder="Free / BDT 500 (non-refundable)">
    </div>
</div>

<h5 class="mb-3 mt-2 text-primary">Important Dates</h5>
<div class="row">
    <div class="col-md-3 form-group">
        <label>Publish Date</label>
        <input type="date" name="publish_date" class="form-control"
            value="{{ old('publish_date', $tender && $tender->publish_date ? $tender->publish_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
    </div>
    <div class="col-md-3 form-group">
        <label>Pre-bid Meeting</label>
        <input type="datetime-local" name="pre_bid_meeting" class="form-control" value="{{ $dt('pre_bid_meeting') }}">
    </div>
    <div class="col-md-3 form-group">
        <label>Submission Deadline</label>
        <input type="datetime-local" name="submission_deadline" class="form-control" value="{{ $dt('submission_deadline') }}">
    </div>
    <div class="col-md-3 form-group">
        <label>Opening Date</label>
        <input type="datetime-local" name="opening_date" class="form-control" value="{{ $dt('opening_date') }}">
    </div>
</div>

<h5 class="mb-3 mt-2 text-primary">Submission & Contact</h5>
<div class="row">
    <div class="col-md-12 form-group">
        <label>Submission Address</label>
        <textarea name="submission_address" rows="2" class="form-control">{{ old('submission_address', $tender->submission_address ?? '') }}</textarea>
    </div>
    <div class="col-md-4 form-group">
        <label>Contact Person</label>
        <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $tender->contact_person ?? '') }}">
    </div>
    <div class="col-md-4 form-group">
        <label>Contact Email</label>
        <input type="email" name="contact_email" class="form-control"
            value="{{ old('contact_email', $tender->contact_email ?? 'info@ipaongo.org') }}">
    </div>
    <div class="col-md-4 form-group">
        <label>Contact Phone</label>
        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $tender->contact_phone ?? '') }}">
    </div>
    <div class="col-md-8 form-group">
        <label>Tender Document <small class="text-muted">(PDF, DOC, DOCX, XLS, XLSX, ZIP — max 20MB)</small></label><br>
        @if ($tender && $tender->document)
            <a href="{{ $tender->document_url }}" target="_blank" class="d-inline-block mb-2"><i class="fa fa-file"></i> Current document</a><br>
            <label class="mb-2"><input type="checkbox" name="remove_document" value="1"> Remove current document</label><br>
        @endif
        <input type="file" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip">
    </div>
    <div class="col-md-2 form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $tender->sort_order ?? 0) }}">
    </div>
    <div class="col-md-2 form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" @selected(old('status', $tender->status ?? 1) == 1)>Published</option>
            <option value="0" @selected(old('status', $tender->status ?? 1) == 0)>Hidden</option>
        </select>
    </div>
</div>

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#description').summernote({ height: 220 });
        });
    </script>
@endpush
