@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-md">
    <h1 class="text-2xl font-bold mb-6">Validate CMR Reception</h1>

    <form action="{{ route('voyages.validate-cmr', ['voyage' => $voyage->id, 'type' => 'cmr1']) }}" method="POST" class="mb-6">
        @csrf
        <p class="mb-2">Validate CMR 1 Reception</p>
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Validate CMR 1</button>
    </form>

    <form action="{{ route('voyages.validate-cmr', ['voyage' => $voyage->id, 'type' => 'cmr2']) }}" method="POST">
        @csrf
        <p class="mb-2">Validate CMR 2 Reception</p>
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Validate CMR 2</button>
    </form>
</div>
@endsection
