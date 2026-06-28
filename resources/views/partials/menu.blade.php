{{-- IDV Sidebar Navigation --}}

<div class="idv-nav-group-label">OVERVIEW</div>

<a href="{{ route('admin.home') }}"
   class="idv-nav-item {{ request()->is('admin/home') || request()->routeIs('admin.home') ? 'is-active' : '' }}">
  <span class="idv-nav-icon"><i class="fas fa-tachometer-alt"></i></span>
  <span class="idv-nav-text">{{ trans('global.dashboard') }}</span>
</a>

<a href="{{ route('admin.reports.index') }}"
   class="idv-nav-item {{ request()->is('admin/reports*') ? 'is-active' : '' }}">
  <span class="idv-nav-icon"><i class="fas fa-chart-bar"></i></span>
  <span class="idv-nav-text">Reports</span>
</a>

<div class="idv-sidebar-divider"></div>
<div class="idv-nav-group-label">DATA COLLECTION</div>

@can('household_access')
  <a href="{{ route('admin.households.index') }}"
     class="idv-nav-item {{ request()->is('admin/households*') ? 'is-active' : '' }}">
    <span class="idv-nav-icon"><i class="fas fa-house-user"></i></span>
    <span class="idv-nav-text">Households</span>
  </a>

  <a href="{{ route('admin.individuals.index') }}"
     class="idv-nav-item {{ request()->is('admin/individuals*') ? 'is-active' : '' }}">
    <span class="idv-nav-icon"><i class="fas fa-users"></i></span>
    <span class="idv-nav-text">Individuals</span>
  </a>
@endcan

@can('region_access')
  <a href="{{ route('admin.regions.index') }}"
     class="idv-nav-item {{ request()->is('admin/regions*') || request()->is('admin/districts*') || request()->is('admin/counties*') || request()->is('admin/sub-counties*') || request()->is('admin/parishes*') || request()->is('admin/villages*') ? 'is-active' : '' }}">
    <span class="idv-nav-icon"><i class="fas fa-map-marked-alt"></i></span>
    <span class="idv-nav-text">Admin Hierarchy</span>
  </a>
@endcan

<div class="idv-sidebar-divider"></div>
<div class="idv-nav-group-label">ADMINISTRATION</div>

@can('user_management_access')
  @can('user_access')
    <a href="{{ route('admin.users.index') }}"
       class="idv-nav-item {{ request()->is('admin/users*') ? 'is-active' : '' }}">
      <span class="idv-nav-icon"><i class="fas fa-user"></i></span>
      <span class="idv-nav-text">Users</span>
    </a>
  @endcan

  @can('role_access')
    <a href="{{ route('admin.roles.index') }}"
       class="idv-nav-item {{ request()->is('admin/roles*') ? 'is-active' : '' }}">
      <span class="idv-nav-icon"><i class="fas fa-briefcase"></i></span>
      <span class="idv-nav-text">Roles</span>
    </a>
  @endcan

  @can('permission_access')
    <a href="{{ route('admin.permissions.index') }}"
       class="idv-nav-item {{ request()->is('admin/permissions*') ? 'is-active' : '' }}">
      <span class="idv-nav-icon"><i class="fas fa-unlock-alt"></i></span>
      <span class="idv-nav-text">Permissions</span>
    </a>
  @endcan

  @can('audit_log_access')
    <a href="{{ route('admin.audit-logs.index') }}"
       class="idv-nav-item {{ request()->is('admin/audit-logs*') ? 'is-active' : '' }}">
      <span class="idv-nav-icon"><i class="fas fa-file-alt"></i></span>
      <span class="idv-nav-text">Audit Logs</span>
    </a>
  @endcan
@endcan

@if(file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
  @can('profile_password_edit')
    <div class="idv-sidebar-divider"></div>
    <a href="{{ route('profile.password.edit') }}"
       class="idv-nav-item {{ request()->is('profile/password*') ? 'is-active' : '' }}">
      <span class="idv-nav-icon"><i class="fas fa-key"></i></span>
      <span class="idv-nav-text">{{ trans('global.change_password') }}</span>
    </a>
  @endcan
@endif

<div class="idv-sidebar-divider"></div>

<a href="#" class="idv-nav-item"
   onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
  <span class="idv-nav-icon"><i class="fas fa-sign-out-alt"></i></span>
  <span class="idv-nav-text">{{ trans('global.logout') }}</span>
</a>
