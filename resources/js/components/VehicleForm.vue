<template>
  <div class="vehicle-form">
    <div class="mb-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">
        {{ vehicle ? 'Edit Vehicle' : 'Add New Vehicle' }}
      </h3>
      <p class="mt-1 text-sm text-gray-500">
        {{ vehicle ? 'Update vehicle information' : 'Add a new vehicle to your fleet' }}
      </p>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6">
      <!-- Basic Information -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Vehicle Name *</label>
          <input 
            type="text" 
            id="name" 
            v-model="formData.name" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            placeholder="e.g., Truck 001, Van Alpha"
          >
          <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
        </div>

        <div>
          <label for="license_plate" class="block text-sm font-medium text-gray-700">License Plate *</label>
          <input 
            type="text" 
            id="license_plate" 
            v-model="formData.license_plate" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            placeholder="e.g., ABC-123"
          >
          <p v-if="errors.license_plate" class="mt-1 text-sm text-red-600">{{ errors.license_plate }}</p>
        </div>

        <div>
          <label for="brand" class="block text-sm font-medium text-gray-700">Brand</label>
          <input 
            type="text" 
            id="brand" 
            v-model="formData.brand" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            placeholder="e.g., Mercedes, Volvo, Scania"
          >
          <p v-if="errors.brand" class="mt-1 text-sm text-red-600">{{ errors.brand }}</p>
        </div>

        <div>
          <label for="model" class="block text-sm font-medium text-gray-700">Model</label>
          <input 
            type="text" 
            id="model" 
            v-model="formData.model" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            placeholder="e.g., Actros, FH16"
          >
          <p v-if="errors.model" class="mt-1 text-sm text-red-600">{{ errors.model }}</p>
        </div>

        <div>
          <label for="type" class="block text-sm font-medium text-gray-700">Type *</label>
          <select 
            id="type" 
            v-model="formData.type" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
          >
            <option value="">Select Type</option>
            <option value="truck">Truck</option>
            <option value="van">Van</option>
            <option value="trailer">Trailer</option>
            <option value="semi_trailer">Semi Trailer</option>
          </select>
          <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
        </div>

        <div>
          <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
          <input 
            type="number" 
            id="year" 
            v-model="formData.year" 
            min="1990"
            :max="currentYear"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            placeholder="e.g., 2020"
          >
        </div>

        <div>
          <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
          <select 
            id="status" 
            v-model="formData.status" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
          >
            <option value="">Select Status</option>
            <option value="available">Available</option>
            <option value="in_use">In Use</option>
            <option value="maintenance">Maintenance</option>
            <option value="out_of_service">Out of Service</option>
          </select>
          <p v-if="errors.status" class="mt-1 text-sm text-red-600">{{ errors.status }}</p>
        </div>

        <div>
          <label for="subcontractor_id" class="block text-sm font-medium text-gray-700">Sous-traitant</label>
          <select 
            id="subcontractor_id" 
            v-model="formData.subcontractor_id" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
          >
            <option value="">Sélectionner un sous-traitant (optionnel)</option>
            <option v-for="subcontractor in subcontractors" :key="subcontractor.id" :value="subcontractor.id">
              {{ subcontractor.name }} {{ subcontractor.company ? `(${subcontractor.company})` : '' }}
            </option>
          </select>
          <p class="mt-1 text-xs text-gray-500">Associer ce véhicule à un sous-traitant existant</p>
        </div>
      </div>

      <!-- Owner Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Owner Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="owner_type" class="block text-sm font-medium text-gray-700">Owner Type</label>
            <select 
              id="owner_type" 
              v-model="formData.owner_type" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
              <option value="company">Company</option>
              <option value="subcontractor">Sous-traitant</option>
              <option value="client">Client</option>
            </select>
          </div>

          <div v-if="formData.owner_type === 'subcontractor'">
            <label for="subcontractor_id" class="block text-sm font-medium text-gray-700">Sous-traitant</label>
            <select 
              id="subcontractor_id" 
              v-model="formData.subcontractor_id" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
              <option value="">Sélectionner un sous-traitant</option>
              <option v-for="subcontractor in subcontractors" :key="subcontractor.id" :value="subcontractor.id">
                {{ subcontractor.name }} {{ subcontractor.company ? `(${subcontractor.company})` : '' }}
              </option>
            </select>
            <p class="mt-1 text-xs text-gray-500">Associer ce véhicule à un sous-traitant existant</p>
          </div>
        </div>
      </div>

      <!-- Technical Specifications -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Technical Specifications</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label for="capacity" class="block text-sm font-medium text-gray-700">Capacity</label>
            <input 
              type="number" 
              id="capacity" 
              v-model.number="formData.capacity" 
              step="0.01"
              min="0"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
              placeholder="e.g., 25"
            >
          </div>

          <div>
            <label for="fuel_type" class="block text-sm font-medium text-gray-700">Fuel Type</label>
            <select 
              id="fuel_type" 
              v-model="formData.fuel_type" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
              <option value="">Select Fuel Type</option>
              <option value="diesel">Diesel</option>
              <option value="gasoline">Gasoline</option>
              <option value="electric">Electric</option>
              <option value="hybrid">Hybrid</option>
              <option value="lng">LNG</option>
              <option value="cng">CNG</option>
            </select>
          </div>

          <div>
            <label for="mileage" class="block text-sm font-medium text-gray-700">Current Mileage (km)</label>
            <input 
              type="number" 
              id="mileage" 
              v-model="formData.mileage" 
              min="0"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
              placeholder="e.g., 150000"
            >
          </div>
        </div>
      </div>

      <!-- Maintenance Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Maintenance Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="last_maintenance" class="block text-sm font-medium text-gray-700">Last Maintenance Date</label>
            <input 
              type="date" 
              id="last_maintenance" 
              v-model="formData.last_maintenance" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
          </div>

          <div>
            <label for="next_maintenance" class="block text-sm font-medium text-gray-700">Next Maintenance Date</label>
            <input 
              type="date" 
              id="next_maintenance" 
              v-model="formData.next_maintenance" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
          </div>

          <div class="md:col-span-2">
            <label for="maintenance_notes" class="block text-sm font-medium text-gray-700">Maintenance Notes</label>
            <textarea 
              id="maintenance_notes" 
              v-model="formData.maintenance_notes" 
              rows="3"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
              placeholder="Any maintenance notes or special requirements..."
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Insurance & Documentation -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Insurance & Documentation</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="insurance_company" class="block text-sm font-medium text-gray-700">Insurance Company</label>
            <input 
              type="text" 
              id="insurance_company" 
              v-model="formData.insurance_company" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
              placeholder="e.g., AXA, Allianz"
            >
          </div>

          <div>
            <label for="insurance_expiry" class="block text-sm font-medium text-gray-700">Insurance Expiry Date</label>
            <input 
              type="date" 
              id="insurance_expiry" 
              v-model="formData.insurance_expiry" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
          </div>

          <div>
            <label for="registration_expiry" class="block text-sm font-medium text-gray-700">Registration Expiry Date</label>
            <input 
              type="date" 
              id="registration_expiry" 
              v-model="formData.registration_expiry" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
          </div>

          <div>
            <label for="inspection_expiry" class="block text-sm font-medium text-gray-700">Technical Inspection Expiry</label>
            <input 
              type="date" 
              id="inspection_expiry" 
              v-model="formData.inspection_expiry" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            >
          </div>
        </div>
      </div>

      <!-- Additional Notes -->
      <div class="border-t border-gray-200 pt-6">
        <div>
          <label for="notes" class="block text-sm font-medium text-gray-700">Additional Notes</label>
          <textarea 
            id="notes" 
            v-model="formData.notes" 
            rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
            placeholder="Any additional information about this vehicle..."
          ></textarea>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
        <button 
          type="button" 
          @click="$emit('cancel')"
          class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
        >
          Cancel
        </button>
        <button 
          type="submit" 
          :disabled="isSubmitting"
          class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50"
        >
          <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ isSubmitting ? 'Saving...' : (vehicle ? 'Update Vehicle' : 'Add Vehicle') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
