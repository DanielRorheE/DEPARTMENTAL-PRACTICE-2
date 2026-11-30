@extends('layouts.app')

@section('title', 'Edit Equipment')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Equipment CRUD</span>
            <h1>Edit equipment</h1>
            <p>Update the saved specification for <strong>{{ $equipment->equipment_name }}</strong>.</p>
        </div>
        <div class="heading-actions">
            <a class="btn btn-secondary" href="{{ route('equipment.show', $equipment) }}">View record</a>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2>Record #{{ $equipment->id }}</h2>
                <p>Created {{ $equipment->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>
        <div class="card-body">
            @include('equipment._form', [
                'equipment' => $equipment,
                'action' => route('equipment.update', $equipment),
                'method' => 'PUT',
                'submitLabel' => 'Update equipment',
                'cancelRoute' => route('equipment.index'),
            ])
        </div>
    </section>
@endsection
