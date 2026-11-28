
@extends('layouts.app')

@section('title', 'Register Customer')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm app-muted mb-2">
                <a href="{{ route('customers.index') }}" class="hover:underline">Customers</a>
                <span>/</span>
                <span>Registration</span>
            </div>
            <h1 class="text-2xl font-extrabold">Register new customer</h1>
            <p class="app-muted text-sm mt-1">Capture personal, residential, employment and business information.</p>
        </div>
        <a href="{{ route('customers.index') }}" class="text-sm font-bold app-muted hover:underline">Back to customers</a>
    </div>

    @include('customers._form', [
        'formAction' => route('customers.store')
    ])
</div>
@endsection
