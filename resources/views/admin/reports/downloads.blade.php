@extends('layouts.admin')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1>Export History</h1></div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Reports
                </a>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>Report</th><th>Format</th><th>Status</th>
                                <th>Requested</th><th>File</th><th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td>{{ \App\Services\ExportService::label($job->type) }}</td>
                                <td>{{ strtoupper($job->format) }}</td>
                                <td>
                                    @php($colors = ['completed'=>'success','processing'=>'info','pending'=>'secondary','failed'=>'danger'])
                                    <span class="badge badge-{{ $colors[$job->status] ?? 'secondary' }}">{{ ucfirst($job->status) }}</span>
                                    @if($job->status === 'failed' && $job->error_message)
                                        <i class="fas fa-info-circle text-danger" title="{{ $job->error_message }}"></i>
                                    @endif
                                </td>
                                <td>{{ $job->created_at->diffForHumans() }}</td>
                                <td>{{ $job->file_name }}</td>
                                <td class="text-right">
                                    @if($job->isDownloadable())
                                        <a href="{{ route('admin.reports.file', $job->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No exports yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $jobs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
