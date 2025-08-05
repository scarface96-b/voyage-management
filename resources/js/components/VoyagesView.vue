<template>
  <div class="voyages-view">
    <div class="sm:flex sm:items-center mb-6">
      <div class="sm:flex-auto">
        <h1 class="text-3xl font-bold text-gray-900">Voyages</h1>
        <p class="mt-2 text-sm text-gray-700">Manage all your logistics voyages</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button @click="$emit('create-voyage')" class="inline-flex items-center justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          New Voyage
        </button>
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg mb-6">
      <div class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label for="status-filter" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status-filter" v-model="filters.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
              <option value="">All Statuses</option>
              <option value="initial">Initial</option>
              <option value="attribue">Assigned</option>
              <option value="recu_attribution">Attribution Received</option>
              <option value="decrochage">Pickup</option>
              <option value="reception_cmr">CMR Reception</option>
              <option value="complet">Complete</option>
            </select>
          </div>
          <div>
            <label for="date-from" class="block text-sm font-medium text-gray-700">Date From</label>
            <input type="date" id="date-from" v-model="filters.dateFrom" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
          </div>
          <div>
            <label for="date-to" class="block text-sm font-medium text-gray-700">Date To</label>
            <input type="date" id="date-to" v-model="filters.dateTo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
          </div>
          <div class="flex items-end">
            <button @click="clearFilters" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-md transition-colors">
              Clear Filters
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Voyages Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h3 class="text-lg leading-6 font-medium text-gray-900">
          Voyages List ({{ filteredVoyages.length }})
        </h3>
      </div>
      <ul class="divide-y divide-gray-200">
        <li v-for="voyage in paginatedVoyages" :key="voyage.id" class="px-4 py-4 hover:bg-gray-50">
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <div class="flex-shrink-0 h-10 w-10">
                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                  <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                    <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                  </svg>
                </div>
              </div>
              <div class="ml-4">
                <div class="flex items-center">
                  <div class="text-sm font-medium text-gray-900">
                    {{ voyage.id_facture }}
                  </div>
                  <span :class="getStatusClass(voyage.status)" class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                    {{ getStatusText(voyage.status) }}
                  </span>
                </div>
                <div class="text-sm text-gray-500">
                  {{ voyage.depart_place }} → {{ voyage.arrive_place }}
                </div>
                <div class="text-xs text-gray-400">
                  {{ formatDate(voyage.date_recu) }}
                  <span v-if="voyage.client" class="ml-2">• {{ voyage.client.name }}</span>
                  <span v-if="voyage.driver" class="ml-2">• {{ voyage.driver.name }}</span>
                </div>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <div class="text-right">
                <div class="text-sm font-medium text-gray-900">
                  €{{ formatCurrency(voyage.montant_vente) }}
                </div>
                <div class="text-xs text-gray-500">
                  Profit: €{{ formatCurrency((voyage.montant_vente || 0) - (voyage.montant_achat || 0)) }}
                </div>
              </div>
              <div class="flex space-x-1">
                <button @click="$emit('view-voyage', voyage)" class="text-blue-600 hover:text-blue-900 p-1">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
                <button @click="$emit('edit-voyage', voyage)" class="text-gray-600 hover:text-gray-900 p-1">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <div class="relative">
                  <button @click="toggleActionMenu(voyage.id)" class="text-gray-600 hover:text-gray-900 p-1">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                    </svg>
                  </button>
                  <div v-if="activeActionMenu === voyage.id" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                    <button v-if="canAssign(voyage)" @click="assignVoyage(voyage)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                      Assign Driver
                    </button>
                    <button v-if="canValidateAttribution(voyage)" @click="validateAttribution(voyage)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                      Validate Attribution
                    </button>
                    <button v-if="canValidateDecrochage(voyage)" @click="validateDecrochage(voyage)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                      Validate Pickup
                    </button>
                    <button v-if="canValidateCMR(voyage)" @click="validateCMR(voyage)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                      Validate CMR
                    </button>
                    <button @click="duplicateVoyage(voyage)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                      Duplicate
                    </button>
                    <button @click="deleteVoyage(voyage)" class="block px-4 py-2 text-sm text-red-700 hover:bg-red-50 w-full text-left">
                      Delete
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </li>
      </ul>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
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
              <span class="font-medium">{{ Math.min(currentPage * itemsPerPage, filteredVoyages.length) }}</span>
              of
              <span class="font-medium">{{ filteredVoyages.length }}</span>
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
              <button v-for="page in visiblePages" :key="page" @click="goToPage(page)" :class="page === currentPage ? 'bg-blue-50 border-blue-500 text-blue-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium">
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
  </div>
