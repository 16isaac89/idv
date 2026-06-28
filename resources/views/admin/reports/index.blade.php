@extends('layouts.admin')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1>Reports</h1></div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.reports.downloads') }}" class="btn btn-outline-primary">
                    <i class="fas fa-history"></i> Export History
                </a>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            @php
                $icons = [
                    'households' => 'fa-house', 'individuals' => 'fa-users', 'voters' => 'fa-vote-yea',
                    'vulnerability' => 'fa-hand-holding-heart', 'education' => 'fa-graduation-cap',
                    'employment' => 'fa-briefcase', 'enumerator_activity' => 'fa-user-clock',
                    'compliance' => 'fa-clipboard-check', 'sync_status' => 'fa-sync',
                    'duplicates' => 'fa-clone', 'hierarchy' => 'fa-sitemap', 'audit_log' => 'fa-shield-alt',
                ];
            @endphp
            @foreach($reports as $type => $meta)
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-start">
                            <span class="mr-3 text-primary" style="font-size:1.8rem;">
                                <i class="fas {{ $icons[$type] ?? 'fa-file-alt' }}"></i>
                            </span>
                            <div>
                                <h5 class="mb-1">{{ $meta[0] }}</h5>
                                <a href="{{ route('admin.reports.show', $type) }}" class="btn btn-sm btn-primary mt-2">
                                    Open report
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
