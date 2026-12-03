@extends('layouts.admin.master')
@section('content')
    @push('page_info')
        <h5 class="mb-0">Edit Tender</h5>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.admin.tenders.index') }}">Tenders</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Tender</li>
            </ul>
        </nav>
    @endpush
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @include('layouts.admin.errors')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Tender</h4>
                </div>
                <div class="card-body">
                    <form enctype="multipart/form-data" action="{{ route('dashboard.admin.tenders.update', $tender->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        @include('admin.tenders._form')
                        <button class="btn btn-success">Save</button>
                        <a href="{{ route('dashboard.admin.tenders.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
