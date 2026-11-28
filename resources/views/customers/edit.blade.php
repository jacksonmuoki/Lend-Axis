
@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <div class="flex items-center gap-2 text-sm app-muted mb-2">
            <a href="{{ route('customers.index') }}" class="hover:underline">Customers</a>
            <span>/</span>
            <a href="{{ route('customers.show', $customer) }}" class="hover:underline">{{ $customer->customer_number }}</a>
            <span>/</span>
            <span>Edit</span>
        </div>
        <h1 class="text-2xl font-extrabold">Edit customer</h1>
        <p class="app-muted text-sm mt-1">Update {{ $customer->full_name }}'s information.</p>
    </div>

    @include('customers._form', [
        'formAction' => route('customers.update', $customer),
        'customer' => $customer
    ])
</div>
@endsection
