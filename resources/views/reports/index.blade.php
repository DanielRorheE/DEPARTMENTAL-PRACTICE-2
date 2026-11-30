@extends('layouts.app')

@section('title', 'Equipment Reports')

@section('content')
    @php
        $exportParams = array_filter($filters, fn ($value) => $value !== '');
        $reportTypes = [
            'all' => 'All records',
            'available' => 'Available Equipment',
            'unavailable' => 'Unavailable Equipment',
            'category' => 'Equipment by Category',
            'price-list' => 'Equipment Price List',
        ];
    @endphp

    <div class="page-heading">
        <div>
            <span class="eyebrow">Reports module</span>
            <h1>Equipment reports</h1>
            <p>Reports use saved inventory records only. Combine the category and availability filters, then export exactly what you see.</p>
        </div>
        <div class="heading-actions">
            <a class="btn btn-secondary" href="{{ route('equipment.index') }}">Back to inventory</a>
            <a class="btn btn-primary" href="{{ route('reports.pdf', $exportParams) }}">Export PDF</a>
            <a class="btn btn-teal" href="{{ route('reports.excel', $exportParams) }}">Export Excel</a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="card stat-card">
            <div class="stat-label">Saved records</div>
            <div class="stat-value">{{ $summary['total'] }}</div>
        </div>
        <div class="card stat-card teal">
            <div class="stat-label">Available</div>
            <div class="stat-value">{{ $summary['available'] }}</div>
        </div>
        <div class="card stat-card rose">
            <div class="stat-label">Unavailable</div>
            <div class="stat-value">{{ $summary['unavailable'] }}</div>
        </div>
        <div class="card stat-card amber">
            <div class="stat-label">Current result</div>
            <div class="stat-value">{{ $equipment->count() }}</div>
        </div>
    </div>

    <section class="card" style="margin-bottom: 22px;">
        <div class="card-header">
            <div>
                <h2>Choose a report</h2>
                <p>Quick views map to the four required report types.</p>
            </div>
        </div>
        <div class="card-body">
            <div class="report-tabs">
                @foreach ($reportTypes as $type => $label)
                    <a
                        class="report-tab {{ $filters['report'] === $type ? 'active' : '' }}"
                        href="{{ route('reports.index', array_filter(['report' => $type, 'category' => $filters['category'], 'availability' => $filters['availability']], fn ($value) => $value !== '')) }}"
                    >{{ $label }}</a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('reports.index') }}">
                <input type="hidden" name="report" value="{{ $filters['report'] }}">

                <div class="filter-bar">
                    <div class="field">
                        <label class="field-label" for="category">Category</label>
                        <select class="select" id="category" name="category">
                            <option value="">All categories</option>
                            @foreach (\App\Models\Equipment::CATEGORIES as $category)
                                <option value="{{ $category }}" {{ $filters['category'] === $category ? 'selected' : '' }}>
                                    {{ ucfirst($category) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="field-label" for="availability">Availability status</label>
                        <select class="select" id="availability" name="availability">
                            <option value="">Any status</option>
                            @foreach (\App\Models\Equipment::AVAILABILITY_STATUSES as $status)
                                <option value="{{ $status }}" {{ $filters['availability'] === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="field-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Apply filters</button>
                    </div>

                    <div class="field">
                        <label class="field-label">&nbsp;</label>
                        <a class="btn btn-secondary" href="{{ route('reports.index') }}">Reset filters</a>
                    </div>

                    <div class="field">
                        <label class="field-label">&nbsp;</label>
                        <span class="export-note">Filters also apply to exports.</span>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2>{{ $title }}</h2>
                <p>{{ $equipment->count() }} matching record{{ $equipment->count() === 1 ? '' : 's' }}</p>
            </div>
            <div class="filter-summary">
                <span>Active filters:</span>
                <span class="badge badge-neutral">{{ $title }}</span>
                @if ($filters['category'] !== '')
                    <span class="badge badge-amber">{{ ucfirst($filters['category']) }}</span>
                @endif
                @if ($filters['availability'] !== '')
                    <span class="badge {{ $filters['availability'] === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                        {{ ucfirst($filters['availability']) }}
                    </span>
                @endif
            </div>
        </div>

        @if ($equipment->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">⌕</div>
                <h3>No records match the selected filters</h3>
                <p>Try a different category or availability status, or reset the filters to see all saved equipment.</p>
                <a class="btn btn-secondary" href="{{ route('reports.index') }}">Reset filters</a>
            </div>
        @else
            @php($currentCategory = null)
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            @foreach ($headers as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($equipment as $item)
                            @if ($filters['report'] === 'category' && $currentCategory !== $item->category)
                                @php($currentCategory = $item->category)
                                <tr class="group-row">
                                    <td colspan="{{ count($headers) }}">{{ $item->category_label }}</td>
                                </tr>
                            @endif
                            <tr>
                                @foreach ($headers as $header)
                                    <td>
                                        @switch($header)
                                            @case('Equipment Name')
                                                <div class="cell-title">{{ $item->equipment_name }}</div>
                                                <div class="cell-muted">Record #{{ $item->id }}</div>
                                                @break
                                            @case('Category')
                                                <span class="badge badge-neutral">{{ $item->category_label }}</span>
                                                @break
                                            @case('Unit Price')
                                                <span class="cell-price">${{ number_format((float) $item->unit_price, 2) }}</span>
                                                @break
                                            @case('Availability Status')
                                                <span class="badge {{ $item->availability_status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                                                    {{ $item->availability_label }}
                                                </span>
                                                @break
                                            @case('Description')
                                                <span class="cell-muted" style="max-width: none;">{{ \Illuminate\Support\Str::limit($item->description, 130) }}</span>
                                                @break
                                        @endswitch
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
