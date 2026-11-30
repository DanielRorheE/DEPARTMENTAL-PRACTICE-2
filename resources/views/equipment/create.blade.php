@extends('layouts.app')

@section('title', 'Add Equipment')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Equipment CRUD</span>
            <h1>Add equipment</h1>
            <p>All fields are validated on the server. Invalid submissions return your entered values for correction.</p>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2>New equipment record</h2>
                <p>Fields marked with * are required.</p>
            </div>
        </div>
        <div class="card-body">
            @include('equipment._form', [
                'equipment' => null,
                'action' => route('equipment.store'),
                'method' => 'POST',
                'submitLabel' => 'Save equipment',
                'cancelRoute' => route('equipment.index'),
            ])
        </div>
    </section>
@endsection
