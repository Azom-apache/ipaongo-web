@extends('layouts.admin.master')
@section('content')
    @push('page_info')
        <h5 class="mb-0">SMS History</h5>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">SMS History</li>
            </ul>
        </nav>
    @endpush
    <div id="content-page" class="content-page">
        <div class="container-fluid">
            @include('layouts.admin.errors')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">SMS History</h4>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Message</th>
                                <th>Recipients</th>
                                <th>Sent / Failed</th>
                                <th>Status</th>
                                <th>Sent By</th>
                                <th>Gateway Response</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td style="white-space:nowrap;">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                                    <td style="max-width:320px; white-space:pre-wrap;">{{ $log->message }}</td>
                                    <td>
                                        {{ $log->recipient_count }}
                                        <details>
                                            <summary style="cursor:pointer;"><small>Numbers</small></summary>
                                            <small style="word-break:break-all;">{{ str_replace(',', ', ', $log->numbers) }}</small>
                                        </details>
                                    </td>
                                    <td>{{ $log->sent_count }} / {{ $log->failed_count }}</td>
                                    <td>
                                        @php $badge = ['sent' => 'success', 'partial' => 'warning', 'failed' => 'danger'][$log->status] ?? 'secondary'; @endphp
                                        <span class="badge badge-{{ $badge }}">{{ ucfirst($log->status) }}</span>
                                    </td>
                                    <td>{{ $log->sender->name ?? '-' }}</td>
                                    <td><small style="white-space:pre-wrap; word-break:break-all;">{{ \Illuminate\Support\Str::limit($log->response, 200) }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No SMS sent yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
