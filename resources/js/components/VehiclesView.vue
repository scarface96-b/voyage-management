<template>
  <div class="vehicles-view">
    <div class="sm:flex sm:items-center mb-6">
      <div class="sm:flex-auto">
        <h1 class="text-3xl font-bold text-gray-900">Vehicles</h1>
        <p class="mt-2 text-sm text-gray-700">Manage your fleet of vehicles</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button @click="$emit('create-vehicle')" class="inline-flex items-center justify-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:w-auto">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Vehicle
        </button>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg mb-6">
      <div class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label for="status-filter" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status-filter" v-model="filters.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
              <option value="">All Statuses</option>
              <option value="available">Available</option>
              <option value="in_use">In Use</option>
              <option value="maintenance">Maintenance</option>
              <option value="out_of_service">Out of Service</option>
            </select>
          </div>
          <div>
            <label for="type-filter" class="block text-sm font-medium text-gray-700">Type</label>
            <select id="type-filter" v-model="filters.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
              <option value="">All Types</option>
              <option value="truck">Truck</option>
              <option value="van">Van</option>
              <option value="trailer">Trailer</option>
              <option value="refrigerated">Refrigerated</option>
            </select>
          </div>
          <div>
            <label for="brand-filter" class="block text-sm font-medium text-gray-700">Brand</label>
            <select id="brand-filter" v-model="filters.brand" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
              <option value="">All Brands</option>
              <option v-for="brand in uniqueBrands" :key="brand" :value="brand">{{ brand }}</option>
            </select>
          </div>
          <div class="flex items-end">
            <button @click="clearFilters" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-md transition-colors">
              Clear Filters
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Vehicles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="vehicle in paginatedVehicles" :key="vehicle.id" class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
        <div class="px-4 py-5 sm:p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
              <div class="flex-shrink-0 h-12 w-12">
                <div :class="vehicle.owner_type === 'client' ? 'bg-green-500' : 'bg-blue-500'" class="h-12 w-12 rounded-lg flex items-center justify-center">
                  <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                    <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                  </svg>
                </div>
              </div>
              <div>
                <h3 class="text-lg font-medium text-gray-900">{{ vehicle.matricule || vehicle.name }}</h3>
                <p class="text-sm text-gray-500">{{ vehicle.brand }} {{ vehicle.model }}</p>
                <span v-if="vehicle.owner_type === 'client'" class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Client Vehicle
                </span>
                <span v-else class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  Company Vehicle
                </span>
              </div>
            </div>
            <span :class="getStatusClass(vehicle.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
              {{ getStatusText(vehicle.status) }}
            </span>
          </div>

          <div class="space-y-3">
            <div class="flex justify-between text-sm">
              <span class="text-gray-500">Type:</span>
              <span class="font-medium text-gray-900">{{ vehicle.type }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-500">Year:</span>
              <span class="font-medium text-gray-900">{{ vehicle.year || 'N/A' }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-500">Capacity:</span>
              <span class="font-medium text-gray-900">{{ vehicle.capacity || 'N/A' }}</span>
            </div>
            <div v-if="vehicle.last_maintenance" class="flex justify-between text-sm">
              <span class="text-gray-500">Last Maintenance:</span>
              <span class="font-medium text-gray-900">{{ formatDate(vehicle.last_maintenance) }}</span>
            </div>
            <div v-if="vehicle.next_maintenance" class="flex justify-between text-sm">
              <span class="text-gray-500">Next Maintenance:</span>
              <span class="font-medium" :class="isMaintenanceDue(vehicle.next_maintenance) ? 'text-red-600' : 'text-gray-900'">
                {{ formatDate(vehicle.next_maintenance) }}
              </span>
            </div>
          </div>

          <div class="mt-6 flex space-x-2">
            <button @click="$emit('edit-vehicle', vehicle)" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Edit
            </button>
            <button @click="viewVehicleDetails(vehicle)" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Details
            </button>
            <button @click="deleteVehicle(vehicle)" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
            <button @click="openActionsModal(vehicle)" class="bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 font-medium py-2 px-3 rounded-md text-sm transition-colors border border-gray-300">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="filteredVehicles.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No vehicles found</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by adding a new vehicle to your fleet.</p>
      <div class="mt-6">
        <button @click="$emit('create-vehicle')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Vehicle
        </button>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="totalPages > 1" class="mt-8 flex items-center justify-between">
      <div class="flex-1 flex justify-between sm:hidden">
        <button @click="previousPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50">
          Previous
        </button>
        <button @click="nextPage" :disabled="currentPage === totalPages" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50">
          Next
        </button>
      </div>
      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Showing
            <span class="font-medium">{{ (currentPage - 1) * itemsPerPage + 1 }}</span>
            to
            <span class="font-medium">{{ Math.min(currentPage * itemsPerPage, filteredVehicles.length) }}</span>
            of
            <span class="font-medium">{{ filteredVehicles.length }}</span>
            results
          </p>
        </div>
        <div>
          <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
            <button @click="previousPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50">
              <span class="sr-only">Previous</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
              </svg>
            </button>
            <button v-for="page in visiblePages" :key="page" @click="goToPage(page)" :class="page === currentPage ? 'bg-green-50 border-green-500 text-green-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium">
              {{ page }}
            </button>
            <button @click="nextPage" :disabled="currentPage === totalPages" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50">
              <span class="sr-only">Next</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
              </svg>
            </button>
          </nav>
        </div>
      </div>
    </div>

    <!-- Vehicle Details Modal -->
    <div v-if="showDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-6">
          <h3 class="text-lg font-medium text-gray-900">Détails du Véhicule</h3>
          <button @click="closeDetailsModal" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <div v-if="selectedVehicle" class="space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
              <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Informations de base</h4>
              
              <div>
                <label class="block text-sm font-medium text-gray-500">Nom</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedVehicle.name || selectedVehicle.matricule || 'N/A' }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Type</label>
                <p class="mt-1">
           <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ selectedVehicle.type || 'N/A' }}
                  </span>
                </p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Marque</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedVehicle.brand || 'N/A' }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Modèle</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedVehicle.model || 'N/A' }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Année</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedVehicle.year || 'N/A' }}</p>
              </div>
            </div>

            <div class="space-y-4">
              <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Informations techniques</h4>
              
              <div>
                <label class="block text-sm font-medium text-gray-500">Numéro d'immatriculation</label>
                <p class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 px-2 py-1 rounded">
                  {{ selectedVehicle.registration_number || selectedVehicle.license_plate || 'N/A' }}
                </p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Capacité</label>
                <p class="mt-1 text-sm text-gray-900">
                  {{ selectedVehicle.capacity ? selectedVehicle.capacity + ' tonnes' : 'N/A' }}
                </p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Type de carburant</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedVehicle.fuel_type || 'N/A' }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Statut</label>
                <p class="mt-1">
                  <span :class="getStatusClass(selectedVehicle.status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                    {{ getStatusText(selectedVehicle.status) }}
                  </span>
                </p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-500">Propriétaire</label>
                <p class="mt-1">
                  <span v-if="selectedVehicle.owner_type === 'client'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Client
                  </span>
                  <span v-else class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    Entreprise
                  </span>
                </p>
              </div>
            </div>
          </div>

          <div v-if="selectedVehicle.notes" class="pt-6 border-t border-gray-200">
            <h4 class="text-md font-medium text-gray-900 mb-3">Notes</h4>
            <div class="bg-gray-50 p-4 rounded-lg">
              <p class="text-sm text-gray-700">{{ selectedVehicle.notes }}</p>
            </div>
          </div>

          <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
            <button @click="closeDetailsModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
              Fermer
            </button>
            <button @click="$emit('edit-vehicle', selectedVehicle); closeDetailsModal()" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700">
              Modifier
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Vehicle Actions Modal (3-dots menu) - Client Style -->
    <div v-if="showActionsModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-[9999]">
      <div class="relative top-20 mx-auto p-0 border w-96 shadow-lg rounded-lg bg-white">
        <!-- Modal Header -->
        <div class="text-center py-4 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Actions Véhicule</h3>
          <p class="text-sm text-gray-600 mt-1">{{ selectedVehicle?.name || selectedVehicle?.matricule || 'Nom du véhicule' }}</p>
        </div>

        <!-- Modal Content -->
        <div class="py-2">
          <!-- Créer un Voyage -->
          <button @click="createVoyage" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-4">
              <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Créer un Voyage</span>
          </button>

          <!-- Voir Maintenance -->
          <button @click="viewMaintenance" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center mr-4">
              <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Voir Maintenance</span>
          </button>

          <!-- Ajouter Maintenance -->
          <button @click="addMaintenance" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
            <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center mr-4">
              <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Ajouter Maintenance</span>
          </button>

          <!-- Modifier Véhicule -->
          <button @click="editVehicle" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-4">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Modifier Véhicule</span>
          </button>

          <!-- Dupliquer -->
          <button @click="duplicateVehicleAction" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
            <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center mr-4">
              <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Dupliquer</span>
          </button>

          <!-- Separator -->
          <div class="border-t border-gray-200 my-2"></div>

          <!-- Supprimer Véhicule -->
          <button @click="deleteVehicleAction" class="w-full flex items-center px-6 py-4 hover:bg-red-50 transition-colors duration-150">
            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-4">
              <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </div>
            <span class="text-red-600 font-medium">Supprimer Véhicule</span>
          </button>
        </div>

        <!-- Modal Footer -->
        <div class="border-t border-gray-200 p-4">
          <button @click="closeActionsModal" class="w-full py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-md transition-colors duration-150">
            Fermer
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'VehiclesView',
  props: {
    vehicles: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      filters: {
        status: '',
        type: '',
        brand: ''
      },
      currentPage: 1,
      itemsPerPage: 9,
      activeActionMenu: null,
      showDetailsModal: false,
      selectedVehicle: null,
      showActionsModal: false,
      activeTab: 'maintenance',
      maintenanceForm: {
        type: 'routine',
        date: '',
        description: ''
      },
      statusForm: {
        status: '',
        reason: ''
      }
    }
  },
  computed: {
    filteredVehicles() {
      let filtered = this.vehicles

      if (this.filters.status) {
        filtered = filtered.filter(vehicle => vehicle.status === this.filters.status)
      }

      if (this.filters.type) {
        filtered = filtered.filter(vehicle => vehicle.type === this.filters.type)
      }

      if (this.filters.brand) {
        filtered = filtered.filter(vehicle => vehicle.brand === this.filters.brand)
      }

      return filtered
    },
    paginatedVehicles() {
      const start = (this.currentPage - 1) * this.itemsPerPage
      const end = start + this.itemsPerPage
      return this.filteredVehicles.slice(start, end)
    },
    totalPages() {
      return Math.ceil(this.filteredVehicles.length / this.itemsPerPage)
    },
    visiblePages() {
      const pages = []
      const start = Math.max(1, this.currentPage - 2)
      const end = Math.min(this.totalPages, this.currentPage + 2)
      
      for (let i = start; i <= end; i++) {
        pages.push(i)
      }
      
      return pages
    },
    uniqueBrands() {
      return [...new Set(this.vehicles.map(v => v.brand).filter(Boolean))]
    }
  },
  methods: {
    formatDate(date) {
      if (!date) return ''
      return new Date(date).toLocaleDateString('fr-FR')
    },
    getStatusClass(status) {
      const classes = {
        'available': 'bg-green-100 text-green-800',
        'in_use': 'bg-blue-100 text-blue-800',
        'maintenance': 'bg-yellow-100 text-yellow-800',
        'out_of_service': 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    getStatusText(status) {
      const texts = {
        'available': 'Disponible',
        'in_use': 'En utilisation',
        'maintenance': 'En maintenance',
        'out_of_service': 'Hors service'
      }
      return texts[status] || status || 'N/A'
    },
    isMaintenanceDue(date) {
      if (!date) return false
      const maintenanceDate = new Date(date)
      const today = new Date()
      const diffTime = maintenanceDate - today
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
      return diffDays <= 7
    },
    clearFilters() {
      this.filters = {
        status: '',
        type: '',
        brand: ''
      }
      this.currentPage = 1
    },
    previousPage() {
      if (this.currentPage > 1) {
        this.currentPage--
      }
    },
    nextPage() {
      if (this.currentPage < this.totalPages) {
        this.currentPage++
      }
    },
    goToPage(page) {
      this.currentPage = page
    },
    viewVehicleDetails(vehicle) {
      this.selectedVehicle = vehicle
      this.showDetailsModal = true
    },
    closeDetailsModal() {
      this.showDetailsModal = false
      this.selectedVehicle = null
    },
    closeActionsModal() {
      this.showActionsModal = false
      this.selectedVehicle = null
      this.activeTab = 'maintenance'
      this.maintenanceForm = { type: 'routine', date: '', description: '' }
      this.statusForm = { status: '', reason: '' }
    },
    scheduleMaintenanceAction(vehicle) {
      this.selectedVehicle = vehicle
      this.activeTab = 'maintenance'
      this.showActionsModal = true
      this.activeActionMenu = null
    },
    updateStatusAction(vehicle) {
      this.selectedVehicle = vehicle
      this.statusForm.status = vehicle.status
      this.activeTab = 'status'
      this.showActionsModal = true
      this.activeActionMenu = null
    },
    viewHistoryAction(vehicle) {
      this.selectedVehicle = vehicle
      this.activeTab = 'history'
      this.showActionsModal = true
      this.activeActionMenu = null
    },
    openActionsModal(vehicle, tab = 'maintenance') {
      this.selectedVehicle = vehicle
      this.activeTab = tab
      this.showActionsModal = true
      this.activeActionMenu = null
    },
    scheduleMaintenance() {
      console.log('Scheduling maintenance:', {
        vehicle: this.selectedVehicle.id,
        ...this.maintenanceForm
      })
      alert(`Maintenance programmée pour ${this.selectedVehicle.name || this.selectedVehicle.matricule}\nType: ${this.maintenanceForm.type}\nDate: ${this.maintenanceForm.date}`)
      this.maintenanceForm = { type: 'routine', date: '', description: '' }
    },
    updateStatus() {
      console.log('Updating status:', {
        vehicle: this.selectedVehicle.id,
        ...this.statusForm
      })
      
      const vehicleIndex = this.vehicles.findIndex(v => v.id === this.selectedVehicle.id)
      if (vehicleIndex !== -1) {
        this.vehicles[vehicleIndex].status = this.statusForm.status
      }
      
      alert(`Statut mis à jour pour ${this.selectedVehicle.name || this.selectedVehicle.matricule}\nNouveau statut: ${this.getStatusText(this.statusForm.status)}`)
      this.statusForm = { status: '', reason: '' }
    },
    exportVehicleData() {
      alert(`Exporter les données pour: ${this.selectedVehicle.name || this.selectedVehicle.matricule}`)
    },
    assignToVoyage() {
      alert(`Assigner ${this.selectedVehicle.name || this.selectedVehicle.matricule} à un voyage`)
    },
    // New modal action methods
    createVoyage() {
      alert(`Créer un voyage pour: ${this.selectedVehicle.name || this.selectedVehicle.matricule}`)
      this.closeActionsModal()
    },
    viewMaintenance() {
      alert(`Voir maintenance pour: ${this.selectedVehicle.name || this.selectedVehicle.matricule}`)
      this.closeActionsModal()
    },
    addMaintenance() {
      alert(`Ajouter maintenance pour: ${this.selectedVehicle.name || this.selectedVehicle.matricule}`)
      this.closeActionsModal()
    },
    editVehicle() {
      this.$emit('edit-vehicle', this.selectedVehicle)
      this.closeActionsModal()
    },
    duplicateVehicleAction() {
      alert(`Dupliquer le véhicule: ${this.selectedVehicle.name || this.selectedVehicle.matricule}`)
      this.closeActionsModal()
    },
    deleteVehicleAction() {
      if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule?')) {
        this.$emit('delete-vehicle', this.selectedVehicle)
        this.closeActionsModal()
      }
    },
    
    // Original methods
    duplicateVehicle(vehicle) {
      alert(`Dupliquer véhicule: ${vehicle.name || vehicle.matricule}`)
      this.activeActionMenu = null
    },
    deleteVehicle(vehicle) {
      if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule?')) {
        this.$emit('delete-vehicle', vehicle)
      }
      this.activeActionMenu = null
    }
  },
  mounted() {
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.relative')) {
        this.activeActionMenu = null
      }
    })
  }
}
</script>
