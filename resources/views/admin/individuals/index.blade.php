@extends('layouts.admin')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Individuals</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.individuals.create') }}" class="btn btn-success">Add New Individual</a>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                {{ trans('cruds.individual.title_singular') }} {{ trans('global.list') }}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover datatable datatable-Individual">
                        <thead>
                            <tr>
                                <th width="10"></th>
                                <th>ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Sex</th>
                                <th>Age</th>
                                <th>NIN</th>
                                <th>Household</th>
                                <th>Voter Status</th>
                                <th>Sync</th>
                                <th>Flagged</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($individuals as $key => $individual)
                                <tr data-entry-id="{{ $individual->id }}">
                                    <td></td>
                                    <td>{{ $individual->id }}</td>
                                    <td>{{ $individual->first_name ?? '' }}</td>
                                    <td>{{ $individual->last_name ?? '' }}</td>
                                    <td>{{ $individual->sex ?? '' }}</td>
                                    <td>{{ $individual->age ?? '' }}</td>
                                    <td>
                                        @if($individual->nin)
                                            <span class="badge badge-success">{{ $individual->nin }}</span>
                                        @else
                                            <span class="badge badge-danger">No NIN</span>
                                        @endif
                                    </td>
                                    <td>{{ $individual->household->household_no ?? '' }}</td>
                                    <td>
                                        @if($individual->voter_status == 'new')
                                            <span class="badge badge-info">New Voter</span>
                                        @elseif($individual->voter_status == 'old')
                                            <span class="badge badge-primary">Old Voter</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $individual->voter_status ?? 'N/A' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($individual->sync_status == 'synced')
                                            <span class="badge badge-success">Synced</span>
                                        @elseif($individual->sync_status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @else
                                            <span class="badge badge-secondary">{{ $individual->sync_status ?? 'N/A' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($individual->is_flagged)
                                            <span class="badge badge-danger"><i class="fas fa-flag"></i> Flagged</span>
                                        @else
                                            <span class="badge badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-xs btn-primary" href="{{ route('admin.individuals.show', $individual->id) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                        <a class="btn btn-xs btn-info" href="{{ route('admin.individuals.edit', $individual->id) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                        <form action="{{ route('admin.individuals.destroy', $individual->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
@parent
<script>
    $(function () {
        let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
        let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
        let deleteButton = {
            text: deleteButtonTrans,
            url: "{{ route('admin.individuals.massDestroy') }}",
            className: 'btn-danger',
            action: function (e, dt, node, config) {
                var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
                    return $(entry).data('entry-id')
                });
                if (ids.length === 0) {
                    alert('{{ trans('global.datatables.zero_selected') }}')
                    return
                }
                if (confirm('{{ trans('global.areYouSure') }}')) {
                    $.ajax({
                        headers: {'x-csrf-token': _token},
                        method: 'POST',
                        url: config.url,
                        data: { ids: ids, _method: 'DELETE' }
                    }).done(function () { location.reload() })
                }
            }
        }
        dtButtons.push(deleteButton)

        $.extend(true, $.fn.dataTable.defaults, {
            orderCellsTop: true,
            order: [[ 1, 'asc' ]],
            pageLength: 100,
        });
        let table = $('.datatable-Individual:not(.ajaxTable)').DataTable({ buttons: dtButtons })
        $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
            $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
        });
    })
</script>
@endsection
