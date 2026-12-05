@extends('layouts.admin.master')
@section('content')
    @php $pageTitle = request('member_type') === 'volunteer' ? 'Volunteers' : 'Blood Donors'; @endphp
    @push('page_info')
        <h5 class="mb-0">{{ $pageTitle }}</h5>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle }}</li>
            </ul>
        </nav>
    @endpush

    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @include('layouts.admin.errors')

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 style="display:inline;" class="card-title">{{ $pageTitle }}
                                <small class="text-muted">({{ $donors->total() }})</small></h4>
                            <div style="float:right;">
                                <a href="{{ route('dashboard.blood.task') }}" class="btn btn-success mr-2">Export CSV</a>
                            </div>
                        </div>

                        {{-- Always visible: the collapse toggle never opened because the Bootstrap 3 CSS in the admin layout hides .collapse.show --}}
                        <div id="searchForm">
                            <div class="card-body border-top">
                                <form method="GET" action="{{ route('dashboard.blood.index') }}" class="row">
                                    <div class="col-md-3">
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Name, mobile or email" value="{{ request('name') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <select name="blood_group" class="form-control">
                                            <option value="">All Blood Groups</option>
                                            <option value="A+" {{ request('blood_group') == 'A+' ? 'selected' : '' }}>A+
                                            </option>
                                            <option value="A-" {{ request('blood_group') == 'A-' ? 'selected' : '' }}>A-
                                            </option>
                                            <option value="B+" {{ request('blood_group') == 'B+' ? 'selected' : '' }}>B+
                                            </option>
                                            <option value="B-" {{ request('blood_group') == 'B-' ? 'selected' : '' }}>B-
                                            </option>
                                            <option value="AB+" {{ request('blood_group') == 'AB+' ? 'selected' : '' }}>
                                                AB+</option>
                                            <option value="AB-" {{ request('blood_group') == 'AB-' ? 'selected' : '' }}>
                                                AB-</option>
                                            <option value="O+" {{ request('blood_group') == 'O+' ? 'selected' : '' }}>
                                                O+</option>
                                            <option value="O-" {{ request('blood_group') == 'O-' ? 'selected' : '' }}>
                                                O-</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="member_type" class="form-control">
                                            <option value="">All Types</option>
                                            <option value="donor"
                                                {{ request('member_type') == 'donor' ? 'selected' : '' }}>Donor</option>
                                            <option value="volunteer"
                                                {{ request('member_type') == 'volunteer' ? 'selected' : '' }}>Volunteer
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="district" class="form-control"
                                            placeholder="Search by district" value="{{ request('district') }}">
                                    </div>
                                    <div class="col-md-2" style="display:flex; gap:6px;">
                                        <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fa fa-search"></i> Search</button>
                                        <a href="{{ route('dashboard.blood.index', request()->only('member_type')) }}" class="btn btn-secondary" title="Clear filters"><i class="fa fa-times"></i></a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card-body">
                            {{-- ===== Bulk SMS ===== --}}
                            <form id="smsForm" method="POST" action="{{ route('dashboard.blood.sms') }}" class="mb-3"
                                style="border:1px solid #cfe2ff; background:#f5f9ff; border-radius:8px; padding:14px;">
                                @csrf
                                @foreach (request()->only(['name', 'blood_group', 'member_type', 'district']) as $key => $value)
                                    @if (filled($value))
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach
                                <div id="smsIds"></div>

                                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
                                    <strong><i class="fas fa-sms"></i> Send SMS</strong>
                                    <div style="display:flex; flex-wrap:wrap; gap:16px;">
                                        <label class="mb-0" style="font-weight:normal;">
                                            <input type="radio" name="target" value="selected" {{ old('target', 'selected') === 'selected' ? 'checked' : '' }}>
                                            Selected (<span id="selCount">0</span>)
                                        </label>
                                        <label class="mb-0" style="font-weight:normal;">
                                            <input type="radio" name="target" value="filtered" {{ old('target') === 'filtered' ? 'checked' : '' }}>
                                            All {{ strtolower($pageTitle) }} matching current filter ({{ $donors->total() }})
                                        </label>
                                    </div>
                                </div>
                                <textarea name="message" id="smsMessage" rows="3" maxlength="1000" class="form-control mt-2" required
                                    placeholder="Write your SMS here… (English or বাংলা)">{{ old('message') }}</textarea>
                                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-top:8px;">
                                    <small class="text-muted" id="smsCounter">0 characters · 0 SMS</small>
                                    <button type="submit" class="btn btn-primary" id="smsSend">
                                        <i class="fa fa-paper-plane"></i> Send SMS
                                    </button>
                                </div>
                            </form>

                            <table class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="width:36px;"><input type="checkbox" id="checkAll" title="Select all on this page"></th>
                                        <th>SL</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Blood Group</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $sl = 0; @endphp
                                    @foreach ($donors as $member)
                                        @php $sl++; @endphp
                                        <tr>
                                            <td><input type="checkbox" class="row-check" value="{{ $member->id }}"></td>
                                            <td>{{ $sl }}</td>
                                            <td style="width: 8%; text-align: center;">
                                                @if ($member->image)
                                                    <img src="{{ asset('uploads/project/' . $member->image) }}"
                                                        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"
                                                        alt="Profile">
                                                @else
                                                    <div
                                                        style="width: 50px; height: 50px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d; font-weight: bold;">
                                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $member->name }}</strong>
                                                @if ($member->gender)
                                                    <br><small class="text-muted">{{ $member->gender }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-danger">{{ $member->blood_group }}</span>
                                            </td>
                                            <td>{{ $member->mobile }}</td>
                                            <td>{{ $member->email }}</td>
                                            <td>
                                                @if ($member->district && $member->upazila)
                                                    {{ $member->district }}, {{ $member->upazila }}
                                                @elseif($member->district)
                                                    {{ $member->district }}
                                                @else
                                                    N/A
                                                @endif
                                                @if ($member->division)
                                                    <br><small class="text-muted">{{ $member->division }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($member->member_type == 'donor')
                                                    <span class="badge badge-success">Donor</span>
                                                @elseif($member->member_type == 'volunteer')
                                                    <span class="badge badge-info">Volunteer</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ $member->member_type }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="#" class="btn btn-info btn-sm" title="View Details"
                                                        data-toggle="modal" data-target="#donorModal{{ $member->id }}">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <form action="{{ route('dashboard.blood.destroy', $member->id) }}"
                                                        method="post" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this donor?')"
                                                            title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Donor Details Modal -->
                                        <div class="modal fade" id="donorModal{{ $member->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="donorModalLabel{{ $member->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="donorModalLabel{{ $member->id }}">
                                                            Donor Details - {{ $member->name }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-4 text-center">
                                                                @if ($member->image)
                                                                    <img src="{{ asset('uploads/project/' . $member->image) }}"
                                                                        class="img-fluid rounded-circle mb-3"
                                                                        style="max-width: 150px;" alt="Profile">
                                                                @else
                                                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                                                        style="width: 150px; height: 150px;">
                                                                        <span
                                                                            style="font-size: 3rem; color: #6c757d; font-weight: bold;">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="col-md-8">
                                                                <h4>{{ $member->name }}</h4>
                                                                <div class="row">
                                                                    <div class="col-sm-6">
                                                                        <p><strong>Blood Group:</strong> <span
                                                                                class="badge badge-danger">{{ $member->blood_group }}</span>
                                                                        </p>
                                                                        <p><strong>Mobile:</strong> {{ $member->mobile }}
                                                                        </p>
                                                                        <p><strong>Email:</strong> {{ $member->email }}</p>
                                                                        <p><strong>Type:</strong>
                                                                            @if ($member->member_type == 'donor')
                                                                                <span
                                                                                    class="badge badge-success">Donor</span>
                                                                            @elseif($member->member_type == 'volunteer')
                                                                                <span
                                                                                    class="badge badge-info">Volunteer</span>
                                                                            @else
                                                                                {{ $member->member_type }}
                                                                            @endif
                                                                        </p>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <p><strong>Gender:</strong>
                                                                            {{ $member->gender ?: 'N/A' }}</p>
                                                                        <p><strong>Date of Birth:</strong>
                                                                            {{ $member->dob ?: 'N/A' }}</p>
                                                                        <p><strong>Education:</strong>
                                                                            {{ $member->edu_qual ?: 'N/A' }}</p>
                                                                        <p><strong>Address:</strong>
                                                                            {{ $member->address ?: 'N/A' }}</p>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <p><strong>Division:</strong><br>{{ $member->division ?: 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <p><strong>District:</strong><br>{{ $member->district ?: 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <p><strong>Upazila:</strong><br>{{ $member->upazila ?: 'N/A' }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>

                            @if ($donors->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $donors->links() }}
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            (function () {
                var form = document.getElementById('smsForm');
                var msg = document.getElementById('smsMessage');
                var counter = document.getElementById('smsCounter');
                var selCount = document.getElementById('selCount');
                var checkAll = document.getElementById('checkAll');
                var rows = document.querySelectorAll('.row-check');

                function selected() {
                    return Array.prototype.filter.call(rows, function (c) { return c.checked; });
                }
                function refreshSelection() {
                    var n = selected().length;
                    selCount.textContent = n;
                    checkAll.checked = n > 0 && n === rows.length;
                    checkAll.indeterminate = n > 0 && n < rows.length;
                    if (n > 0) form.querySelector('input[value=selected]').checked = true;
                }
                function refreshCounter() {
                    var text = msg.value;
                    var unicode = /[^\x00-\x7F]/.test(text);
                    var single = unicode ? 70 : 160, multi = unicode ? 67 : 153;
                    var len = text.length;
                    var parts = len === 0 ? 0 : (len <= single ? 1 : Math.ceil(len / multi));
                    counter.textContent = len + ' characters · ' + parts + ' SMS' + (unicode ? ' (Unicode / বাংলা)' : '');
                }

                checkAll.addEventListener('change', function () {
                    rows.forEach(function (c) { c.checked = checkAll.checked; });
                    refreshSelection();
                });
                rows.forEach(function (c) { c.addEventListener('change', refreshSelection); });
                msg.addEventListener('input', refreshCounter);

                form.addEventListener('submit', function (e) {
                    var target = form.querySelector('input[name=target]:checked').value;
                    var ids = selected();
                    var box = document.getElementById('smsIds');
                    box.innerHTML = '';
                    if (target === 'selected') {
                        if (!ids.length) {
                            e.preventDefault();
                            alert('Please select at least one person, or choose "All matching current filter".');
                            return;
                        }
                        ids.forEach(function (c) {
                            var i = document.createElement('input');
                            i.type = 'hidden'; i.name = 'ids[]'; i.value = c.value;
                            box.appendChild(i);
                        });
                    }
                    var count = target === 'selected' ? ids.length : {{ $donors->total() }};
                    if (!confirm('Send this SMS to ' + count + ' people?')) {
                        e.preventDefault();
                        return;
                    }
                    document.getElementById('smsSend').disabled = true;
                    document.getElementById('smsSend').innerHTML = 'Sending…';
                });

                refreshSelection();
                refreshCounter();
            })();
        </script>
    @endpush
@endsection
