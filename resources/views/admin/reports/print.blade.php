<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * { font-family: DejaVu Sans, Arial, sans-serif; }
        body { margin: 24px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 2px; }
        .meta { font-size: 11px; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #bbb; padding: 4px 6px; text-align: left; }
        thead th { background: #f0f2f5; }
        tbody tr:nth-child(even) { background: #fafbfc; }
        .toolbar { margin-bottom: 16px; }
        @media print { .toolbar { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>
    <h1>Project One IDV — {{ $title }}</h1>
    <div class="meta">
        Generated {{ $generatedAt }} &middot; {{ count($rows) }} record(s)
        @if(!empty($filters))
            &middot; Filters: {{ collect($filters)->map(fn($v,$k) => $k.'='.$v)->implode(', ') }}
        @endif
    </div>

    @if(count($rows) === 0)
        <p>No records match the selected filters.</p>
    @else
        <table>
            <thead>
                <tr>@foreach($headings as $h)<th>{{ $h }}</th>@endforeach</tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>@foreach($headings as $h)<td>{{ is_array($row[$h] ?? '') ? implode(', ', $row[$h]) : ($row[$h] ?? '') }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
