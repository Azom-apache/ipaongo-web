@php $career = $career ?? null; @endphp
<div class="row">
    <div class="col-md-5 form-group">
        <label>Job Title <span class="text-danger">*</span></label>
        <input type="text" name="title" required class="form-control" value="{{ old('title', $career->title ?? '') }}"
            placeholder="Content Assistant – Communications">
    </div>
    <div class="col-md-4 form-group">
        <label>Job Type</label>
        <input type="text" name="job_type" class="form-control" value="{{ old('job_type', $career->job_type ?? 'Full-time') }}"
            placeholder="Full-time / Part-time / Contract">
    </div>
    <div class="col-md-3 form-group">
        <label>Vacancy</label>
        <input type="text" name="vacancy" class="form-control" value="{{ old('vacancy', $career->vacancy ?? '') }}"
            placeholder="e.g. 2 or Not specified">
    </div>
    <div class="col-md-12 form-group">
        <label>Organization</label>
        <input type="text" name="organization" class="form-control"
            value="{{ old('organization', $career->organization ?? 'Illiteracy and Poverty Alleviation Assistance Organization (IPAO NGO)') }}">
    </div>
    <div class="col-md-6 form-group">
        <label>Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $career->location ?? '') }}"
            placeholder="Field-based (frequent long-term stays outside Dhaka)">
    </div>
    <div class="col-md-6 form-group">
        <label>Salary</label>
        <input type="text" name="salary" class="form-control" value="{{ old('salary', $career->salary ?? '') }}"
            placeholder="20,000 BDT+ (Negotiable)">
    </div>
    <div class="col-md-4 form-group">
        <label>Age Requirement</label>
        <input type="text" name="age_requirement" class="form-control"
            value="{{ old('age_requirement', $career->age_requirement ?? '') }}" placeholder="22–35 years">
    </div>
    <div class="col-md-4 form-group">
        <label>Application Deadline</label>
        <input type="date" name="deadline" class="form-control"
            value="{{ old('deadline', $career && $career->deadline ? $career->deadline->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-2 form-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $career->sort_order ?? 0) }}">
    </div>
    <div class="col-md-2 form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" @selected(old('status', $career->status ?? 1) == 1)>Active</option>
            <option value="0" @selected(old('status', $career->status ?? 1) == 0)>Inactive</option>
        </select>
    </div>

    <div class="col-md-12 form-group">
        <label>About the Role</label>
        <textarea name="about" id="about" class="form-control">{{ old('about', $career->about ?? '') }}</textarea>
    </div>
    <div class="col-md-4 form-group">
        <label>Key Responsibilities <small class="text-muted">(one per line)</small></label>
        <textarea name="responsibilities" rows="8" class="form-control">{{ old('responsibilities', $career->responsibilities ?? '') }}</textarea>
    </div>
    <div class="col-md-4 form-group">
        <label>Required Qualifications <small class="text-muted">(one per line)</small></label>
        <textarea name="qualifications" rows="8" class="form-control">{{ old('qualifications', $career->qualifications ?? '') }}</textarea>
    </div>
    <div class="col-md-4 form-group">
        <label>What We Offer <small class="text-muted">(one per line)</small></label>
        <textarea name="offers" rows="8" class="form-control">{{ old('offers', $career->offers ?? '') }}</textarea>
    </div>

    <div class="col-md-6 form-group">
        <label>Apply Email</label>
        <input type="email" name="apply_email" class="form-control"
            value="{{ old('apply_email', $career->apply_email ?? 'info@ipaongo.org') }}">
    </div>
    <div class="col-md-6 form-group">
        <label>Apply Subject Line <small class="text-muted">(defaults to "Application for &lt;title&gt;")</small></label>
        <input type="text" name="apply_subject" class="form-control" value="{{ old('apply_subject', $career->apply_subject ?? '') }}">
    </div>

    <div class="col-md-12 form-group">
        <label>Circular Image <small class="text-muted">(shown in the right sidebar)</small></label><br>
        @if ($career && $career->image)
            <img src="{{ asset('uploads/careers/' . $career->image) }}" style="max-height: 150px;" class="mb-2"><br>
            <label class="mb-2"><input type="checkbox" name="remove_image" value="1"> Remove current image</label><br>
        @endif
        <input type="file" name="image" accept="image/*">
    </div>
</div>

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#about').summernote({ height: 200 });
        });
    </script>
@endpush
