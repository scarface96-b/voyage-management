 <template>
  <div class="clients-view">
    <div class="sm:flex sm:items-center mb-6">
      <div class="sm:flex-auto">
        <h1 class="text-3xl font-bold text-gray-900">Clients</h1>
        <p class="mt-2 text-sm text-gray-700">Manage your client relationships</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button @click="$emit('create-client')" class="inline-flex items-center justify-center rounded-md border border-transparent bg-purple-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 sm:w-auto">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Client
        </button>
      </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white shadow rounded-lg mb-6">
      <div class="px-4 py-5 sm:p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input type="text" id="search" v-model="searchQuery" placeholder="Search by name, email, or phone..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
          </div>
          <div>
            <label for="status-filter" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status-filter" v-model="filters.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
              <option value="">All Statuses</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="prospect">Prospect</option>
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

    <!-- Clients Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="client in paginatedClients" :key="client.id" class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow">
        <div class="px-4 py-5 sm:p-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
              <div class="flex-shrink-0 h-12 w-12">
                <div class="h-12 w-12 rounded-full bg-purple-500 flex items-center justify-center">
                  <span class="text-white font-medium text-lg">{{ getInitials(client.name) }}</span>
                </div>
              </div>
              <div class="ml-3">
                <h3 class="text-lg font-medium text-gray-900">{{ client.name }}</h3>
                <p class="text-sm text-gray-500">{{ client.company || 'Individual' }}</p>
              </div>
            </div>
            <span :class="getStatusClass(client.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
              {{ getStatusText(client.status) }}
            </span>
          </div>

          <div class="space-y-3">
            <div class="flex items-center text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <span class="truncate">{{ client.email }}</span>
            </div>
            <div class="flex items-center text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <span>{{ client.phone }}</span>
            </div>
            <div v-if="client.address" class="flex items-start text-sm text-gray-600">
              <svg class="flex-shrink-0 mr-2 h-4 w-4 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span class="line-clamp-2">{{ client.address }}</span>
            </div>
          </div>

          <!-- Client Stats -->
          <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="grid grid-cols-2 gap-4 text-center">
              <div>
                <div class="text-lg font-semibold text-gray-900">{{ client.total_voyages || 0 }}</div>
                <div class="text-xs text-gray-500">Voyages</div>
              </div>
              <div>
                <div class="text-lg font-semibold text-gray-900">€{{ formatCurrency(client.total_revenue || 0) }}</div>
                <div class="text-xs text-gray-500">Revenue</div>
              </div>
            </div>
          </div>

          <div class="mt-6 flex space-x-2">
            <button @click="$emit('edit-client', client)" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Edit
            </button>
            <button @click="viewClientDetails(client)" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              Details
            </button>
            <button @click="deleteClient(client)" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-3 rounded-md text-sm transition-colors">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
            <div class="relative">
              <button @click="toggleActionMenu(client.id)" class="bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 font-medium py-2 px-3 rounded-md text-sm transition-colors border border-gray-300">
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
    <div v-if="filteredClients.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No clients found</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by adding your first client.</p>
      <div class="mt-6">
        <button @click="$emit('create-client')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add Client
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
            <span class="font-medium">{{ Math.min(currentPage * itemsPerPage, filteredClients.length) }}</span>
            of
            <span class="font-medium">{{ filteredClients.length }}</span>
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
            <button v-for="page in visiblePages" :key="page" @click="goToPage(page)" :class="page === currentPage ? 'bg-purple-50 border-purple-500 text-purple-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium">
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
          <h3 class="text-lg font-semibold text-gray-900 mb-2">Actions Client</h3>
          <p class="text-sm text-gray-600">{{ getClientById(activeActionMenu)?.name }}</p>
        </div>
        
        <div class="space-y-3">
          <button @click="createVoyageForClient(getClientById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">🚛</span>
            <span>Créer un Voyage</span>
          </button>
          
          <button @click="viewInteractions(getClientById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">👁️</span>
            <span>Voir Interactions</span>
          </button>
          
          <button @click="addInteraction(getClientById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">➕</span>
            <span>Ajouter Interaction</span>
          </button>
          
          <button @click="sendEmail(getClientById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">📧</span>
            <span>Envoyer Email</span>
          </button>
          
          <button @click="duplicateClient(getClientById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 rounded-lg transition-colors font-medium">
            <span class="text-xl mr-3">📋</span>
            <span>Dupliquer</span>
          </button>
          
          <div class="border-t border-gray-200 pt-3">
            <button @click="deleteClient(getClientById(activeActionMenu))" class="w-full flex items-center px-4 py-3 text-left text-red-700 hover:bg-red-50 hover:text-red-800 rounded-lg transition-colors font-medium">
              <span class="text-xl mr-3">🗑️</span>
              <span>Supprimer Client</span>
            </button>
          </div>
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
  name: 'ClientsView',
  props: {
    clients: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      searchQuery: '',
      filters: {
        status: ''
      },
      currentPage: 1,
      itemsPerPage: 9,
      activeActionMenu: null
    }
  },
  computed: {
    filteredClients() {
      let filtered = this.clients

      if (this.searchQuery) {
        const query = this.searchQuery.toLowerCase()
        filtered = filtered.filter(client => 
          client.name.toLowerCase().includes(query) ||
          client.email.toLowerCase().includes(query) ||
          (client.phone && client.phone.includes(query)) ||
          (client.company && client.company.toLowerCase().includes(query))
        )
      }

      if (this.filters.status) {
        filtered = filtered.filter(client => client.status === this.filters.status)
      }

      return filtered
    },
    paginatedClients() {
      const start = (this.currentPage - 1) * this.itemsPerPage
      const end = start + this.itemsPerPage
      return this.filteredClients.slice(start, end)
    },
    totalPages() {
      return Math.ceil(this.filteredClients.length / this.itemsPerPage)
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
    formatCurrency(amount) {
      if (!amount) return '0'
      return new Intl.NumberFormat('fr-FR').format(amount)
    },
    getStatusClass(status) {
      const classes = {
        'active': 'bg-green-100 text-green-800',
        'inactive': 'bg-gray-100 text-gray-800',
        'prospect': 'bg-blue-100 text-blue-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    getStatusText(status) {
      const texts = {
        'active': 'Active',
        'inactive': 'Inactive',
        'prospect': 'Prospect'
      }
      return texts[status] || status
    },
    clearFilters() {
      this.searchQuery = ''
      this.filters = {
        status: ''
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
    toggleActionMenu(clientId) {
      this.activeActionMenu = this.activeActionMenu === clientId ? null : clientId
    },
    closeActionMenu() {
      this.activeActionMenu = null
    },
    getClientById(clientId) {
      return this.clients.find(client => client.id === clientId)
    },
    viewClientDetails(client) {
      this.$emit('view-client', client)
    },
    createVoyageForClient(client) {
      if (!client) return
      this.activeActionMenu = null
      // Emit event to parent to open voyage creation form with pre-selected client
      this.$emit('create-voyage-for-client', client)
    },
    viewInteractions(client) {
      if (!client) return
      this.activeActionMenu = null
      // Emit event to parent to show interactions view
      this.$emit('view-client-interactions', client)
    },
    addInteraction(client) {
      if (!client) return
      this.activeActionMenu = null
      // Emit event to parent to open interaction form
      this.$emit('add-client-interaction', client)
    },
    sendEmail(client) {
      if (!client || !client.email) {
        alert('Aucune adresse email disponible pour ce client.')
        this.activeActionMenu = null
        return
      }
      this.activeActionMenu = null
      // Open email client with pre-filled recipient
      const subject = encodeURIComponent(`Contact - ${client.name}`)
      const body = encodeURIComponent(`Bonjour ${client.name},\n\n`)
      window.open(`mailto:${client.email}?subject=${subject}&body=${body}`)
    },
    duplicateClient(client) {
      if (!client) return
      this.activeActionMenu = null
      // Create a copy of the client data
      const duplicatedClient = {
        ...client,
        name: `${client.name} (Copie)`,
        id: undefined // Remove ID so it creates a new record
      }
      // Emit event to parent to create duplicate
      this.$emit('duplicate-client', duplicatedClient)
    },
    deleteClient(client) {
      if (confirm(`Êtes-vous sûr de vouloir supprimer le client "${client.name}" ? Cette action est irréversible.`)) {
        this.$emit('delete-client', client)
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

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
