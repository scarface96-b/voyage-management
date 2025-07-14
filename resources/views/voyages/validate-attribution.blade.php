@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-xl">
    <h1 class="text-2xl font-bold mb-6">Validate Attribution</h1>

    <form action="{{ route('voyages.validate-attribution', $voyage) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <p>Are you sure you want to validate the attribution of this voyage?</p>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('voyages.show', $voyage) }}" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</a>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Validate</button>
        </div>
    </form>
</div>
@endsection
