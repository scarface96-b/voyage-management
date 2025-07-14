@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-md">
    <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6 bg-white p-6 rounded shadow">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="block font-semibold mb-2">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full border rounded p-2" />
            @error('name')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block font-semibold mb-2">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full border rounded p-2" />
            @error('email')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block font-semibold mb-2">New Password (leave blank to keep current)</label>
            <input type="password" name="password" id="password" class="w-full border rounded p-2" />
            @error('password')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block font-semibold mb-2">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full border rounded p-2" />
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update Profile</button>
        </div>
    </form>
</div>
@endsection
