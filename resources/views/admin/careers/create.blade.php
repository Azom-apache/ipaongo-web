@extends('layouts.admin.master')
@section('content')
    @push('page_info')
        <h5 class="mb-0">Add Career</h5>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard.admin.careers.index') }}">Careers</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Career</li>
            </ul>
        </nav>
    @endpush
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @include('layouts.admin.errors')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Career</h4>
                </div>
                <div class="card-body">
                    <form enctype="multipart/form-data" action="{{ route('dashboard.admin.careers.store') }}" method="post">
                        @csrf

                        @include('admin.careers._form')
                        <button class="btn btn-success">Save</button>
                        <a href="{{ route('dashboard.admin.careers.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
