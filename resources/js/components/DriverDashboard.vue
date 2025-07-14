<template>
  <div class="driver-dashboard">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Tableau de Bord Chauffeur</h1>
      <p class="mt-2 text-gray-600">Bienvenue {{ currentUser.name }}</p>
    </div>

    <!-- New Voyage Notification -->
    <div v-if="newVoyages.length > 0" class="mb-8">
      <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">
              {{ newVoyages.length === 1 ? 'Nouveau Voyage Assigné!' : `${newVoyages.length} Nouveaux Voyages Assignés!` }}
            </h3>
            <div class="mt-2 text-sm text-blue-700">
              <p>Vous avez {{ newVoyages.length === 1 ? 'un nouveau voyage' : `${newVoyages.length} nouveaux voyages` }} à effectuer.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Driver Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Voyages Assignés</dt>
                <dd class="text-lg font-medium text-gray-900">{{ assignedVoyages.length }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <svg class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">En Cours</dt>
                <dd class="text-lg font-medium text-gray-900">{{ inProgressVoyages.length }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Terminés</dt>
                <dd class="text-lg font-medium text-gray-900">{{ completedVoyages.length }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- My Voyages List -->
    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Mes Voyages</h3>
        
        <!-- Filter Tabs -->
        <div class="border-b border-gray-200 mb-4">
          <nav class="-mb-px flex space-x-8">
            <button 
              @click="activeTab = 'all'"
              :class="activeTab === 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
              class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm"
            >
              Tous ({{ myVoyages.length }})
            </button>
            <button 
              @click="activeTab = 'new'"
              :class="activeTab === 'new' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
              class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm"
            >
              Nouveaux ({{ newVoyages.length }})
            </button>
            <button 
              @click="activeTab = 'progress'"
              :class="activeTab === 'progress' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
              class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm"
            >
              En Cours ({{ inProgressVoyages.length }})
            </button>
            <button 
              @click="activeTab = 'completed'"
              :class="activeTab === 'completed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
              class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm"
            >
              Terminés ({{ completedVoyages.length }})
            </button>
          </nav>
        </div>

        <!-- Voyages List -->
        <div class="space-y-4">
          <div v-for="voyage in filteredVoyages" :key="voyage.id" class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="flex items-center space-x-4">
                  <div class="flex-shrink-0">
                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                      <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-medium text-gray-900">{{ voyage.id_facture }}</h4>
                    <p class="text-sm text-gray-500">{{ voyage.depart_place }} → {{ voyage.arrive_place }}</p>
                    <div class="flex items-center space-x-4 mt-1">
                      <span class="text-xs text-gray-400">
                        <svg class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0h6m-6 0l-2 2m8-2l2 2m-2-2v6a2 2 0 01-2 2H10a2 2 0 01-2-2v-6" />
                        </svg>
                        {{ formatDate(voyage.date_depart) }}
                      </span>
                      <span v-if="voyage.heure_depart" class="text-xs text-gray-400">
                        <svg class="inline h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ voyage.heure_depart }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="flex items-center space-x-3">
                <span :class="getStatusClass(voyage.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                  {{ getStatusText(voyage.status) }}
                </span>
                <button @click="viewVoyageDetails(voyage)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                  Voir Détails
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="filteredVoyages.length === 0" class="text-center py-8">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun voyage</h3>
          <p class="mt-1 text-sm text-gray-500">
            {{ activeTab === 'all' ? 'Aucun voyage assigné pour le moment.' : 
               activeTab === 'new' ? 'Aucun nouveau voyage.' :
               activeTab === 'progress' ? 'Aucun voyage en cours.' :
               'Aucun voyage terminé.' }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'DriverDashboard',
  props: {
    currentUser: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      activeTab: 'all',
      myVoyages: []
    }
  },
  computed: {
    assignedVoyages() {
      return this.myVoyages.filter(voyage => voyage.driver_id === this.currentUser.id)
    },
    newVoyages() {
      return this.assignedVoyages.filter(voyage => voyage.status === 'initial' || voyage.status === 'assigned')
    },
    inProgressVoyages() {
      return this.assignedVoyages.filter(voyage => voyage.status === 'in_progress' || voyage.status === 'en_cours')
    },
    completedVoyages() {
      return this.assignedVoyages.filter(voyage => voyage.status === 'completed' || voyage.status === 'complet')
    },
    filteredVoyages() {
      switch (this.activeTab) {
        case 'new':
          return this.newVoyages
        case 'progress':
          return this.inProgressVoyages
        case 'completed':
          return this.completedVoyages
        default:
          return this.assignedVoyages
      }
    }
  },
  methods: {
    async loadMyVoyages() {
      try {
        // Load voyages assigned to this driver
        const response = await fetch('/api/test/voyages', {
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        
        if (response.ok) {
          const data = await response.json()
          // Filter voyages for this specific driver
          this.myVoyages = (data.data || []).filter(voyage => 
            voyage.driver_id === this.currentUser.id || 
            voyage.fournisseur_id === this.currentUser.id
          )
          console.log('Loaded driver voyages:', this.myVoyages.length)
        } else {
          console.error('Failed to load voyages:', response.status)
        }
      } catch (error) {
        console.error('Error loading voyages:', error)
      }
    },
    formatDate(date) {
      if (!date) return ''
      return new Date(date).toLocaleDateString('fr-FR')
    },
    getStatusClass(status) {
      const classes = {
        'initial': 'bg-blue-100 text-blue-800',
        'assigned': 'bg-blue-100 text-blue-800',
        'in_progress': 'bg-yellow-100 text-yellow-800',
        'en_cours': 'bg-yellow-100 text-yellow-800',
        'completed': 'bg-green-100 text-green-800',
        'complet': 'bg-green-100 text-green-800',
        'cancelled': 'bg-red-100 text-red-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },
    getStatusText(status) {
      const texts = {
        'initial': 'Nouveau',
        'assigned': 'Assigné',
        'in_progress': 'En Cours',
        'en_cours': 'En Cours',
        'completed': 'Terminé',
        'complet': 'Terminé',
        'cancelled': 'Annulé'
      }
      return texts[status] || status
    },
    viewVoyageDetails(voyage) {
      this.$emit('view-voyage', voyage)
    }
  },
  async mounted() {
    await this.loadMyVoyages()
  }
}
</script>
