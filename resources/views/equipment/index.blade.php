@extends('layouts.app')

@section('title', 'Equipment Inventory')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Inventory management</span>
            <h1>Pickleball equipment</h1>
            <p>Add, review, update, and delete the equipment records you own. Reports are generated from these same saved records.</p>
        </div>
        <div class="heading-actions">
            <a class="btn btn-secondary" href="{{ route('reports.index') }}">View reports</a>
            <a class="btn btn-primary" href="{{ route('equipment.create') }}">+ Add equipment</a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="card stat-card">
            <div class="stat-label">Total records</div>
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
            <div class="stat-label">Categories in use</div>
            <div class="stat-value">{{ count(array_filter($summary['categories'])) }}</div>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2>Equipment records</h2>
                <p>{{ $equipment->total() }} record{{ $equipment->total() === 1 ? '' : 's' }} found</p>
            </div>
            <form method="GET" action="{{ route('equipment.index') }}" class="search-bar">
                <input
                    class="input"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name or description"
                    aria-label="Search equipment"
                >
                <button type="submit" class="btn btn-secondary">Search</button>
                @if (request()->filled('search'))
                    <a class="btn btn-ghost" href="{{ route('equipment.index') }}">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Equipment name</th>
                        <th>Category</th>
                        <th>Unit price</th>
                        <th>Availability</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipment as $item)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $item->equipment_name }}</div>
                                <div class="cell-muted">ID #{{ $item->id }} · Added {{ $item->created_at->format('M d, Y') }}</div>
                            </td>
                            <td><span class="badge badge-neutral">{{ $item->category_label }}</span></td>
                            <td class="cell-price">${{ number_format((float) $item->unit_price, 2) }}</td>
                            <td>
                                <span class="badge {{ $item->availability_status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                                    {{ $item->availability_label }}
                                </span>
                            </td>
                            <td class="cell-muted">{{ $item->updated_at->format('M d, Y') }}</td>
                            <td>
                                <div class="cell-actions">
                                    <a class="btn btn-secondary btn-sm" href="{{ route('equipment.show', $item) }}">View</a>
                                    <a class="btn btn-ghost btn-sm" href="{{ route('equipment.edit', $item) }}">Edit</a>
                                    <form class="delete-form" method="POST" action="{{ route('equipment.destroy', $item) }}" onsubmit="return confirm('Delete this equipment record? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">◇</div>
                                    <h3>No equipment records yet</h3>
                                    <p>Add your first paddle, ball, net, or accessory to begin building the inventory.</p>
                                    <a class="btn btn-primary" href="{{ route('equipment.create') }}">Add equipment</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($equipment->hasPages())
            <div class="pagination">{{ $equipment->links() }}</div>
        @endif
    </section>
@endsection
