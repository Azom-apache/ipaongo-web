@extends('layouts.admin.master')
@section('content')
    @push('page_info')
        <h5 class="mb-0">Careers</h5>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Careers</li>
            </ul>
        </nav>
    @endpush
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @include('layouts.admin.errors')

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">All Careers</h4>
                            <a href="{{ route('dashboard.admin.careers.create') }}" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i> Add Career
                            </a>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Vacancy</th>
                                        <th>Location</th>
                                        <th>Deadline</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($careers as $career)
                                        <tr>
                                            <td style="width: 5%;">{{ $careers->firstItem() + $loop->index }}</td>
                                            <td style="width: 80px;">
                                                @if ($career->image)
                                                    <img src="{{ asset('uploads/careers/' . $career->image) }}" style="width: 60px; height: 60px; object-fit: cover;">
                                                @endif
                                            </td>
                                            <td>{{ $career->title }}</td>
                                            <td>{{ $career->job_type }}</td>
                                            <td>{{ $career->vacancy ?: '-' }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($career->location, 40) }}</td>
                                            <td>{{ $career->deadline ? $career->deadline->format('d M Y') : '-' }}</td>
                                            <td>{{ $career->sort_order }}</td>
                                            <td>
                                                @if ($career->status)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a class="btn btn-info btn-sm rounded-0"
                                                        href="{{ route('dashboard.admin.careers.edit', $career->id) }}">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('dashboard.admin.careers.destroy', $career->id) }}"
                                                        method="post" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button onclick="return confirm('Are you sure you want to delete this career post?')"
                                                            class="btn btn-danger btn-sm rounded-0">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No career posts yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="10">{{ $careers->links() }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
