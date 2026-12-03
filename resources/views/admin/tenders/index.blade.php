@extends('layouts.admin.master')
@section('content')
    @push('page_info')
        <h5 class="mb-0">Tenders</h5>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tenders</li>
            </ul>
        </nav>
    @endpush
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @include('layouts.admin.errors')
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">All Tenders</h4>
                    <a href="{{ route('dashboard.admin.tenders.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i> Add Tender
                    </a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Tender No</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Published</th>
                                <th>Deadline</th>
                                <th>Document</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tenders as $tender)
                                <tr>
                                    <td style="width: 5%;">{{ $tenders->firstItem() + $loop->index }}</td>
                                    <td>{{ $tender->tender_no ?: '-' }}</td>
                                    <td>{{ $tender->title }}</td>
                                    <td>{{ $tender->category ?: '-' }}</td>
                                    <td>{{ $tender->publish_date ? $tender->publish_date->format('d M Y') : '-' }}</td>
                                    <td>
                                        {{ $tender->submission_deadline ? $tender->submission_deadline->format('d M Y, h:i A') : '-' }}
                                        <br>
                                        @if ($tender->is_open)
                                            <span class="badge badge-success">Open</span>
                                        @else
                                            <span class="badge badge-danger">Closed</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($tender->document)
                                            <a href="{{ $tender->document_url }}" target="_blank"><i class="fa fa-file"></i> View</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($tender->status)
                                            <span class="badge badge-success">Published</span>
                                        @else
                                            <span class="badge badge-secondary">Hidden</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a class="btn btn-info btn-sm rounded-0"
                                                href="{{ route('dashboard.admin.tenders.edit', $tender->id) }}">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('dashboard.admin.tenders.destroy', $tender->id) }}"
                                                method="post" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('Are you sure you want to delete this tender?')"
                                                    class="btn btn-danger btn-sm rounded-0">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No tenders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="9">{{ $tenders->links() }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
