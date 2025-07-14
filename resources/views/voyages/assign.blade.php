@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-3xl">
    <h1 class="text-2xl font-bold mb-6">Assign Voyage to Subcontractor</h1>

    <form action="{{ route('voyages.assign', $voyage) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded shadow">
        @csrf

        <div>
            <label for="sous_traitant_id" class="block font-semibold mb-2">Select Subcontractor</label>
            <select name="sous_traitant_id" id="sous_traitant_id" class="w-full border rounded p-2" required>
                <option value="">-- Select --</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}" {{ old('sous_traitant_id') == $driver->id ? 'selected' : '' }}>
                        {{ $driver->name }} ({{ $driver->email }})
                    </option>
                @endforeach
            </select>
            @error('sous_traitant_id')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="attachments" class="block font-semibold mb-2">Attachments (PDF, JPG, PNG)</label>
            <input type="file" name="attachments[]" id="attachments" multiple accept=".pdf,.jpg,.jpeg,.png" class="w-full border rounded p-2" />
            @error('attachments.*')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Assign Voyage</button>
        </div>
    </form>
</div>
@endsection
