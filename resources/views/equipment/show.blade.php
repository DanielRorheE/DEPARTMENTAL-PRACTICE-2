@extends('layouts.app')

@section('title', 'View Equipment')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Equipment details</span>
            <h1>{{ $equipment->equipment_name }}</h1>
            <p>Saved record #{{ $equipment->id }} owned by {{ $equipment->user->name }}.</p>
        </div>
        <div class="heading-actions">
            <a class="btn btn-secondary" href="{{ route('equipment.index') }}">Back to list</a>
            <a class="btn btn-primary" href="{{ route('equipment.edit', $equipment) }}">Edit record</a>
        </div>
    </div>

    <div class="detail-grid">
        <section class="card">
            <div class="card-header">
                <h2>Specification</h2>
            </div>
            <div class="card-body">
                <dl class="detail-list">
                    <div><dt>Equipment name</dt><dd>{{ $equipment->equipment_name }}</dd></div>
                    <div><dt>Category</dt><dd><span class="badge badge-neutral">{{ $equipment->category_label }}</span></dd></div>
                    <div><dt>Unit price</dt><dd>${{ number_format((float) $equipment->unit_price, 2) }}</dd></div>
                    <div>
                        <dt>Availability</dt>
                        <dd>
                            <span class="badge {{ $equipment->availability_status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                                {{ $equipment->availability_label }}
                            </span>
                        </dd>
                    </div>
                    <div><dt>Added</dt><dd>{{ $equipment->created_at->format('M d, Y h:i A') }}</dd></div>
                    <div><dt>Last updated</dt><dd>{{ $equipment->updated_at->format('M d, Y h:i A') }}</dd></div>
                </dl>

                <div class="description-block">
                    <strong>Description:</strong><br>
                    {{ $equipment->description }}
                </div>
            </div>
        </section>

        <aside class="card">
            <div class="card-header">
                <h2>Manage record</h2>
            </div>
            <div class="card-body">
                <p class="field-hint" style="margin-top: 0;">Deleting a record removes it from the inventory and all reports.</p>
                <form method="POST" action="{{ route('equipment.destroy', $equipment) }}" onsubmit="return confirm('Delete this equipment record? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete this equipment</button>
                </form>
            </div>
        </aside>
    </div>
@endsection
