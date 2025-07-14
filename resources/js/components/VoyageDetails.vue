<template>
  <div class="voyage-details">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            Voyage Details - {{ voyage.id_facture }}
          </h3>
          <p class="mt-1 text-sm text-gray-500">
            Complete information about this voyage
          </p>
        </div>
        <span :class="getStatusClass(voyage.status)" class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
          {{ getStatusText(voyage.status) }}
        </span>
      </div>
    </div>

    <div class="space-y-6">
      <!-- Basic Information -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Basic Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-500">Invoice Number</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.id_facture }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Date Received</label>
            <p class="mt-1 text-sm text-gray-900">{{ formatDate(voyage.date_recu) }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Departure</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.depart_place || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Arrival</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.arrive_place || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Type</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.type_voyage || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">CMR Number</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.n_cmr || 'N/A' }}</p>
          </div>
        </div>
      </div>

      <!-- Financial Information -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Financial Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-500">Purchase Amount</label>
            <p class="mt-1 text-lg font-semibold text-gray-900">€{{ formatCurrency(voyage.montant_achat) }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Sale Amount</label>
            <p class="mt-1 text-lg font-semibold text-gray-900">€{{ formatCurrency(voyage.montant_vente) }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Profit</label>
            <p class="mt-1 text-lg font-semibold" :class="profit >= 0 ? 'text-green-600' : 'text-red-600'">
              €{{ formatCurrency(profit) }}
            </p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Payment Due</label>
            <p class="mt-1 text-sm text-gray-900">{{ formatDate(voyage.echeances) }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Payment Method</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.modalites_paiement || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Payment Date</label>
            <p class="mt-1 text-sm text-gray-900">{{ formatDate(voyage.date_paiement) || 'Not paid' }}</p>
          </div>
        </div>
      </div>

      <!-- Parties Involved -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Parties Involved</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-500">Supplier</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.fournisseur?.name || 'N/A' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Subcontractor</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.sous_traitant?.name || voyage.sousTraitant?.name || 'Not assigned' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Driver</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.driver?.name || 'Not assigned' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-500">Vehicle</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.vehicle?.matricule || 'Not assigned' }}</p>
          </div>
        </div>
      </div>

      <!-- Cargo Information -->
      <div v-if="voyage.cargo_description || voyage.weight || hasSpecialConditions" class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Cargo Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div v-if="voyage.cargo_description">
            <label class="block text-sm font-medium text-gray-500">Description</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.cargo_description }}</p>
          </div>
          <div v-if="voyage.weight">
            <label class="block text-sm font-medium text-gray-500">Weight</label>
            <p class="mt-1 text-sm text-gray-900">{{ voyage.weight }} {{ voyage.volume_unit || 'kg' }}</p>
          </div>
          <div v-if="hasSpecialConditions" class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-500">Special Conditions</label>
            <div class="mt-1 flex flex-wrap gap-2">
              <span v-if="voyage.special_refrigerated" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                Refrigerated
              </span>
              <span v-if="voyage.special_dangerous" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                Dangerous Goods
              </span>
              <span v-if="voyage.special_fragile" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                Fragile
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Status Progress -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Status Progress</h4>
        <div class="space-y-4">
          <!-- Status Timeline -->
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <div class="flex items-center">
                <div :class="getStepClass('initial')" class="flex items-center justify-center w-8 h-8 rounded-full">
                  <span class="text-xs font-medium">1</span>
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Initial</span>
              </div>
              <div class="flex-1 h-0.5 bg-gray-200"></div>
              <div class="flex items-center">
                <div :class="getStepClass('attribue')" class="flex items-center justify-center w-8 h-8 rounded-full">
                  <span class="text-xs font-medium">2</span>
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Assigned</span>
              </div>
              <div class="flex-1 h-0.5 bg-gray-200"></div>
              <div class="flex items-center">
                <div :class="getStepClass('recu_attribution')" class="flex items-center justify-center w-8 h-8 rounded-full">
                  <span class="text-xs font-medium">3</span>
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Received</span>
              </div>
              <div class="flex-1 h-0.5 bg-gray-200"></div>
              <div class="flex items-center">
                <div :class="getStepClass('decrochage')" class="flex items-center justify-center w-8 h-8 rounded-full">
                  <span class="text-xs font-medium">4</span>
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Pickup</span>
              </div>
              <div class="flex-1 h-0.5 bg-gray-200"></div>
              <div class="flex items-center">
                <div :class="getStepClass('reception_cmr')" class="flex items-center justify-center w-8 h-8 rounded-full">
                  <span class="text-xs font-medium">5</span>
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">CMR</span>
              </div>
              <div class="flex-1 h-0.5 bg-gray-200"></div>
              <div class="flex items-center">
                <div :class="getStepClass('complet')" class="flex items-center justify-center w-8 h-8 rounded-full">
                  <span class="text-xs font-medium">6</span>
                </div>
                <span class="ml-2 text-sm font-medium text-gray-900">Complete</span>
              </div>
            </div>
          </div>

          <!-- CMR Validation Status -->
          <div v-if="voyage.status === 'reception_cmr' || voyage.status === 'complet'" class="mt-4 p-4 bg-gray-50 rounded-lg">
            <h5 class="text-sm font-medium text-gray-900 mb-2">CMR Validation Status</h5>
            <div class="grid grid-cols-2 gap-4">
              <div class="flex items-center">
                <div :class="voyage.reception_cmr1_valide ? 'bg-green-500' : 'bg-gray-300'" class="flex items-center justify-center w-6 h-6 rounded-full">
                  <svg v-if="voyage.reception_cmr1_valide" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                </div>
                <span class="ml-2 text-sm text-gray-700">CMR 1 Validated</span>
              </div>
              <div class="flex items-center">
                <div :class="voyage.reception_cmr2_valide ? 'bg-green-500' : 'bg-gray-300'" class="flex items-center justify-center w-6 h-6 rounded-full">
                  <svg v-if="voyage.reception_cmr2_valide" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                </div>
                <span class="ml-2 text-sm text-gray-700">CMR 2 Validated</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Actions</h4>
        <div class="flex flex-wrap gap-3">
          <button v-if="canAssign" @click="assignVoyage" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
            Assign Driver
          </button>
          <button v-if="canValidateAttribution" @click="validateAttribution" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700">
            Validate Attribution
          </button>
          <button v-if="canValidateDecrochage" @click="validateDecrochage" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700">
            Validate Pickup
          </button>
          <button v-if="canValidateCMR" @click="validateCMR1" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
            Validate CMR 1
          </button>
          <button v-if="canValidateCMR" @click="validateCMR2" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
            Validate CMR 2
          </button>
          <button @click="editVoyage" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
            Edit Voyage
          </button>
          <button @click="duplicateVoyage" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
            Duplicate
          </button>
        </div>
      </div>
    </div>

    <!-- Close Button -->
    <div class="flex justify-end pt-6 border-t border-gray-200 mt-6">
      <button @click="$emit('close')" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
        Close
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'VoyageDetails',
  props: {
    voyage: {
      type: Object,
      required: true
    }
  },
  computed: {
    profit() {
      return (this.voyage.montant_vente || 0) - (this.voyage.montant_achat || 0)
    },
    hasSpecialConditions() {
      return this.voyage.special_refrigerated || this.voyage.special_dangerous || this.voyage.special_fragile
    },
    canAssign() {
      return this.voyage.status === 'initial'
    },
    canValidateAttribution() {
      return this.voyage.status === 'attribue'
    },
    canValidateDecrochage() {
      return this.voyage.status === 'recu_attribution'
    },
    canValidateCMR() {
      return this.voyage.status === 'decrochage'
    }
  },
  methods: {
    formatDate(date) {
      if (!date) return 'N/A'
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
    getStepClass(stepStatus) {
      const statusOrder = ['initial', 'attribue', 'recu_attribution', 'decrochage', 'reception_cmr', 'complet']
      const currentIndex = statusOrder.indexOf(this.voyage.status)
      const stepIndex = statusOrder.indexOf(stepStatus)
      
      if (stepIndex <= currentIndex) {
        return 'bg-blue-600 text-white'
      } else {
        return 'bg-gray-300 text-gray-600'
      }
    },
    assignVoyage() {
      // Implement assign logic
      console.log('Assigning voyage:', this.voyage.id)
    },
    validateAttribution() {
      this.$emit('update-status', this.voyage.id, 'recu_attribution')
    },
    validateDecrochage() {
      this.$emit('update-status', this.voyage.id, 'decrochage')
    },
    validateCMR1() {
      // Implement CMR1 validation logic
      console.log('Validating CMR1 for voyage:', this.voyage.id)
    },
    validateCMR2() {
      // Implement CMR2 validation logic
      console.log('Validating CMR2 for voyage:', this.voyage.id)
    },
    editVoyage() {
      // Implement edit logic
      console.log('Editing voyage:', this.voyage.id)
    },
    duplicateVoyage() {
      // Implement duplicate logic
      console.log('Duplicating voyage:', this.voyage.id)
    }
  }
}
</script>
