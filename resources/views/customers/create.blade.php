
@extends('layouts.app')

@section('title', 'Register Customer')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    @include('customers._form', [
        'formAction' => route('customers.store')
    ])
</div>
@endsection
