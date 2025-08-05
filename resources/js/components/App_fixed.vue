<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <!-- Navigation Header -->
    <nav class="bg-blue-900 text-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <h1 class="text-xl font-bold">Logistics Management</h1>
            </div>
            <div class="hidden md:block ml-10">
              <div class="flex items-baseline space-x-4">
                <button 
                  @click="currentView = 'dashboard'" 
                  :class="currentView === 'dashboard' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                  class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  Dashboard
                </button>
                <button 
                  @click="currentView = 'voyages'" 
                  :class="currentView === 'voyages' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                  class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  {{ isDriver ? 'Mes Voyages' : 'Voyages' }}
                </button>
                <!-- Admin-only navigation items -->
                <template v-if="!isDriver">
                  <button 
                    @click="currentView = 'vehicles'" 
                    :class="currentView === 'vehicles' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Vehicles
                  </button>
                  <button 
                    @click="currentView = 'clients'" 
                    :class="currentView === 'clients' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Clients
                  </button>
                  <button 
                    @click="currentView = 'drivers'" 
                    :class="currentView === 'drivers' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Drivers
                  </button>
                  <button 
                    @click="currentView = 'subcontractors'" 
                    :class="currentView === 'subcontractors' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Sous-traitants
                  </button>
                </template>
              </div>
            </div>
          </div>
          <div class="flex items-center">
            <div class="ml-4">
              <span class="text-sm">{{ currentUser.name }}</span>
              <button @click="logout" class="ml-2 text-sm hover:text-gray-300">Logout</button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <!-- Dashboard View -->
      <div v-if="currentView === 'dashboard'" class="px-4 py-6 sm:px-0">
        <!-- Driver Dashboard -->
        <DriverDashboard 
          v-if="isDriver"
          :current-user="currentUser"
          @view-voyage="viewVoyage"
        />
        <!-- Admin Dashboard -->
        <DashboardView 
          v-else
          :stats="dashboardStats" 
          :recent-voyages="voyages.slice(0, 5)"
          @create-voyage="showVoyageForm = true"
          @create-vehicle="showVehicleForm = true"
          @create-client="showClientForm = true"
          @create-driver="showDriverForm = true"
        />
      </div>

      <!-- Voyages View -->
      <div v-if="currentView === 'voyages'" class="px-4 py-6 sm:px-0">
        <VoyagesView 
          :voyages="voyages" 
          @create-voyage="showVoyageForm = true"
          @edit-voyage="editVoyage"
          @view-voyage="viewVoyage"
          @assign-voyage="assignVoyage"
          @validate-attribution="validateAttribution"
          @validate-decrochage="validateDecrochage"
          @validate-cmr="validateCMR"
          @duplicate-voyage="duplicateVoyage"
          @delete-voyage="deleteVoyage"
        />
      </div>

      <!-- Vehicles View -->
      <div v-if="currentView === 'vehicles'" class="px-4 py-6 sm:px-0">
        <VehiclesView 
          :vehicles="vehicles" 
          @create-vehicle="showVehicleForm = true"
          @edit-vehicle="editVehicle"
          @delete-vehicle="deleteVehicle"
        />
      </div>

      <!-- Clients View -->
      <div v-if="currentView === 'clients'" class="px-4 py-6 sm:px-0">
        <ClientsView 
          :clients="clients" 
          @create-client="showClientForm = true"
          @edit-client="editClient"
          @view-client="viewClient"
          @delete-client="deleteClient"
        />
      </div>

      <!-- Drivers View -->
      <div v-if="currentView === 'drivers'" class="px-4 py-6 sm:px-0">
        <DriversView 
          :drivers="drivers" 
          @create-driver="showDriverForm = true"
          @edit-driver="editDriver"
          @view-driver="viewDriver"
          @delete-driver="deleteDriver"
          @assign-voyage-to-driver="assignVoyageToDriver"
          @update-driver-status="updateDriverStatus"
          @view-driver-performance="viewDriverPerformance"
          @view-driver-schedule="viewDriverSchedule"
          @send-message-to-driver="sendMessageToDriver"
          @duplicate-driver="duplicateDriver"
        />
      </div>

      <!-- Subcontractors View -->
      <div v-if="currentView === 'subcontractors'" class="px-4 py-6 sm:px-0">
        <div class="bg-white rounded-lg shadow">
          <!-- Header -->
          <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestion des Sous-traitants</h1>
                <p class="text-gray-600 mt-1">Gérer les sous-traitants, leurs chauffeurs et véhicules</p>
              </div>
              <div class="flex space-x-3">
                <button 
                  @click="showSubcontractorForm = true"
                  class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center"
                >
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                  </svg>
                  Nouveau Sous-traitant
                </button>
                <a href="/subcontractors" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium flex items-center">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                  </svg>
                  Interface Complète
                </a>
              </div>
            </div>
          </div>

          <!-- Stats Cards -->
          <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
              <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                  <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                  </div>
                  <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Sous-traitants</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ subcontractors.length }}</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                  <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Actifs</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ subcontractors.filter(s => s.status === 'active').length }}</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                  <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                  </div>
                  <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">En Attente</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ subcontractors.filter(s => s.status === 'pending').length }}</p>
                  </div>
                </div>
              </div>
              
              <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                  <div class="p-2 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                  </div>
                  <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Voyages Assignés</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ getTotalAssignedVoyages() }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Search and Filters -->
          <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
              <div class="flex-1 max-w-lg">
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                  </div>
                  <input 
                    v-model="subcontractorSearchTerm"
                    type="text" 
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Rechercher un sous-traitant..."
                  >
                </div>
              </div>
              <div class="flex items-center space-x-3">
                <select 
                  v-model="subcontractorStatusFilter"
                  class="block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md"
                >
                  <option value="">Tous les statuts</option>
                  <option value="active">Actif</option>
                  <option value="pending">En attente</option>
                  <option value="inactive">Inactif</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Subcontractors List -->
          <div class="overflow-hidden">
            <div v-if="filteredSubcontractors.length === 0" class="text-center py-12">
              <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
              <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun sous-traitant</h3>
              <p class="mt-1 text-sm text-gray-500">Commencez par créer un nouveau sous-traitant.</p>
              <div class="mt-6">
                <button 
                  @click="showSubcontractorForm = true"
                  class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
                >
                  <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                  </svg>
                  Nouveau Sous-traitant
                </button>
              </div>
            </div>

            <div v-else class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sous-traitant</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Chauffeurs</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Véhicules</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Voyages</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="subcontractor in filteredSubcontractors" :key="subcontractor.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                          <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-sm font-medium text-blue-600">{{ getInitials(subcontractor.name) }}</span>
                          </div>
                        </div>
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900">{{ subcontractor.name }}</div>
                          <div class="text-sm text-gray-500">{{ subcontractor.company || 'N/A' }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900">{{ subcontractor.email }}</div>
                      <div class="text-sm text-gray-500">{{ subcontractor.phone || 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="getSubcontractorStatusClass(subcontractor.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                        {{ getSubcontractorStatusText(subcontractor.status) }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ subcontractor.drivers_count || 0 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ subcontractor.vehicles_count || 0 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ subcontractor.voyages_count || 0 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <div class="flex items-center justify-end space-x-2">
                        <button 
                          @click="viewSubcontractor(subcontractor)"
                          class="text-blue-600 hover:text-blue-900 p-1 rounded"
                          title="Voir détails"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                          </svg>
                        </button>
                        <button 
                          @click="editSubcontractor(subcontractor)"
                          class="text-indigo-600 hover:text-indigo-900 p-1 rounded"
                          title="Modifier"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                          </svg>
                        </button>
                        <button 
                          @click="deleteSubcontractor(subcontractor)"
                          class="text-red-600 hover:text-red-900 p-1 rounded"
                          title="Supprimer"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                          </svg>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Modals -->
    <!-- Voyage Creation/Edit Modal -->
    <Modal v-if="showVoyageForm" size="2xl" @close="showVoyageForm = false">
      <VoyageCreationForm 
        :voyage="selectedVoyage"
        @save="saveVoyage"
        @cancel="showVoyageForm = false"
      />
    </Modal>

    <!-- Vehicle Creation/Edit Modal -->
    <Modal v-if="showVehicleForm" @close="showVehicleForm = false">
      <VehicleForm 
        :vehicle="selectedVehicle"
        @save="saveVehicle"
        @cancel="showVehicleForm = false"
      />
    </Modal>

    <!-- Client Creation/Edit Modal -->
    <Modal v-if="showClientForm" @close="showClientForm = false">
      <ClientForm 
        :client="selectedClient"
        @save="saveClient"
        @cancel="showClientForm = false"
      />
    </Modal>

    <!-- Driver Creation/Edit Modal -->
    <Modal v-if="showDriverForm" @close="showDriverForm = false">
      <DriverForm 
        :driver="selectedDriver"
        @save="saveDriver"
        @cancel="showDriverForm = false"
      />
    </Modal>

    <!-- Voyage Details Modal -->
    <Modal v-if="showVoyageDetails" @close="showVoyageDetails = false">
      <VoyageDetails 
        :voyage="selectedVoyage"
        @close="showVoyageDetails = false"
        @update-status="updateVoyageStatus"
      />
    </Modal>

    <!-- Client Details Modal -->
    <Modal v-if="showClientDetails" @close="showClientDetails = false">
      <div class="client-details">
        <div class="mb-6">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-lg leading-6 font-medium text-gray-900">
                Client Details - {{ selectedClient?.name }}
              </h3>
              <p class="mt-1 text-sm text-gray-500">
                Complete information about this client
              </p>
            </div>
            <span :class="getClientStatusClass(selectedClient?.status)" class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
              {{ getClientStatusText(selectedClient?.status) }}
            </span>
          </div>
        </div>

        <div class="space-y-6">
          <!-- Basic Information -->
          <div class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Basic Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-500">Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Company</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.company || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Email</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.email }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Phone</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.phone }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Type</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.type || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Status</label>
                <p class="mt-1 text-sm text-gray-900">{{ getClientStatusText(selectedClient?.status) }}</p>
              </div>
            </div>
          </div>

          <!-- Address Information -->
          <div v-if="selectedClient?.address" class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Address Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-500">Address</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.address }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">City</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.city || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Postal Code</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.postal_code || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Country</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.country || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Region</label>
                <p class="mt-1 text-sm text-gray-900">{{
