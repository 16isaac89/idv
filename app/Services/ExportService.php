<?php

namespace App\Services;

use App\Exports\ReportExport;
use App\Models\AuditLog;
use App\Models\ExportJob;
use App\Models\Household;
use App\Models\Individual;
use App\Models\User;
use App\Jobs\ExportReportJob;
use Illuminate\Support\Facades\DB;

/**
 * Builds location-scoped report datasets and dispatches queued exports.
 *
 * Every report is produced through buildReport(), which returns a ReportExport
 * (title + headings + rows). The same builder is used both for synchronous
 * browser downloads (ReportController) and for queued file generation
 * (ExportReportJob), so the two paths can never drift apart.
 */
class ExportService
{
    protected LocationScope $locationScope;

    /**
     * type => [label, builder method]
     *
     * @var array<string, array{0:string,1:string}>
     */
    public const REPORTS = [
        'households'          => ['Household Summary Report', 'householdsRows'],
        'individuals'         => ['Individual Demographic Report', 'individualsRows'],
        'voters'              => ['Voter & NIN Status Report', 'votersRows'],
        'vulnerability'       => ['Vulnerability Report', 'vulnerabilityRows'],
        'education'           => ['Education Report', 'educationRows'],
        'employment'          => ['Employment Report', 'employmentRows'],
        'enumerator_activity' => ['Enumerator Activity Report', 'enumeratorActivityRows'],
        'compliance'          => ['Approval / Compliance Report', 'complianceRows'],
        'sync_status'         => ['Sync Status Report', 'syncStatusRows'],
        'duplicates'          => ['Duplicate Detection Report', 'duplicatesRows'],
        'hierarchy'           => ['Administrative Hierarchy Report', 'hierarchyRows'],
        'audit_log'           => ['Audit Log Report', 'auditLogRows'],
    ];

    public function __construct()
    {
        $this->locationScope = new LocationScope();
    }

    public static function label(string $type): string
    {
        return self::REPORTS[$type][0] ?? ucfirst(str_replace('_', ' ', $type));
    }

    public static function types(): array
    {
        return array_keys(self::REPORTS);
    }

    /**
     * Produce a ready-to-render/export report for the given type.
     */
    public function buildReport(string $type, User $user, array $filters = []): ReportExport
    {
        if (!isset(self::REPORTS[$type])) {
            throw new \InvalidArgumentException('Unknown report type: ' . $type);
        }

        [$label, $method] = self::REPORTS[$type];
        $rows = $this->{$method}($user, $filters);

        return new ReportExport($label, $rows);
    }

    /**
     * Queue an export to disk and return the tracking record.
     */
    public function queueExport(string $type, User $user, array $filters = []): ExportJob
    {
        $format = $filters['format'] ?? 'csv';

        $job = ExportJob::create([
            'user_id'   => $user->id,
            'type'      => $type,
            'filters'   => $filters,
            'status'    => 'pending',
            'file_name' => $type . '_' . now()->format('Ymd_His') . '.' . $format,
        ]);

        ExportReportJob::dispatch($job);

        return $job;
    }

    /* ------------------------------------------------------------------ *
     |  Report row builders (each returns array<int, array<string,mixed>> |
     * ------------------------------------------------------------------ */

