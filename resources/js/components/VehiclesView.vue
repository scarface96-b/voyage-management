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
            <div class="flex items-center">
              <div class="flex-shrink-0 h-12 w-12">
                <div class="h-12 w-12 rounded-lg bg-green-500 flex items-center justify-center">
                  <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                    <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                  </svg>
                </div>
              </div>
              <div class="ml-3">
                <h3 class="text-lg font-medium text-gray-900">{{ vehicle.matricule }}</h3>
                <p class="text-sm text-gray-500">{{ vehicle.brand }} {{ vehicle.model }}</p>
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

          <div class="mt-6 flex space-x-3">
            <button @click="$emit('edit-vehicle', vehicle)" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Edit
            </button>
            <button @click="viewVehicleDetails(vehicle)" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Details
            </button>
            <div class="relative">
              <button @click="toggleActionMenu(vehicle.id)" class="p-2 text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                </svg>
              </button>
              <div v-if="activeActionMenu === vehicle.id" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                <button @click="scheduleMaintenanceAction(vehicle)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                  Schedule Maintenance
                </button>
                <button @click="updateStatusAction(vehicle)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                  Update Status
                </button>
                <button @click="viewHistoryAction(vehicle)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                  View History
                </button>
                <button @click="duplicateVehicle(vehicle)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                  Duplicate
                </button>
                <button @click="deleteVehicle(vehicle)" class="block px-4 py-2 text-sm text-red-700 hover:bg-red-50 w-full text-left">
                  Delete
                </button>
              </div>
            </div>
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
      activeActionMenu: null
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
        'available': 'Available',
        'in_use': 'In Use',
        'maintenance': 'Maintenance',
        'out_of_service': 'Out of Service'
      }
      return texts[status] || status
    },
    isMaintenanceDue(date) {
      if (!date) return false
      const maintenanceDate = new Date(date)
      const today = new Date()
      const diffTime = maintenanceDate - today
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
      return diffDays <= 7 // Due within 7 days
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
    toggleActionMenu(vehicleId) {
      this.activeActionMenu = this.activeActionMenu === vehicleId ? null : vehicleId
    },
    viewVehicleDetails(vehicle) {
      // Implement view details logic
      console.log('Viewing vehicle details:', vehicle.id)
    },
    scheduleMaintenanceAction(vehicle) {
      // Implement schedule maintenance logic
      console.log('Scheduling maintenance for vehicle:', vehicle.id)
      this.activeActionMenu = null
    },
    updateStatusAction(vehicle) {
      // Implement update status logic
      console.log('Updating status for vehicle:', vehicle.id)
      this.activeActionMenu = null
    },
    viewHistoryAction(vehicle) {
      // Implement view history logic
      console.log('Viewing history for vehicle:', vehicle.id)
      this.activeActionMenu = null
    },
    duplicateVehicle(vehicle) {
      // Implement duplicate logic
      console.log('Duplicating vehicle:', vehicle.id)
      this.activeActionMenu = null
    },
    deleteVehicle(vehicle) {
      if (confirm('Are you sure you want to delete this vehicle?')) {
        // Implement delete logic
        console.log('Deleting vehicle:', vehicle.id)
      }
      this.activeActionMenu = null
    }
  },
  mounted() {
    // Close action menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.relative')) {
        this.activeActionMenu = null
      }
    })
  }
}
</script>