</template>

<script>
export default {
  name: 'VoyagesView',
  props: {
    voyages: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      filters: {
        status: '',
        dateFrom: '',
        dateTo: ''
      },
      currentPage: 1,
      itemsPerPage: 10,
      activeActionMenu: null
    }
  },
  computed: {
    filteredVoyages() {
      let filtered = this.voyages

      if (this.filters.status) {
        filtered = filtered.filter(voyage => voyage.status === this.filters.status)
      }

      if (this.filters.dateFrom) {
        filtered = filtered.filter(voyage => voyage.date_recu >= this.filters.dateFrom)
      }

      if (this.filters.dateTo) {
        filtered = filtered.filter(voyage => voyage.date_recu <= this.filters.dateTo)
      }

      return filtered
    },
    paginatedVoyages() {
      const start = (this.currentPage - 1) * this.itemsPerPage
      const end = start + this.itemsPerPage
      return this.filteredVoyages.slice(start, end)
    },
    totalPages() {
      return Math.ceil(this.filteredVoyages.length / this.itemsPerPage)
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
    formatDate(date) {
      if (!date) return ''
      return new Date(date).toLocaleDateString('fr-FR')
    },
    formatCurrency(amount) {
      if (!amount) return '0'
      return new Intl.NumberFormat('fr-FR').format(amount)
    },
    getStatusClass(status) {
      const classes = {
        'initial': 'bg-gray-100 text-gray-800',
        'attribue': 'bg-blue-100 text-blue-800',
        'recu_attribution': 'bg-yellow-100 text-yellow-800',
        'decrochage': 'bg-orange-100 text-orange-800',
        'reception_cmr': 'bg-purple-100 text-purple-800',
        'complet': 'bg-green-100 text-green-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    getStatusText(status) {
      const texts = {
        'initial': 'Initial',
        'attribue': 'Assigned',
        'recu_attribution': 'Attribution Received',
        'decrochage': 'Pickup',
        'reception_cmr': 'CMR Reception',
        'complet': 'Complete'
      }
      return texts[status] || status
    },
    clearFilters() {
      this.filters = {
        status: '',
        dateFrom: '',
        dateTo: ''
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
    toggleActionMenu(voyageId) {
      this.activeActionMenu = this.activeActionMenu === voyageId ? null : voyageId
    },
    canAssign(voyage) {
      return voyage.status === 'initial'
    },
    canValidateAttribution(voyage) {
      return voyage.status === 'attribue'
    },
    canValidateDecrochage(voyage) {
      return voyage.status === 'recu_attribution'
    },
    canValidateCMR(voyage) {
      return voyage.status === 'decrochage'
    },
    assignVoyage(voyage) {
      console.log('Assigning voyage:', voyage.id)
      this.$emit('assign-voyage', voyage)
      this.activeActionMenu = null
    },
    validateAttribution(voyage) {
      console.log('Validating attribution for voyage:', voyage.id)
      this.$emit('validate-attribution', voyage)
      this.activeActionMenu = null
    },
    validateDecrochage(voyage) {
      console.log('Validating decrochage for voyage:', voyage.id)
      this.$emit('validate-decrochage', voyage)
      this.activeActionMenu = null
    },
    validateCMR(voyage) {
      console.log('Validating CMR for voyage:', voyage.id)
      this.$emit('validate-cmr', voyage)
      this.activeActionMenu = null
    },
    duplicateVoyage(voyage) {
      console.log('Duplicating voyage:', voyage.id)
      this.$emit('duplicate-voyage', voyage)
      this.activeActionMenu = null
    },
    deleteVoyage(voyage) {
      if (confirm('Êtes-vous sûr de vouloir supprimer ce voyage?')) {
        console.log('Deleting voyage:', voyage.id)
        this.$emit('delete-voyage', voyage)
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
