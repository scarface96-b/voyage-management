@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-8 py-10">
    <h1 class="text-5xl font-extrabold mb-12 text-gray-900">Dashboard</h1>

    <div class="flex flex-wrap gap-10 mb-16">
        <a href="{{ route('users.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-8 py-5 rounded-lg shadow-lg flex items-center gap-4 transition">
            <i class="fas fa-user-plus text-2xl"></i> <span class="text-xl font-semibold">Create New User</span>
        </a>
        <a href="{{ route('voyages.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-5 rounded-lg shadow-lg flex items-center gap-4 transition">
            <i class="fas fa-plus-circle text-2xl"></i> <span class="text-xl font-semibold">Create New Voyage</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-12 mb-20">
        <div class="bg-white shadow-2xl rounded-3xl p-10 flex flex-col items-center">
            <div class="bg-blue-100 text-blue-600 rounded-full p-6 mb-6">
                <i class="fas fa-ship text-5xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-3">Total Voyages</h2>
            <p class="text-6xl font-extrabold text-blue-700">{{ $totalVoyages }}</p>
        </div>
        <div class="bg-white shadow-2xl rounded-3xl p-10 flex flex-col items-center">
            <div class="bg-green-100 text-green-600 rounded-full p-6 mb-6">
                <i class="fas fa-users text-5xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-3">Total Users</h2>
            <p class="text-6xl font-extrabold text-green-700">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white shadow-2xl rounded-3xl p-10 flex flex-col items-center">
            <div class="bg-purple-100 text-purple-600 rounded-full p-6 mb-6">
                <i class="fas fa-user-tie text-5xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-3">Total Clients</h2>
            <p class="text-6xl font-extrabold text-purple-700">{{ $totalClients }}</p>
        </div>
    </div>

    <div class="bg-white shadow-2xl rounded-3xl p-12 overflow-x-auto">
        <h2 class="text-4xl font-extrabold mb-10 text-gray-900">Recent Voyages</h2>
        @if($recentVoyages->isEmpty())
            <p class="text-gray-700 text-lg">No recent voyages found.</p>
        @else
            <table class="min-w-full border border-gray-300 rounded-2xl overflow-hidden">
                <thead>
                    <tr class="bg-gray-100 text-gray-900 text-left">
                        <th class="py-5 px-8 border-b font-semibold">ID Voyage</th>
                        <th class="py-5 px-8 border-b font-semibold">Date Reçu</th>
                        <th class="py-5 px-8 border-b font-semibold">Tracteur Matricule</th>
                        <th class="py-5 px-8 border-b font-semibold">Status</th>
                        <th class="py-5 px-8 border-b font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentVoyages as $voyage)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="py-4 px-8 border-b">{{ $voyage->id_voyage ?? $voyage->id }}</td>
                        <td class="py-4 px-8 border-b">{{ $voyage->date_recu->format('Y-m-d') }}</td>
                        <td class="py-4 px-8 border-b">{{ $voyage->tracteur_matricule }}</td>
                        <td class="py-4 px-8 border-b">
                            <span class="px-5 py-3 rounded-full text-base font-semibold
                                @if($voyage->status === 'completed') bg-green-100 text-green-700
                                @elseif($voyage->status === 'pending') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($voyage->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-8 border-b flex gap-6">
                            <a href="{{ route('voyages.edit', $voyage->id) }}" class="text-blue-600 hover:underline font-semibold">Edit</a>
                            <form action="{{ route('voyages.destroy', $voyage->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this voyage?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-semibold">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-10">
                @if(method_exists($recentVoyages, 'links'))
                    {{ $recentVoyages->links() }}
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
