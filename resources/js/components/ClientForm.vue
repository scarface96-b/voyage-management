<template>
  <div class="client-form bg-white rounded-xl shadow-lg overflow-hidden">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
      <h3 class="text-xl font-bold text-white flex items-center">
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
        </svg>
        {{ client ? 'Modifier Client' : 'Nouveau Client' }}
      </h3>
      <p class="mt-1 text-blue-100">
        {{ client ? 'Mettre à jour les informations client' : 'Ajouter un nouveau client à votre base de données' }}
      </p>
    </div>

    <!-- Progress Indicator -->
    <div class="px-6 py-3 bg-gray-50 border-b">
      <div class="flex items-center justify-between text-sm">
        <span class="text-gray-600">Progression du formulaire</span>
        <span class="text-blue-600 font-medium">{{ completionPercentage }}% complété</span>
      </div>
      <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
        <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full transition-all duration-300" 
             :style="{ width: completionPercentage + '%' }"></div>
      </div>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6">
      <!-- Basic Information -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Full Name / Company Name *</label>
          <input 
            type="text" 
            id="name" 
            v-model="formData.name" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            placeholder="e.g., John Doe or ABC Company"
          >
          <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
        </div>

        <div>
          <label for="company" class="block text-sm font-medium text-gray-700">Company (if different)</label>
          <input 
            type="text" 
            id="company" 
            v-model="formData.company" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            placeholder="e.g., ABC Logistics"
          >
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email Address *</label>
          <input 
            type="email" 
            id="email" 
            v-model="formData.email" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            placeholder="e.g., john@example.com"
          >
          <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
        </div>

        <div>
          <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number *</label>
          <input 
            type="tel" 
            id="phone" 
            v-model="formData.phone" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            placeholder="e.g., +33 1 23 45 67 89"
          >
          <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
        </div>

        <div>
          <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
          <select 
            id="status" 
            v-model="formData.status" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
          >
            <option value="">Select Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="prospect">Prospect</option>
          </select>
          <p v-if="errors.status" class="mt-1 text-sm text-red-600">{{ errors.status }}</p>
        </div>

        <div>
          <label for="type" class="block text-sm font-medium text-gray-700">Client Type *</label>
          <select 
            id="type" 
            v-model="formData.type" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
          >
            <option value="">Select Type</option>
            <option value="individual">Individual</option>
            <option value="company">Company</option>
          </select>
          <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
        </div>
      </div>

      <!-- Address Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Address Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="md:col-span-2">
            <label for="address" class="block text-sm font-medium text-gray-700">Street Address</label>
            <input 
              type="text" 
              id="address" 
              v-model="formData.address" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., 123 Main Street"
            >
          </div>

          <div>
            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
            <input 
              type="text" 
              id="city" 
              v-model="formData.city" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., Paris"
            >
          </div>

          <div>
            <label for="postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
            <input 
              type="text" 
              id="postal_code" 
              v-model="formData.postal_code" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., 75001"
            >
          </div>

          <div>
            <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
            <select 
              id="country" 
              v-model="formData.country" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            >
              <option value="">Select Country</option>
              <option value="FR">France</option>
              <option value="DE">Germany</option>
              <option value="ES">Spain</option>
              <option value="IT">Italy</option>
              <option value="BE">Belgium</option>
              <option value="NL">Netherlands</option>
              <option value="CH">Switzerland</option>
              <option value="AT">Austria</option>
              <option value="PT">Portugal</option>
              <option value="LU">Luxembourg</option>
            </select>
          </div>

          <div>
            <label for="region" class="block text-sm font-medium text-gray-700">Region/State</label>
            <input 
              type="text" 
              id="region" 
              v-model="formData.region" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., Île-de-France"
            >
          </div>
        </div>
      </div>

      <!-- Business Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Business Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="industry" class="block text-sm font-medium text-gray-700">Industry</label>
            <select 
              id="industry" 
              v-model="formData.industry" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            >
              <option value="">Select Industry</option>
              <option value="manufacturing">Manufacturing</option>
              <option value="retail">Retail</option>
              <option value="construction">Construction</option>
              <option value="agriculture">Agriculture</option>
              <option value="automotive">Automotive</option>
              <option value="food_beverage">Food & Beverage</option>
              <option value="chemicals">Chemicals</option>
              <option value="textiles">Textiles</option>
              <option value="electronics">Electronics</option>
              <option value="pharmaceuticals">Pharmaceuticals</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div>
            <label for="tax_number" class="block text-sm font-medium text-gray-700">Tax Number / VAT ID</label>
            <input 
              type="text" 
              id="tax_number" 
              v-model="formData.tax_number" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., FR12345678901"
            >
          </div>

          <div>
            <label for="website" class="block text-sm font-medium text-gray-700">Website</label>
            <input 
              type="url" 
              id="website" 
              v-model="formData.website" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., https://www.example.com"
            >
          </div>

          <div>
            <label for="annual_revenue" class="block text-sm font-medium text-gray-700">Annual Revenue (€)</label>
            <input 
              type="number" 
              id="annual_revenue" 
              v-model="formData.annual_revenue" 
              min="0"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
              placeholder="e.g., 1000000"
            >
          </div>
        </div>
      </div>

      <!-- Vehicle Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Véhicules du Client</h4>
        <p class="text-sm text-gray-600 mb-4">Indiquez les types de véhicules que possède ce client</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-4">
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input 
                  id="has_truck" 
                  type="checkbox" 
                  v-model="formData.has_truck"
                  class="focus:ring-purple-500 h-4 w-4 text-purple-600 border-gray-300 rounded"
                >
              </div>
              <div class="ml-3 text-sm">
                <label for="has_truck" class="font-medium text-gray-700">Possède un Tracteur</label>
                <p class="text-gray-500">Le client dispose de tracteurs routiers</p>
              </div>
            </div>

            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input 
                  id="has_van" 
                  type="checkbox" 
                  v-model="formData.has_van"
                  class="focus:ring-purple-500 h-4 w-4 text-purple-600 border-gray-300 rounded"
                >
              </div>
              <div class="ml-3 text-sm">
                <label for="has_van" class="font-medium text-gray-700">Possède un Van/Fourgon</label>
                <p class="text-gray-500">Le client dispose de vans ou fourgons</p>
              </div>
            </div>
          </div>

          <div class="space-y-4">
            <div v-if="formData.has_truck">
              <label for="truck_count" class="block text-sm font-medium text-gray-700">Nombre de Tracteurs</label>
              <input 
                type="number" 
                id="truck_count" 
                v-model="formData.truck_count" 
                min="0"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
                placeholder="ex: 3"
              >
            </div>

            <div v-if="formData.has_van">
              <label for="van_count" class="block text-sm font-medium text-gray-700">Nombre de Vans/Fourgons</label>
              <input 
                type="number" 
                id="van_count" 
                v-model="formData.van_count" 
                min="0"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
                placeholder="ex: 5"
              >
            </div>
          </div>
        </div>

        <div class="mt-4">
          <label for="vehicle_notes" class="block text-sm font-medium text-gray-700">Notes sur les Véhicules</label>
          <textarea 
            id="vehicle_notes" 
            v-model="formData.vehicle_notes" 
            rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            placeholder="Informations supplémentaires sur les véhicules du client (marques, modèles, spécificités...)"
          ></textarea>
        </div>
      </div>

      <!-- Contact Preferences -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Contact Preferences</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="preferred_contact_method" class="block text-sm font-medium text-gray-700">Preferred Contact Method</label>
            <select 
              id="preferred_contact_method" 
              v-model="formData.preferred_contact_method" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            >
              <option value="">Select Method</option>
              <option value="email">Email</option>
              <option value="phone">Phone</option>
              <option value="sms">SMS</option>
              <option value="mail">Mail</option>
            </select>
          </div>

          <div>
            <label for="preferred_language" class="block text-sm font-medium text-gray-700">Preferred Language</label>
            <select 
              id="preferred_language" 
              v-model="formData.preferred_language" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            >
              <option value="">Select Language</option>
              <option value="fr">French</option>
              <option value="en">English</option>
              <option value="de">German</option>
              <option value="es">Spanish</option>
              <option value="it">Italian</option>
            </select>
          </div>

          <div class="md:col-span-2">
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input 
                  id="marketing_consent" 
                  type="checkbox" 
                  v-model="formData.marketing_consent"
                  class="focus:ring-purple-500 h-4 w-4 text-purple-600 border-gray-300 rounded"
                >
              </div>
              <div class="ml-3 text-sm">
                <label for="marketing_consent" class="font-medium text-gray-700">Marketing Consent</label>
                <p class="text-gray-500">Client agrees to receive marketing communications</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Additional Information -->
      <div class="border-t border-gray-200 pt-6">
        <div>
          <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
          <textarea 
            id="notes" 
            v-model="formData.notes" 
            rows="4"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
            placeholder="Any additional information about this client..."
          ></textarea>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
        <button 
          type="button" 
          @click="$emit('cancel')"
          class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500"
        >
          Cancel
        </button>
        <button 
          type="submit" 
          :disabled="isSubmitting"
          class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50"
        >
          <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ isSubmitting ? 'Saving...' : (client ? 'Update Client' : 'Add Client') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ClientForm',
  props: {
    client: {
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
        company: '',
        email: '',
        phone: '',
        status: 'active',
        type: '',
        address: '',
        city: '',
        postal_code: '',
        country: '',
        region: '',
        industry: '',
        tax_number: '',
        website: '',
        annual_revenue: null,
        preferred_contact_method: '',
        preferred_language: '',
        marketing_consent: false,
        has_truck: false,
        has_van: false,
        truck_count: null,
        van_count: null,
        vehicle_notes: '',
        notes: ''
      }
    }
  },
  computed: {
    completionPercentage() {
      const requiredFields = ['name', 'email', 'phone', 'status', 'type'];
      const optionalFields = ['company', 'address', 'city', 'postal_code', 'country', 'region', 'industry', 'tax_number', 'website', 'annual_revenue', 'preferred_contact_method', 'preferred_language', 'vehicle_notes', 'notes'];
      
      let filledRequired = 0;
      let filledOptional = 0;
      
      // Count filled required fields
      requiredFields.forEach(field => {
        if (this.formData[field] && this.formData[field].toString().trim()) {
          filledRequired++;
        }
      });
      
      // Count filled optional fields
      optionalFields.forEach(field => {
        if (this.formData[field] && this.formData[field].toString().trim()) {
          filledOptional++;
        }
      });
      
      // Required fields count for 70%, optional for 30%
      const requiredPercentage = (filledRequired / requiredFields.length) * 70;
      const optionalPercentage = (filledOptional / optionalFields.length) * 30;
      
      return Math.round(requiredPercentage + optionalPercentage);
    }
  },
  methods: {
    initializeForm() {
      if (this.client) {
        // Edit mode - populate form with existing data
        Object.keys(this.formData).forEach(key => {
          if (this.client[key] !== undefined) {
            this.formData[key] = this.client[key]
          }
        })
      } else {
        // Create mode - reset form
        this.formData = {
          name: '',
          company: '',
          email: '',
          phone: '',
          status: 'active',
          type: '',
          address: '',
          city: '',
          postal_code: '',
          country: '',
          region: '',
          industry: '',
          tax_number: '',
          website: '',
          annual_revenue: null,
          preferred_contact_method: '',
          preferred_language: '',
          marketing_consent: false,
          has_truck: false,
          has_van: false,
          truck_count: null,
          van_count: null,
          vehicle_notes: '',
          notes: ''
        }
      }
      this.errors = {}
    },
    validateForm() {
      this.errors = {}

      // Required fields validation
      if (!this.formData.name.trim()) {
        this.errors.name = 'Name is required'
      }

      if (!this.formData.email.trim()) {
        this.errors.email = 'Email is required'
      } else if (!this.isValidEmail(this.formData.email)) {
        this.errors.email = 'Please enter a valid email address'
      }

      if (!this.formData.phone.trim()) {
        this.errors.phone = 'Phone number is required'
      }

      if (!this.formData.status) {
        this.errors.status = 'Status is required'
      }

      if (!this.formData.type) {
        this.errors.type = 'Client type is required'
      }

      // Website validation
      if (this.formData.website && !this.isValidUrl(this.formData.website)) {
        this.errors.website = 'Please enter a valid URL'
      }

      // Annual revenue validation
      if (this.formData.annual_revenue && this.formData.annual_revenue < 0) {
        this.errors.annual_revenue = 'Annual revenue cannot be negative'
      }

      return Object.keys(this.errors).length === 0
    },
    isValidEmail(email) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      return emailRegex.test(email)
    },
    isValidUrl(url) {
      try {
        new URL(url)
        return true
      } catch {
        return false
      }
    },
    async handleSubmit() {
      if (!this.validateForm()) {
        return
      }

      this.isSubmitting = true

      try {
        // Clean up the data before submitting
        const submitData = { ...this.formData }
        
        // Convert empty strings to null for optional fields
        Object.keys(submitData).forEach(key => {
          if (submitData[key] === '') {
            submitData[key] = null
          }
        })

        // Emit the save event with the form data
        this.$emit('save', submitData)
        
        // Reset form if it's a create operation
        if (!this.client) {
          this.initializeForm()
        }
      } catch (error) {
        console.error('Error saving client:', error)
        // Handle error (show notification, etc.)
      } finally {
        this.isSubmitting = false
      }
    }
  },
  mounted() {
    this.initializeForm()
  },
  watch: {
    client: {
      handler() {
        this.initializeForm()
      },
      deep: true
    }
  }
}
</script>
