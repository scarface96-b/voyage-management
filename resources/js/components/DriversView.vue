<template>
  <div class="drivers-view">
    <div class="sm:flex sm:items-center mb-6">
      <div class="sm:flex-auto">
        <h1 class="text-3xl font-bold text-gray-900">Drivers</h1>
        <p class="mt-2 text-sm text-gray-700">Manage your driver workforce</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button @click="$emit('create-driver')" class="inline-flex items-center justify-center rounded-md border border-transparent bg-orange-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 sm:w-auto">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Driver
        </button>
      </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white shadow rounded-lg mb-6">
      <div class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input type="text" id="search" v-model="searchQuery" placeholder="Search by name, email, or license..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">
          </div>
          <div>
            <label for="status-filter" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status-filter" v-model="filters.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">
              <option value="">All Statuses</option>
              <option value="available">Available</option>
              <option value="busy">Busy</option>
              <option value="on_leave">On Leave</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div>
            <label for="license-filter" class="block text-sm font-medium text-gray-700">License Type</label>
            <select id="license-filter" v-model="filters.licenseType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">
              <option value="">All License Types</option>
              <option value="B">B - Car</option>
              <option value="C">C - Truck</option>
              <option value="CE">CE - Truck + Trailer</option>
              <option value="D">D - Bus</option>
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

    <!-- Drivers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="driver in paginatedDrivers" :key="driver.id" class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
        <div class="px-4 py-5 sm:p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
              <div class="flex-shrink-0 h-12 w-12">
                <div class="h-12 w-12 rounded-full bg-orange-500 flex items-center justify-center">
                  <span class="text-white font-medium text-lg">{{ getInitials(driver.name) }}</span>
                </div>
              </div>
              <div class="ml-3">
                <h3 class="text-lg font-medium text-gray-900">{{ driver.name }}</h3>
                <p class="text-sm text-gray-500">{{ driver.license_number }}</p>
              </div>
            </div>
            <span :class="getStatusClass(driver.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
              {{ getStatusText(driver.status) }}
            </span>
          </div>

          <div class="space-y-3">
            <div class="flex items-center text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <span class="truncate">{{ driver.email }}</span>
            </div>
            <div class="flex items-center text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <span>{{ driver.phone }}</span>
            </div>
            <div class="flex items-center text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span>License: {{ driver.license_type || 'N/A' }}</span>
            </div>
            <div v-if="driver.license_expiry" class="flex items-center text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0h6m-6 0l-2 2m8-2l2 2m-2-2v6a2 2 0 01-2 2H10a2 2 0 01-2-2v-6" />
              </svg>
              <span :class="isLicenseExpiring(driver.license_expiry) ? 'text-red-600 font-medium' : ''">
                Expires: {{ formatDate(driver.license_expiry) }}
              </span>
            </div>
          </div>

          <!-- Driver Stats -->
          <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="grid grid-cols-3 gap-4 text-center">
              <div>
                <div class="text-lg font-semibold text-gray-900">{{ driver.total_voyages || 0 }}</div>
                <div class="text-xs text-gray-500">Voyages</div>
              </div>
              <div>
                <div class="text-lg font-semibold text-gray-900">{{ driver.rating || 'N/A' }}</div>
                <div class="text-xs text-gray-500">Rating</div>
              </div>
              <div>
                <div class="text-lg font-semibold text-gray-900">{{ driver.experience_years || 0 }}y</div>
                <div class="text-xs text-gray-500">Experience</div>
              </div>
            </div>
          </div>

          <!-- Current Assignment -->
          <div v-if="driver.current_voyage" class="mt-4 p-3 bg-blue-50 rounded-lg">
            <div class="text-sm font-medium text-blue-900">Current Assignment</div>
            <div class="text-sm text-blue-700">{{ driver.current_voyage.id_facture }}</div>
            <div class="text-xs text-blue-600">{{ driver.current_voyage.route }}</div>
          </div>

          <div class="mt-6 flex space-x-3">
            <button @click="$emit('edit-driver', driver)" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Edit
            </button>
            <button @click="viewDriverDetails(driver)" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Details
            </button>
            <button @click="deleteDriver(driver)" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
            <div class="relative">
              <button @click="toggleActionMenu(driver.id)" class="bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 font-medium py-2 px-3 rounded-md text-sm transition-colors border border-gray-300">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="filteredDrivers.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No drivers found</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by adding your first driver.</p>
      <div class="mt-6">
        <button @click="$emit('create-driver')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Driver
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
            <span class="font-medium">{{ Math.min(currentPage * itemsPerPage, filteredDrivers.length) }}</span>
            of
            <span class="font-medium">{{ filteredDrivers.length }}</span>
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
            <button v-for="page in visiblePages" :key="page" @click="goToPage(page)" :class="page === currentPage ? 'bg-orange-50 border-orange-500 text-orange-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium">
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

    <!-- Popup Menu Modal -->
    <div v-if="activeActionMenu" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click="closeActionMenu">
      <div class="bg-white rounded-xl shadow-2xl p-6 w-80 max-w-sm mx-4" @click.stop>
        <div class="text-center mb-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-2">Actions Chauffeur</h3>
          <p class="text-sm text-gray-600">{{ getDriverById(activeActionMenu)?.name }}</p>
        </div>
        
        <div class="space-y-3">
          <button v-if="getDriverById(activeActionMenu)?.status === 'available'" @click="assignVoyage(getDriverById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">🚛</span>
            <span>Assigner un Voyage</span>
          </button>
          
          <button @click="updateStatus(getDriverById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">📊</span>
            <span>Mettre à jour le Statut</span>
          </button>
          
          <button @click="viewPerformance(getDriverById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">📈</span>
            <span>Voir Performance</span>
          </button>
          
          <button @click="viewSchedule(getDriverById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">📅</span>
            <span>Voir Planning</span>
          </button>
          
          <button @click="sendMessage(getDriverById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">💬</span>
            <span>Envoyer Message</span>
          </button>
          
          <button @click="duplicateDriver(getDriverById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-teal-50 hover:text-teal-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">📋</span>
            <span>Dupliquer</span>
          </button>
        </div>
        
        <div class="mt-6 pt-4 border-t border-gray-200">
          <button @click="closeActionMenu" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
            Fermer
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'DriversView',
  props: {
    drivers: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      searchQuery: '',
      filters: {
        status: '',
        licenseType: ''
      },
      currentPage: 1,
      itemsPerPage: 9,
      activeActionMenu: null
    }
  },
  computed: {
    filteredDrivers() {
      let filtered = this.drivers

      if (this.searchQuery) {
        const query = this.searchQuery.toLowerCase()
        filtered = filtered.filter(driver => 
          driver.name.toLowerCase().includes(query) ||
          driver.email.toLowerCase().includes(query) ||
          (driver.phone && driver.phone.includes(query)) ||
          (driver.license_number && driver.license_number.toLowerCase().includes(query))
        )
      }

      if (this.filters.status) {
        filtered = filtered.filter(driver => driver.status === this.filters.status)
      }

      if (this.filters.licenseType) {
        filtered = filtered.filter(driver => driver.license_type === this.filters.licenseType)
      }

      return filtered
    },
    paginatedDrivers() {
      const start = (this.currentPage - 1) * this.itemsPerPage
      const end = start + this.itemsPerPage
      return this.filteredDrivers.slice(start, end)
    },
    totalPages() {
      return Math.ceil(this.filteredDrivers.length / this.itemsPerPage)
    },
    visiblePages() {
      const pages = []
      const start = Math.max(1, this.currentPage - 2)
      const end = Math.min(this.totalPages, this.currentPage + 2)
      
      for (let i = start; i <= end; i++) {
        pages.push(i)
      }
      
      return pages
    }
  },
  methods: {
    getInitials(name) {
      return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
    },
    formatDate(date) {
      if (!date) return ''
      return new Date(date).toLocaleDateString('fr-FR')
    },
    getStatusClass(status) {
      const classes = {
        'available': 'bg-green-100 text-green-800',
        'busy': 'bg-blue-100 text-blue-800',
        'on_leave': 'bg-yellow-100 text-yellow-800',
        'inactive': 'bg-gray-100 text-gray-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    getStatusText(status) {
      const texts = {
        'available': 'Available',
        'busy': 'Busy',
        'on_leave': 'On Leave',
        'inactive': 'Inactive'
      }
      return texts[status] || status
    },
    isLicenseExpiring(date) {
      if (!date) return false
      const expiryDate = new Date(date)
      const today = new Date()
      const diffTime = expiryDate - today
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
      return diffDays <= 30 // Expiring within 30 days
    },
    clearFilters() {
      this.searchQuery = ''
      this.filters = {
        status: '',
        licenseType: ''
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
    toggleActionMenu(driverId) {
      this.activeActionMenu = this.activeActionMenu === driverId ? null : driverId
    },
    closeActionMenu() {
      this.activeActionMenu = null
    },
    getDriverById(driverId) {
      return this.drivers.find(driver => driver.id === driverId)
    },
    viewDriverDetails(driver) {
      this.$emit('view-driver', driver)
    },
    assignVoyage(driver) {
      if (!driver) return
      this.activeActionMenu = null
      this.$emit('assign-voyage-to-driver', driver)
    },
    updateStatus(driver) {
      if (!driver) return
      this.activeActionMenu = null
      this.$emit('update-driver-status', driver)
    },
    viewPerformance(driver) {
      if (!driver) return
      this.activeActionMenu = null
      this.$emit('view-driver-performance', driver)
    },
    viewSchedule(driver) {
      if (!driver) return
      this.activeActionMenu = null
      this.$emit('view-driver-schedule', driver)
    },
    sendMessage(driver) {
      if (!driver) return
      this.activeActionMenu = null
      this.$emit('send-message-to-driver', driver)
    },
    duplicateDriver(driver) {
      if (!driver) return
      this.activeActionMenu = null
      const duplicatedDriver = {
        ...driver,
        name: `${driver.name} (Copie)`,
        id: undefined
      }
      this.$emit('duplicate-driver', duplicatedDriver)
    },
    deleteDriver(driver) {
      if (confirm(`Êtes-vous sûr de vouloir supprimer le chauffeur "${driver.name}" ? Cette action est irréversible.`)) {
        this.$emit('delete-driver', driver)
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
