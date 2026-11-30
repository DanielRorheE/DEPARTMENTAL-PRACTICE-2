<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #14213d; font-size: 10px; margin: 30px 26px; }
        .header { border-bottom: 3px solid #4255d4; padding-bottom: 12px; margin-bottom: 16px; }
        .brand { font-size: 17px; font-weight: bold; color: #4255d4; }
        .subtitle { color: #536179; margin-top: 4px; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #536179; margin-bottom: 14px; }
        .filters { background: #f1f3ff; border: 1px solid #d3d8ff; padding: 8px 10px; margin-bottom: 14px; }
        .filters span { display: inline-block; margin-right: 16px; font-weight: bold; color: #2f3fa8; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4255d4; color: #ffffff; text-align: left; padding: 7px 8px; font-size: 9px; text-transform: uppercase; }
        td { padding: 6px 8px; border-bottom: 1px solid #e3e7f0; vertical-align: top; }
        tr:nth-child(even) td { background: #fafbfe; }
        .right { text-align: right; }
        .badge { padding: 2px 6px; border-radius: 8px; background: #e5f7f4; color: #0b7f74; font-weight: bold; }
        .badge.off { background: #ffedf0; color: #a32f40; }
        .empty { padding: 24px; text-align: center; color: #536179; background: #fafbfe; border: 1px solid #e3e7f0; }
        .footer { margin-top: 18px; padding-top: 8px; border-top: 1px solid #e3e7f0; color: #536179; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Pickleball Equipment Inventory Management System</div>
        <div class="subtitle">Administrator report · saved equipment records only</div>
    </div>

    <h1>{{ $title }}</h1>
    <div class="meta">
        Generated {{ $generatedAt->format('M d, Y h:i A') }} · {{ count($rows) }} record{{ count($rows) === 1 ? '' : 's' }}
    </div>

    <div class="filters">
        @foreach ($filters as $label => $value)
            <span>{{ $label }}: {{ $value }}</span>
        @endforeach
    </div>

    @if (empty($rows))
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    @foreach ($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        @foreach ($headers as $header)
                            <td>
                                @if ($header === 'Unit Price')
                                    ${{ number_format((float) $row[$header], 2) }}
                                @elseif ($header === 'Availability Status')
                                    <span class="badge {{ $row[$header] === 'Unavailable' ? 'off' : '' }}">{{ $row[$header] }}</span>
                                @else
                                    {{ $row[$header] }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Export reflects the active category and availability filters. Inventory scope: pickleball equipment only.
    </div>
</body>
</html>