    protected function scopedHouseholds(User $user, array $filters)
    {
        $scope = $this->locationScope->forUser($user);
        $query = Household::query()->where($scope);

        foreach (['region_id', 'district_id', 'county_id', 'sub_county_id', 'parish_id', 'village_id', 'status'] as $field) {
            if (!empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }

    protected function householdsRows(User $user, array $filters): array
    {
        $households = $this->scopedHouseholds($user, $filters)
            ->with(['region', 'district', 'subCounty', 'parish', 'village', 'createdBy'])
            ->withCount('individuals')
            ->latest()
            ->get();

        return $households->map(fn ($h) => [
            'Household Code' => $h->household_code,
            'Head Name'      => $h->household_head_name,
            'Region'         => optional($h->region)->name,
            'District'       => optional($h->district)->name,
            'Sub-County'     => optional($h->subCounty)->name,
            'Parish'         => optional($h->parish)->name,
            'Village'        => optional($h->village)->name,
            'Members'        => $h->individuals_count,
            'Consent'        => $h->consent_captured ? 'Yes' : 'No',
            'Status'         => $h->status,
            'Sync Status'    => $h->sync_status,
            'Enumerator'     => optional($h->createdBy)->name ?? 'N/A',
            'Created At'     => optional($h->created_at)->toDateTimeString(),
        ])->all();
    }

    protected function scopedIndividuals(User $user, array $filters)
    {
        $scope = $this->locationScope->forUser($user);

        return Individual::query()
            ->with(['household.village', 'household.district'])
            ->whereHas('household', fn ($q) => $q->where($scope));
    }

    protected function individualsRows(User $user, array $filters): array
    {
        $individuals = $this->scopedIndividuals($user, $filters)->latest()->get();

        return $individuals->map(fn ($i) => [
            'Full Name'    => $i->full_name,
            'Sex'          => $i->sex,
            'Age'          => $i->age,
            'Age Group'    => $i->age_group,
            'Age Band'     => $i->age_band,
            'Relationship' => $i->relationship_to_head,
            'Education'    => $i->education_level,
            'Employment'   => $i->employment_status,
            'Health'       => $i->body_health_status,
            'Has NIN'      => $i->has_nin ? 'Yes' : 'No',
            'Voter'        => $i->voter_status ? 'Yes' : 'No',
            'District'     => optional($i->household->district ?? null)->name,
            'Village'      => optional($i->household->village ?? null)->name,
        ])->all();
    }

    protected function votersRows(User $user, array $filters): array
    {
        $voters = $this->scopedIndividuals($user, $filters)
            ->where('voter_status', true)
            ->when(!empty($filters['voter_category']), fn ($q) => $q->where('voter_category', $filters['voter_category']))
            ->get();

        return $voters->map(fn ($i) => [
            'Full Name'      => $i->full_name,
            'Sex'            => $i->sex,
            'Age'            => $i->age,
            'Voter Category' => $i->voter_category,
            'Has NIN'        => $i->has_nin ? 'Yes' : 'No',
            'District'       => optional($i->household->district ?? null)->name,
            'Village'        => optional($i->household->village ?? null)->name,
        ])->all();
    }

    protected function vulnerabilityRows(User $user, array $filters): array
    {
        $households = $this->scopedHouseholds($user, $filters)
            ->with(['district', 'village'])
            ->get();

        return $households->map(fn ($h) => [
            'Household Code'  => $h->household_code,
            'Head Name'       => $h->household_head_name,
            'District'        => optional($h->district)->name,
            'Village'         => optional($h->village)->name,
            'Household Size'  => $h->household_size,
            'Meals/Day'       => $h->meals_per_day,
            'Vulnerabilities' => is_array($h->vulnerability_indicators) ? implode('; ', $h->vulnerability_indicators) : '',
            'Water Source'    => $h->water_source,
            'Energy Source'   => $h->energy_source,
            'Land Tenure'     => $h->land_tenure,
        ])->all();
    }

    protected function educationRows(User $user, array $filters): array
    {
        $scope = $this->locationScope->forUser($user);

        $rows = Individual::query()
            ->whereHas('household', fn ($q) => $q->where($scope))
            ->select('education_level', DB::raw('count(*) as total'))
            ->groupBy('education_level')
            ->get();

        return $rows->map(fn ($r) => [
            'Education Level' => $r->education_level ?? 'Unspecified',
            'People'          => $r->total,
        ])->all();
    }

    protected function employmentRows(User $user, array $filters): array
    {
        $scope = $this->locationScope->forUser($user);

        $rows = Individual::query()
            ->whereHas('household', fn ($q) => $q->where($scope))
            ->select('employment_status', DB::raw('count(*) as total'))
            ->groupBy('employment_status')
            ->get();

        return $rows->map(fn ($r) => [
            'Employment Status' => $r->employment_status ?? 'Unspecified',
            'People'            => $r->total,
        ])->all();
    }

    protected function enumeratorActivityRows(User $user, array $filters): array
    {
        $enumerators = User::query()
            ->whereHas('roles', fn ($q) => $q->whereIn('title', ['Village Enumerator', 'village_enumerator']))
            ->withCount([
                'households',
                'households as approved_count' => fn ($q) => $q->where('status', 'approved'),
                'households as flagged_count' => fn ($q) => $q->where('status', 'flagged'),
                'households as today_count' => fn ($q) => $q->whereDate('created_at', today()),
            ])
            ->get();

        return $enumerators->map(function ($u) {
            $total = $u->households_count;
            return [
                'Enumerator'    => $u->name,
                'Email'         => $u->email,
                'Total'         => $total,
                'Approved'      => $u->approved_count,
                'Flagged'       => $u->flagged_count,
                'Today'         => $u->today_count,
                'Approval Rate' => $total > 0 ? round($u->approved_count / $total * 100, 1) . '%' : '0%',
            ];
        })->all();
    }

    protected function complianceRows(User $user, array $filters): array
    {
        $rows = $this->scopedHouseholds($user, $filters)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        return $rows->map(fn ($r) => [
            'Status' => $r->status,
            'Count'  => $r->total,
        ])->all();
    }

    protected function syncStatusRows(User $user, array $filters): array
    {
        $rows = $this->scopedHouseholds($user, $filters)
            ->select('sync_status', DB::raw('count(*) as total'))
            ->groupBy('sync_status')
            ->get();

        return $rows->map(fn ($r) => [
            'Sync Status' => $r->sync_status,
            'Count'       => $r->total,
        ])->all();
    }

    protected function duplicatesRows(User $user, array $filters): array
    {
        $scope = $this->locationScope->forUser($user);

        $dupHashes = Individual::query()
            ->whereNotNull('nin_hash')
            ->select('nin_hash', DB::raw('count(*) as total'))
            ->groupBy('nin_hash')
            ->havingRaw('count(*) > 1')
            ->pluck('nin_hash');

        if ($dupHashes->isEmpty()) {
            return [];
        }

        $individuals = Individual::query()
            ->with(['household.district', 'household.village'])
            ->whereIn('nin_hash', $dupHashes)
            ->whereHas('household', fn ($q) => $q->where($scope))
            ->get();

        return $individuals->map(fn ($i) => [
            'Full Name'    => $i->full_name,
            'NIN Hash'     => substr($i->nin_hash, 0, 10) . '…',
            'District'     => optional($i->household->district ?? null)->name,
            'Village'      => optional($i->household->village ?? null)->name,
            'Sync Status'  => $i->sync_status,
            'Created At'   => optional($i->created_at)->toDateTimeString(),
        ])->all();
    }

    protected function hierarchyRows(User $user, array $filters): array
    {
        $rows = $this->scopedHouseholds($user, $filters)
            ->with(['region', 'district', 'subCounty', 'parish', 'village'])
            ->get()
            ->groupBy('village_id')
            ->map(function ($group) {
                $h = $group->first();
                return [
                    'Region'     => optional($h->region)->name,
                    'District'   => optional($h->district)->name,
                    'Sub-County' => optional($h->subCounty)->name,
                    'Parish'     => optional($h->parish)->name,
                    'Village'    => optional($h->village)->name,
                    'Households' => $group->count(),
                ];
            })
            ->values();

        return $rows->all();
    }

    protected function auditLogRows(User $user, array $filters): array
    {
        $query = AuditLog::query()->with('user');

        if (!empty($filters['description'])) {
            $query->where('description', $filters['description']);
        }
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->limit(5000)->get()->map(fn ($log) => [
            'User'       => optional($log->user)->name ?? 'System',
            'Action'     => $log->description,
            'Record'     => class_basename($log->subject_type),
            'Record ID'  => $log->subject_id,
            'Host'       => $log->host,
            'Device'     => $log->device_id,
            'Created At' => optional($log->created_at)->toDateTimeString(),
        ])->all();
    }
}
