
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <a href="{{ route('guarantors.show', $guarantor) }}"
           class="mb-3 inline-flex items-center gap-2 text-sm font-semibold app-muted hover:text-navy-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to guarantor
        </a>

        <h1 class="text-2xl font-extrabold">Edit guarantor</h1>
        <p class="mt-1 text-sm app-muted">
            Update the guarantor's personal, contact and financial details.
        </p>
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

    <form action="{{ route('guarantors.update', $guarantor) }}" method="POST">
        @csrf
        @method('PUT')

        @include('guarantors._form')
    </form>

</div>
@endsection
