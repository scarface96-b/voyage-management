@extends('layouts.admin')

@section('title', 'Voyages')

@section('page-title', 'Voyages Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div class="flex items-center space-x-4">
        <h3 class="text-lg font-medium text-gray-900">All Voyages</h3>
        <span class="bg-gray-100 text-gray-800 text-sm px-2 py-1 rounded-full">{{ $voyages->total() }} total</span>
    </div>
    @if(auth()->user()->role->name === 'admin')
    <a href="{{ route('voyages.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        New Voyage
    </a>
    @endif
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow mb-6 p-4">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">All Statuses</option>
                <option value="initial" {{ request('status') === 'initial' ? 'selected' : '' }}>Initial</option>
                <option value="attribue" {{ request('status') === 'attribue' ? 'selected' : '' }}>Assigned</option>
                <option value="recu_attribution" {{ request('status') === 'recu_attribution' ? 'selected' : '' }}>Assignment Received</option>
                <option value="decrochage" {{ request('status') === 'decrochage' ? 'selected' : '' }}>Unloading</option>
                <option value="reception_cmr" {{ request('status') === 'reception_cmr' ? 'selected' : '' }}>CMR Reception</option>
                <option value="complet" {{ request('status') === 'complet' ? 'selected' : '' }}>Complete</option>
            </select>
        </div>
        <div>
            <label for="type_voyage" class="block text-sm font-medium text-gray-700">Type</label>
            <select name="type_voyage" id="type_voyage" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">All Types</option>
                <option value="aller" {{ request('type_voyage') === 'aller' ? 'selected' : '' }}>One Way</option>
                <option value="retour" {{ request('type_voyage') === 'retour' ? 'selected' : '' }}>Return</option>
                <option value="aller-retour" {{ request('type_voyage') === 'aller-retour' ? 'selected' : '' }}>Round Trip</option>
            </select>
        </div>
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Invoice ID, CMR..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Filter
            </button>
        </div>
    </form>
</div>

<!-- Voyages Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($voyages as $voyage)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $voyage->id_facture }}</div>
                        <div class="text-sm text-gray-500">CMR: {{ $voyage->n_cmr }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $voyage->date_recu->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $voyage->depart_place_type }}</div>
                        <div class="text-sm text-gray-500">→ {{ $voyage->arrive_place_type }}</div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst($voyage->type_voyage) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $voyage->sous_traitant->name ?? 'Not assigned' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @switch($voyage->status)
                                @case('initial') bg-gray-100 text-gray-800 @break
                                @case('attribue') bg-blue-100 text-blue-800 @break
                                @case('recu_attribution') bg-yellow-100 text-yellow-800 @break
                                @case('decrochage') bg-orange-100 text-orange-800 @break
                                @case('reception_cmr') bg-purple-100 text-purple-800 @break
                                @case('complet') bg-green-100 text-green-800 @break
                                @default bg-gray-100 text-gray-800
                            @endswitch">
                            {{ ucfirst(str_replace('_', ' ', $voyage->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${{ number_format($voyage->montant_vente, 2) }}</div>
                        <div class="text-sm text-gray-500">Cost: ${{ number_format($voyage->montant_achat, 2) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('voyages.show', $voyage) }}" class="text-blue-600 hover:text-blue-900" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(auth()->user()->role->name === 'admin')
                            <a href="{{ route('voyages.edit', $voyage) }}" class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endif
                            
                            @if(auth()->id() === $voyage->sous_traitant_id && in_array($voyage->status, ['attribue', 'recu_attribution', 'decrochage', 'reception_cmr']))
                            <a href="{{ route('voyages.cmr.show', $voyage) }}" class="text-purple-600 hover:text-purple-900" title="Upload CMR">
                                <i class="fas fa-upload"></i>
                            </a>
                            @endif
                            
                            @if($voyage->status === 'reception_cmr' && (auth()->user()->role->name === 'admin' || auth()->id() === $voyage->sous_traitant_id))
                            <form action="{{ route('voyages.validate-cmr', $voyage) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900" title="Validate CMR" onclick="return confirm('Validate CMR reception?')">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-ship text-4xl text-gray-300 mb-2"></i>
                            <p>No voyages found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($voyages->hasPages())
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $voyages->links() }}
    </div>
    @endif
</div>
@endsection
