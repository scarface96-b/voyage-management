<template>
  <div class="subcontractor-details">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            Détails du sous-traitant - {{ subcontractor?.name }}
          </h3>
          <p class="mt-1 text-sm text-gray-500">
            Informations complètes sur ce sous-traitant
          </p>
        </div>
        <span :class="getStatusClass(subcontractor?.status)" class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
          {{ getStatusText(subcontractor?.status) }}
        </span>
      </div>
    </div>

    <div class="space-y-6">
      <!-- Basic Information -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Informations de base</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-500">Nom</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.name }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Entreprise</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.company || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Email</label>
            <p class="mt-1 text-sm text-gray-900">
              <a :href="`mailto:${subcontractor?.email}`" class="text-blue-600 hover:text-blue-800">
                {{ subcontractor?.email }}
              </a>
            </p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Téléphone</label>
            <p class="mt-1 text-sm text-gray-900">
              <a v-if="subcontractor?.phone" :href="`tel:${subcontractor.phone}`" class="text-blue-600 hover:text-blue-800">
                {{ subcontractor.phone }}
              </a>
              <span v-else>N/A</span>
            </p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">SIRET</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.siret || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Spécialisation</label>
            <p class="mt-1 text-sm text-gray-900">{{ getSpecializationText(subcontractor?.specialization) }}</p>
          </div>
        </div>
      </div>

      <!-- Address Information -->
      <div v-if="hasAddressInfo" class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Adresse</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-500">Adresse</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.address || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Ville</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.city || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Code postal</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.postal_code || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Pays</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor?.country || 'N/A' }}</p>
          </div>
        </div>
      </div>

      <!-- Contact Information -->
      <div v-if="subcontractor?.contact_person" class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Contact</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-500">Personne de contact</label>
            <p class="mt-1 text-sm text-gray-900">{{ subcontractor.contact_person }}</p>
          </div>
        </div>
      </div>

      <!-- Statistics -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Statistiques</h4>
        <div class="grid grid-cols-3 gap-4 text-center">
          <div>
            <div class="text-2xl font-semibold text-gray-900">{{ subcontractor?.drivers_count || 0 }}</div>
            <div class="text-sm text-gray-500">Chauffeurs</div>
          </div>
          <div>
            <div class="text-2xl font-semibold text-gray-900">{{ subcontractor?.vehicles_count || 0 }}</div>
            <div class="text-sm text-gray-500">Véhicules</div>
          </div>
          <div>
            <div class="text-2xl font-semibold text-gray-900">{{ subcontractor?.voyages_count || 0 }}</div>
            <div class="text-sm text-gray-500">Voyages</div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Activité récente</h4>
        <div class="space-y-3">
          <div class="flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Dernière connexion: {{ formatDate(subcontractor?.last_login) }}
          </div>
          <div class="flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Créé le: {{ formatDate(subcontractor?.created_at) }}
          </div>
          <div class="flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Modifié le: {{ formatDate(subcontractor?.updated_at) }}
          </div>
        </div>
      </div>

      <!-- Notes -->
      <div v-if="subcontractor?.notes" class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Notes</h4>
        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ subcontractor.notes }}</p>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between pt-6 border-t border-gray-200 mt-6">
      <div class="flex space-x-3">
        <button 
          @click="$emit('edit', subcontractor)"
          class="bg-blue-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
          </svg>
          Modifier
        </button>
        <button 
          @click="$emit('delete', subcontractor)"
          class="bg-red-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
        >
          <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
          Supprimer
        </button>
      </div>
      <button 
        @click="$emit('close')"
        class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
      >
        Fermer
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'SubcontractorDetails',
  props: {
    subcontractor: {
      type: Object,
      required: true
    }
  },
  computed: {
    hasAddressInfo() {
      return this.subcontractor?.address || 
             this.subcontractor?.city || 
             this.subcontractor?.postal_code || 
             this.subcontractor?.country
    }
  },
  methods: {
    getStatusClass(status) {
      const classes = {
        'active': 'bg-green-100 text-green-800',
        'pending': 'bg-yellow-100 text-yellow-800',
        'inactive': 'bg-gray-100 text-gray-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },

    getStatusText(status) {
      const texts = {
        'active': 'Actif',
        'pending': 'En attente',
        'inactive': 'Inactif'
      }
      return texts[status] || status
    },

    getSpecializationText(specialization) {
      const texts = {
        'transport_general': 'Transport général',
        'transport_frigorifique': 'Transport frigorifique',
        'transport_dangereux': 'Transport de matières dangereuses',
        'transport_exceptionnel': 'Transport exceptionnel',
        'messagerie': 'Messagerie',
        'demenagement': 'Déménagement'
      }
      return texts[specialization] || specialization || 'N/A'
    },

    formatDate(dateString) {
      if (!dateString) return 'N/A'
      
      try {
        const date = new Date(dateString)
        return date.toLocaleDateString('fr-FR', {
          year: 'numeric',
          month: 'long',
          day: 'numeric',
          hour: '2-digit',
          minute: '2-digit'
        })
      } catch (error) {
        return 'N/A'
      }
    }
  }
}
</script>

<style scoped>
.subcontractor-details {
  max-width: 4xl;
  width: 100%;
}
</style>
