<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ trans('panel.site_title') }}</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome 5 -->
  <link href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" rel="stylesheet">

  <!-- Bootstrap 4 (kept for grid/utilities used in content views) -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/select/1.3.0/css/select.dataTables.min.css" rel="stylesheet">

  <!-- Select2 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" rel="stylesheet">

  <!-- Datetimepicker -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">

  <!-- Dropzone -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/min/dropzone.min.css" rel="stylesheet">

  <!-- IDV Design System — loaded last to take precedence -->
  <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
  <link href="{{ asset('css/idv.css') }}" rel="stylesheet">

  @yield('styles')
</head>

<body>
  <!-- Mobile overlay -->
  <div class="idv-overlay" id="idvOverlay"></div>

  <!-- Topbar -->
  <header class="idv-topbar">
    <button class="idv-topbar-hamburger" id="sidebarToggle" aria-label="Toggle sidebar">
      <i class="fas fa-bars"></i>
    </button>

    <div class="idv-topbar-brand">
      PROJECT ONE IDV
      <span class="idv-beta-badge">BETA</span>
    </div>

    <div class="idv-topbar-spacer"></div>

    <div class="idv-topbar-actions">
      <button class="idv-topbar-icon-btn" title="Notifications">
        <i class="fas fa-bell"></i>
      </button>

      @auth
      <div class="idv-user-menu" id="userMenuTrigger">
        <div class="idv-user-avatar">
          {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
        <div class="d-none d-md-block">
          <div class="idv-user-name">{{ auth()->user()->name ?? 'User' }}</div>
          <div class="idv-user-role">{{ auth()->user()->roles->first()->title ?? 'Staff' }}</div>
        </div>
        <i class="fas fa-chevron-down" style="font-size:11px; color:var(--idv-neutral-400);"></i>

        <div class="idv-user-dropdown" id="userMenuDropdown">
          @if(count(config('panel.available_languages', [])) > 1)
            @foreach(config('panel.available_languages') as $langLocale => $langName)
              <a class="idv-dropdown-item" href="{{ url()->current() }}?change_language={{ $langLocale }}">
                <i class="fas fa-globe fa-fw"></i> {{ strtoupper($langLocale) }} ({{ $langName }})
              </a>
            @endforeach
            <div class="idv-dropdown-divider"></div>
          @endif
          @if(file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
            @can('profile_password_edit')
              <a class="idv-dropdown-item" href="{{ route('profile.password.edit') }}">
                <i class="fas fa-key fa-fw"></i> Change Password
              </a>
            @endcan
          @endif
          <a class="idv-dropdown-item danger" href="#"
             onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
            <i class="fas fa-sign-out-alt fa-fw"></i> {{ trans('global.logout') }}
          </a>
        </div>
      </div>
      @endauth
    </div>
  </header>

  <!-- Sidebar -->
  <nav class="idv-sidebar" id="idvSidebar">
    @include('partials.menu')
  </nav>

  <!-- Main Content -->
  <div class="idv-main" id="idvMain">

    @if(session('message'))
      <div id="idvFlashSuccess" data-msg="{{ session('message') }}" style="display:none;"></div>
      <div class="idv-alert idv-alert-success mb-3">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('message') }}</span>
      </div>
    @endif

    @if($errors->count() > 0)
      <div class="idv-alert idv-alert-error mb-3">
        <i class="fas fa-exclamation-circle"></i>
        <div>
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    @yield('content')
  </div>

  <!-- Toast container -->
  <div id="idv-toast-container"></div>

  <!-- Logout form -->
  <form id="logoutform" action="{{ route('logout') }}" method="POST" style="display:none;">
    {{ csrf_field() }}
  </form>

  <!-- jQuery -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <!-- Bootstrap 4 JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
  <!-- DataTables -->
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.flash.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.print.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.colVis.min.js"></script>
  <script src="https://cdn.datatables.net/select/1.3.0/js/dataTables.select.min.js"></script>
  <!-- pdfmake / jszip for DT exports -->
  <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
  <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
  <!-- Other libs -->
  <script src="https://cdn.ckeditor.com/ckeditor5/16.0.0/classic/ckeditor.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/min/dropzone.min.js"></script>

  <!-- Existing app JS (Select2 init, datepickers, etc.) -->
  <script src="{{ asset('js/main.js') }}"></script>
  <!-- IDV UI JS (sidebar, toasts) -->
  <script src="{{ asset('js/idv.js') }}"></script>

  <script>
  $(function() {
    var copyButtonTrans    = '{{ trans('global.datatables.copy') }}';
    var csvButtonTrans     = '{{ trans('global.datatables.csv') }}';
    var excelButtonTrans   = '{{ trans('global.datatables.excel') }}';
    var pdfButtonTrans     = '{{ trans('global.datatables.pdf') }}';
    var printButtonTrans   = '{{ trans('global.datatables.print') }}';
    var colvisButtonTrans  = '{{ trans('global.datatables.colvis') }}';
    var selectAllTrans     = '{{ trans('global.select_all') }}';
    var selectNoneTrans    = '{{ trans('global.deselect_all') }}';

    var languages = {
      'en': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/English.json',
      'af': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/Afrikaans.json',
      'bn': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/Bangla.json',
      'hi': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/Hindi.json',
      'ta': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/Tamil.json'
    };

    $.extend(true, $.fn.dataTable.Buttons.defaults.dom.button, { className: 'btn' });
    $.extend(true, $.fn.dataTable.defaults, {
      language: { url: languages['{{ app()->getLocale() }}'] },
      columnDefs: [
        { orderable: false, className: 'select-checkbox', targets: 0 },
        { orderable: false, searchable: false, targets: -1 }
      ],
      select: { style: 'multi+shift', selector: 'td:first-child' },
      order: [],
      scrollX: true,
      pageLength: 100,
      dom: 'lBfrtip<"actions">',
      buttons: [
        { extend: 'selectAll',  className: 'btn-primary', text: selectAllTrans,  exportOptions: { columns: ':visible' }, action: function(e, dt) { e.preventDefault(); dt.rows().deselect(); dt.rows({ search: 'applied' }).select(); } },
        { extend: 'selectNone', className: 'btn-primary', text: selectNoneTrans, exportOptions: { columns: ':visible' } },
        { extend: 'copy',   className: 'btn-default', text: copyButtonTrans,   exportOptions: { columns: ':visible' } },
        { extend: 'csv',    className: 'btn-default', text: csvButtonTrans,    exportOptions: { columns: ':visible' } },
        { extend: 'excel',  className: 'btn-default', text: excelButtonTrans,  exportOptions: { columns: ':visible' } },
        { extend: 'pdf',    className: 'btn-default', text: pdfButtonTrans,    exportOptions: { columns: ':visible' } },
        { extend: 'print',  className: 'btn-default', text: printButtonTrans,  exportOptions: { columns: ':visible' } },
        { extend: 'colvis', className: 'btn-default', text: colvisButtonTrans, exportOptions: { columns: ':visible' } }
      ]
    });
    $.fn.dataTable.ext.classes.sPageButton = '';

    // Global search (Select2 searchable field)
    $('.searchable-field').select2({
      minimumInputLength: 3,
      ajax: {
        url: '{{ route("admin.globalSearch") }}',
        dataType: 'json', type: 'GET', delay: 200,
        data: function(term) { return { search: term }; },
        results: function(data) { return { data }; }
      },
      escapeMarkup: function(m) { return m; },
      templateResult: function(item) {
        if (item.loading) return '{{ trans('global.searching') }}...';
        var markup = "<div class='searchable-link' href='" + item.url + "'>";
        markup += "<div class='searchable-title'>" + item.model + "</div>";
        $.each(item.fields, function(key, field) {
          markup += "<div class='searchable-fields'>" + item.fields_formated[field] + " : " + item[field] + "</div>";
        });
        markup += "</div>";
        return markup;
      },
      templateSelection: function(item) {
        return item.model ? item.model : '{{ trans('global.search') }}...';
      },
      placeholder: '{{ trans('global.search') }}...',
      language: {
        inputTooShort: function(a) { return '{{ trans('global.search_input_too_short') }}'.replace(':count', a.minimum - a.input.length); },
        errorLoading:  function()  { return '{{ trans('global.results_could_not_be_loaded') }}'; },
        searching:     function()  { return '{{ trans('global.searching') }}'; },
        noResults:     function()  { return '{{ trans('global.no_results') }}'; }
      }
    });
    $(document).delegate('.searchable-link', 'click', function() {
      window.location = $(this).attr('href');
    });
  });
  </script>

  @yield('scripts')
</body>
</html>
