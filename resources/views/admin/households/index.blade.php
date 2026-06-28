@extends('layouts.admin')
@section('content')

<div class="idv-page-header">
  <div>
    <div class="idv-breadcrumb">
      <a href="{{ route('admin.home') }}">Dashboard</a>
      <span class="idv-breadcrumb-sep">/</span>
      <span>Households</span>
    </div>
    <h1 class="idv-page-title">Households</h1>
    <p class="idv-page-subtitle">{{ trans('cruds.household.title_singular') }} {{ trans('global.list') }}</p>
  </div>
  <div class="idv-page-actions">
    <a href="{{ route('admin.households.create') }}" class="btn btn-sm idv-btn-primary">
      <i class="fas fa-plus mr-1"></i> Add New Household
    </a>
  </div>
</div>

<div class="idv-table-wrapper">
  <div class="table-responsive">
    <table class="table table-hover datatable datatable-Household" style="width:100%;">
      <thead>
        <tr>
          <th width="10"></th>
          <th>ID</th>
          <th>Household No</th>
          <th>Head of Household</th>
          <th>Village</th>
          <th>Status</th>
          <th>Sync Status</th>
          <th class="text-center">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($households as $household)
          <tr data-entry-id="{{ $household->id }}">
            <td></td>
            <td>{{ $household->id }}</td>
            <td>
              <span class="idv-cell-primary">{{ $household->household_no ?? '—' }}</span>
            </td>
            <td>
              <div class="idv-cell-primary">{{ $household->head_name ?? '—' }}</div>
            </td>
            <td>
              <div class="idv-cell-primary">{{ $household->village->name ?? '—' }}</div>
            </td>
            <td>
              @php
                $status = $household->status ?? '';
                $badgeMap = [
                  'active'   => 'approved',
                  'inactive' => 'rejected',
                  'draft'    => 'draft',
                  'pending'  => 'pending',
                  'approved' => 'approved',
                  'rejected' => 'rejected',
                  'flagged'  => 'flagged',
                ];
                $badgeClass = $badgeMap[$status] ?? 'draft';
              @endphp
              <span class="idv-badge idv-badge-{{ $badgeClass }}">
                {{ ucfirst($status ?: 'N/A') }}
              </span>
            </td>
            <td>
              @php
                $sync = $household->sync_status ?? '';
                $syncBadge = $sync === 'synced' ? 'synced' : ($sync === 'pending' ? 'pending' : 'draft');
              @endphp
              <span class="idv-badge idv-badge-{{ $syncBadge }}">
                {{ ucfirst($sync ?: 'N/A') }}
              </span>
            </td>
            <td class="text-center" style="white-space:nowrap;">
              <a class="btn btn-xs btn-primary mr-1" href="{{ route('admin.households.show', $household->id) }}" title="{{ trans('global.view') }}">
                <i class="fas fa-eye"></i>
              </a>
              <a class="btn btn-xs btn-info mr-1" href="{{ route('admin.households.edit', $household->id) }}" title="{{ trans('global.edit') }}">
                <i class="fas fa-pencil-alt"></i>
              </a>
              <form action="{{ route('admin.households.destroy', $household->id) }}" method="POST"
                    onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display:inline-block;">
                <input type="hidden" name="_method" value="DELETE">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <button type="submit" class="btn btn-xs btn-danger" title="{{ trans('global.delete') }}">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
@parent
<script>
$(function () {
  var dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons);
  var deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
  var deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.households.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
        return $(entry).data('entry-id');
      });
      if (ids.length === 0) { alert('{{ trans('global.datatables.zero_selected') }}'); return; }
      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: { 'x-csrf-token': _token },
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }
        }).done(function () { location.reload(); });
      }
    }
  };
  dtButtons.push(deleteButton);

  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'asc' ]],
    pageLength: 100,
  });

  var table = $('.datatable-Household:not(.ajaxTable)').DataTable({ buttons: dtButtons });
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function() {
    $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
  });
});
</script>
@endsection
