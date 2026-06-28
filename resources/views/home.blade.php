@extends('layouts.admin')
@section('content')

{{-- Page Header --}}
<div class="idv-page-header">
  <div>
    <h1 class="idv-page-title">Dashboard</h1>
    <p class="idv-page-subtitle">Project One IDV Beta — Uganda Data Collection Platform</p>
  </div>
  <div class="idv-page-actions">
    <a href="{{ route('admin.reports.index') }}" class="btn btn-sm idv-btn-outline">
      <i class="fas fa-download mr-1"></i> Export Summary
    </a>
  </div>
</div>

{{-- KPI Cards --}}
<div class="idv-kpi-grid">
  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#DBEAFE;">
      <i class="fas fa-house-user" style="color:#2563A8;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($totalHouseholds ?? 0) }}</div>
      <div class="idv-kpi-label">Total Households</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#EDE9FE;">
      <i class="fas fa-users" style="color:#7C3AED;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($totalIndividuals ?? 0) }}</div>
      <div class="idv-kpi-label">Total Individuals</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#DCFCE7;">
      <i class="fas fa-vote-yea" style="color:#1A7A4A;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($newVoters ?? 0) }}</div>
      <div class="idv-kpi-label">New Voters</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#CCFBF1;">
      <i class="fas fa-user-check" style="color:#0F766E;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($oldVoters ?? 0) }}</div>
      <div class="idv-kpi-label">Old Voters</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#DBEAFE;">
      <i class="fas fa-id-card" style="color:#2563A8;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($withNin ?? 0) }}</div>
      <div class="idv-kpi-label">People with NIN</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#FFEDD5;">
      <i class="fas fa-id-card-alt" style="color:#C2410C;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($withoutNin ?? 0) }}</div>
      <div class="idv-kpi-label">People without NIN</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#FEF9C3;">
      <i class="fas fa-sync-alt" style="color:#A16207;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($pendingSync ?? 0) }}</div>
      <div class="idv-kpi-label">Pending Sync</div>
    </div>
  </div>

  <div class="idv-kpi-card">
    <div class="idv-kpi-icon" style="background:#FEE2E2;">
      <i class="fas fa-flag" style="color:#B91C1C;"></i>
    </div>
    <div class="idv-kpi-body">
      <div class="idv-kpi-value">{{ number_format($flaggedRecords ?? 0) }}</div>
      <div class="idv-kpi-label">Flagged Records</div>
    </div>
  </div>
</div>

{{-- Charts Row 1 --}}
<div class="idv-chart-grid">
  <div class="idv-chart-card">
    <div class="idv-chart-header">
      <h3 class="idv-chart-title">Age Group Distribution</h3>
    </div>
    <div class="idv-chart-body">
      <canvas id="ageChart" height="260"></canvas>
    </div>
  </div>

  <div class="idv-chart-card">
    <div class="idv-chart-header">
      <h3 class="idv-chart-title">Sex Breakdown</h3>
    </div>
    <div class="idv-chart-body">
      <canvas id="sexChart" height="260"></canvas>
    </div>
  </div>

  <div class="idv-chart-card">
    <div class="idv-chart-header">
      <h3 class="idv-chart-title">Education Levels</h3>
    </div>
    <div class="idv-chart-body">
      <canvas id="educationChart" height="260"></canvas>
    </div>
  </div>

  <div class="idv-chart-card">
    <div class="idv-chart-header">
      <h3 class="idv-chart-title">Household Status</h3>
    </div>
    <div class="idv-chart-body">
      <canvas id="statusChart" height="260"></canvas>
    </div>
  </div>

  <div class="idv-chart-card">
    <div class="idv-chart-header">
      <h3 class="idv-chart-title">Employment Status</h3>
    </div>
    <div class="idv-chart-body">
      <canvas id="employmentChart" height="260"></canvas>
    </div>
  </div>

  <div class="idv-chart-card">
    <div class="idv-chart-header">
      <h3 class="idv-chart-title">Enumerator Performance (Today)</h3>
    </div>
    <div class="idv-chart-body">
      <canvas id="enumeratorChart" height="260"></canvas>
    </div>
  </div>
</div>

