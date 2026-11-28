
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('guarantors.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-semibold app-muted hover:text-navy-700">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to customers
            </a>

            <h1 class="text-2xl font-extrabold">Register guarantor</h1>
            <p class="mt-1 text-sm app-muted">
                Capture the guarantor's details and link them to a customer.
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-bold">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guarantors.store') }}" method="POST">
        @csrf
        @include('guarantors._form')
    </form>

</div>
@endsection