export default {
  name: 'VehicleForm',
  props: {
    subcontractors: {
      type: Array,
      default: () => []
    },
    vehicle: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      isSubmitting: false,
      errors: {},
      formData: {
        name: '',
        license_plate: '',
        brand: '',
        model: '',
        type: '',
        year: null,
        status: 'available',
        owner_type: 'company',
        capacity: '',
        fuel_type: '',
        mileage: null,
        last_maintenance: '',
        next_maintenance: '',
        maintenance_notes: '',
        insurance_company: '',
        insurance_expiry: '',
        registration_expiry: '',
        inspection_expiry: '',
        notes: '',
        subcontractor_id: null
      }
    }
  },
  computed: {
    currentYear() {
      return new Date().getFullYear()
    }
  },
  methods: {
    initializeForm() {
      if (this.vehicle) {
        // Edit mode - populate form with existing data
        Object.keys(this.formData).forEach(key => {
          if (this.vehicle[key] !== undefined) {
            this.formData[key] = this.vehicle[key]
          }
        })
        // Initialize subcontractor_id from owner_id if owner_type is subcontractor
        if (this.vehicle.owner_type === 'subcontractor' && this.vehicle.owner_id) {
          this.formData.subcontractor_id = this.vehicle.owner_id
        }
      } else {
        // Create mode - reset form
        this.formData = {
          name: '',
          license_plate: '',
          brand: '',
          model: '',
          type: '',
          year: null,
          status: 'available',
          owner_type: 'company',
          capacity: '',
          fuel_type: '',
          mileage: null,
          last_maintenance: '',
          next_maintenance: '',
          maintenance_notes: '',
          insurance_company: '',
          insurance_expiry: '',
          registration_expiry: '',
          inspection_expiry: '',
          notes: '',
          subcontractor_id: null
        }
      }
      this.errors = {}
    },

    validateForm() {
      this.errors = {}

      // Required fields validation
      if (!this.formData.name.trim()) {
        this.errors.name = 'Vehicle name is required'
      }

      if (!this.formData.license_plate.trim()) {
        this.errors.license_plate = 'License plate is required'
      }

      if (!this.formData.type) {
        this.errors.type = 'Type is required'
      }

      if (!this.formData.status) {
        this.errors.status = 'Status is required'
      }

      // Year validation
      if (this.formData.year && (this.formData.year < 1990 || this.formData.year > this.currentYear)) {
        this.errors.year = `Year must be between 1990 and ${this.currentYear}`
      }

      // Mileage validation
      if (this.formData.mileage && this.formData.mileage < 0) {
        this.errors.mileage = 'Mileage cannot be negative'
      }

      return Object.keys(this.errors).length === 0
    },
    async handleSubmit() {
      if (!this.validateForm()) {
        return
      }

      this.isSubmitting = true

      try {
        // Clean up the data before submitting
        const submitData = { ...this.formData }

        // Harmonize subcontractor_id to owner_id if owner_type is subcontractor
        if (submitData.owner_type === 'subcontractor') {
          submitData.owner_id = submitData.subcontractor_id
          delete submitData.subcontractor_id
        } else {
          // Remove subcontractor_id if not subcontractor owner
          delete submitData.subcontractor_id
        }
        
        // Convert empty strings to null for optional fields
        Object.keys(submitData).forEach(key => {
          if (submitData[key] === '') {
            submitData[key] = null
          }
        })

        // Set default owner type if not specified
        if (!submitData.owner_type) {
          submitData.owner_type = 'company'
        }

        // Make API call
        const apiUrl = '/api/test'
        const url = this.vehicle 
          ? `${apiUrl}/vehicles/${this.vehicle.id}` 
          : `${apiUrl}/vehicles`
        
        const method = this.vehicle ? 'PUT' : 'POST'
        
        const response = await fetch(url, {
          method: method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(submitData)
        })

        const result = await response.json()

        if (response.ok && result.success) {
          // Success - emit save event or show success message
          this.$emit('save', result.data)
          
          // Reset form if it's a create operation
          if (!this.vehicle) {
            this.initializeForm()
          }
          
          // Show success message
          alert(result.message || 'Vehicle saved successfully!')
          
        } else {
          // Handle API errors
          if (result.errors) {
            this.errors = result.errors
            // Show detailed validation errors in alert
            const errorMessages = Object.values(result.errors).flat().join('\n')
            alert('Validation errors:\n' + errorMessages)
          } else {
            alert(result.message || 'Error saving vehicle')
          }
        }
        
      } catch (error) {
        console.error('Network error saving vehicle:', error)
        alert('Network error: Unable to save vehicle. Please check your connection.')
      } finally {
        this.isSubmitting = false
      }
    }


  },
  mounted() {
    this.initializeForm()
  },
  watch: {
    vehicle: {
      handler() {
        this.initializeForm()
      },
      deep: true
    }
  }
}
</script>