{{-- GPS Coverage Table --}}
<div class="idv-chart-card" style="margin-bottom:24px;">
  <div class="idv-chart-header">
    <h3 class="idv-chart-title">GPS Coverage by District</h3>
  </div>
  <div class="table-responsive">
    <table class="table table-sm idv-gps-table mb-0">
      <thead>
        <tr>
          <th>District</th>
          <th>Households</th>
          <th>With GPS</th>
          <th>Lat Range</th>
          <th>Lng Range</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($gpsCoverage ?? []) as $g)
          <tr>
            <td class="idv-cell-primary">{{ optional($g->district)->name ?? '—' }}</td>
            <td>{{ $g->total }}</td>
            <td>{{ $g->with_gps }}</td>
            <td class="idv-cell-secondary">
              {{ $g->min_lat !== null ? number_format($g->min_lat, 4).' – '.number_format($g->max_lat, 4) : '—' }}
            </td>
            <td class="idv-cell-secondary">
              {{ $g->min_lng !== null ? number_format($g->min_lng, 4).' – '.number_format($g->max_lng, 4) : '—' }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <div class="idv-empty-state" style="padding:40px;">
                <div class="idv-empty-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h4 class="idv-empty-title">No GPS data yet</h4>
                <p class="idv-empty-message">GPS coordinates will appear here once enumerators capture location data.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var palette = {
    navy:   '#1A3C5E',
    blue:   '#2563A8',
    gold:   '#E8A020',
    green:  '#1A7A4A',
    teal:   '#0F766E',
    purple: '#7C3AED',
    orange: '#C2410C',
    red:    '#B91C1C',
    grid:   '#F1F5F9',
    text:   '#64748B',
  };

  var defaultOpts = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
      legend: { labels: { color: palette.text, font: { family: 'Inter', size: 12 } } }
    },
    scales: {
      x: { grid: { color: palette.grid }, ticks: { color: palette.text, font: { family: 'Inter', size: 11 } } },
      y: { grid: { color: palette.grid }, ticks: { color: palette.text, font: { family: 'Inter', size: 11 } } }
    }
  };

  // Age Distribution
  var ageData = @json($ageGroupDistribution ?? []);
  if (ageData.length) {
    new Chart(document.getElementById('ageChart'), {
      type: 'bar',
      data: {
        labels: ageData.map(d => d.age_group),
        datasets: [{ label: 'Individuals', data: ageData.map(d => d.count),
          backgroundColor: palette.blue, borderRadius: 4 }]
      },
      options: { ...defaultOpts, indexAxis: 'y' }
    });
  }

  // Sex Breakdown
  var sexData = @json($sexBreakdown ?? []);
  if (sexData.length) {
    new Chart(document.getElementById('sexChart'), {
      type: 'doughnut',
      data: {
        labels: sexData.map(d => d.sex),
        datasets: [{ data: sexData.map(d => d.count),
          backgroundColor: [palette.navy, palette.gold],
          borderWidth: 0, hoverOffset: 4 }]
      },
      options: {
        responsive: true, cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { color: palette.text, font: { family: 'Inter' } } } }
      }
    });
  }

  // Education Levels
  var eduData = @json($educationLevels ?? []);
  if (eduData.length) {
    new Chart(document.getElementById('educationChart'), {
      type: 'bar',
      data: {
        labels: eduData.map(d => d.education_level),
        datasets: [{ label: 'Count', data: eduData.map(d => d.count),
          backgroundColor: palette.teal, borderRadius: 4 }]
      },
      options: { ...defaultOpts, indexAxis: 'y' }
    });
  }

  // Household Status
  var statusData = @json($householdStatus ?? []);
  if (statusData.length) {
    new Chart(document.getElementById('statusChart'), {
      type: 'bar',
      data: {
        labels: statusData.map(d => d.status),
        datasets: [{ label: 'Households', data: statusData.map(d => d.count),
          backgroundColor: palette.gold, borderRadius: 4 }]
      },
      options: defaultOpts
    });
  }

  // Employment Status
  var employmentData = @json($employmentStatus ?? []);
  if (employmentData.length) {
    new Chart(document.getElementById('employmentChart'), {
      type: 'doughnut',
      data: {
        labels: employmentData.map(d => d.employment_status),
        datasets: [{ data: employmentData.map(d => d.count),
          backgroundColor: [palette.blue, palette.green, palette.gold, palette.red, palette.purple, palette.teal],
          borderWidth: 0, hoverOffset: 4 }]
      },
      options: {
        responsive: true, cutout: '55%',
        plugins: { legend: { position: 'bottom', labels: { color: palette.text, font: { family: 'Inter', size: 11 } } } }
      }
    });
  }

  // Enumerator Performance
  var enumData = @json($enumeratorPerformance ?? []);
  if (enumData.length) {
    var bgColors = enumData.map((d, i) => i === 0 ? palette.gold : palette.blue);
    new Chart(document.getElementById('enumeratorChart'), {
      type: 'bar',
      data: {
        labels: enumData.map(d => d.name),
        datasets: [{ label: 'Records today', data: enumData.map(d => d.households_count),
          backgroundColor: bgColors, borderRadius: 4 }]
      },
      options: { ...defaultOpts, indexAxis: 'y' }
    });
  }
});
</script>
@endsection
