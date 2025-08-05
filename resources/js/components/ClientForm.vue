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

      <!-- Vehicle Information -->
      <div class="border-t border-gray-200 pt-6">
        <div class="flex items-center justify-between mb-4">
          <h4 class="text-md font-medium text-gray-900">Véhicules du Client</h4>
          <button 
            type="button" 
            @click="showVehicleModal = true"
            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Ajouter Véhicule
          </button>
        </div>
        
        <div v-if="vehicles.length === 0" class="text-center py-8 text-gray-500">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
          <p class="mt-2">Aucun véhicule ajouté</p>
          <p class="text-sm">Cliquez sur "Ajouter Véhicule" pour commencer</p>
        </div>
        
        <div v-else class="space-y-4">
          <div 
            v-for="(vehicle, index) in vehicles" 
            :key="index"
            class="border border-gray-200 rounded-lg p-4 bg-gray-50"
          >
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <h5 class="font-medium text-gray-900">{{ vehicle.name }}</h5>
                <div class="mt-1 text-sm text-gray-600">
                  <span class="inline-block mr-4">Type: {{ getTypeLabel(vehicle.type) }}</span>
                  <span v-if="vehicle.brand" class="inline-block mr-4">Marque: {{ vehicle.brand }}</span>
                  <span v-if="vehicle.model" class="inline-block mr-4">Modèle: {{ vehicle.model }}</span>
                  <span v-if="vehicle.year" class="inline-block mr-4">Année: {{ vehicle.year }}</span>
                </div>
                <div v-if="vehicle.license_plate" class="mt-1 text-sm text-gray-600">
                  Plaque: {{ vehicle.license_plate }}
                </div>
                <div v-if="vehicle.capacity" class="mt-1 text-sm text-gray-600">
                  Capacité: {{ vehicle.capacity }} tonnes
                </div>
              </div>
              <button 
                type="button" 
                @click="removeVehicle(index)"
                class="ml-4 text-red-600 hover:text-red-800"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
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

    <!-- Vehicle Modal -->
    <div v-if="showVehicleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Ajouter un Véhicule</h3>
            <button type="button" @click="closeVehicleModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          
          <form @submit.prevent="addVehicle" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="vehicle_name" class="block text-sm font-medium text-gray-700">Nom du Véhicule *</label>
                <input 
                  type="text" 
                  id="vehicle_name" 
                  v-model="currentVehicle.name" 
                  required
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
              </div>
              
              <div>
                <label for="vehicle_type" class="block text-sm font-medium text-gray-700">Type *</label>
                <select 
                  id="vehicle_type" 
                  v-model="currentVehicle.type" 
                  required
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
                  <option value="">Sélectionner un type</option>
                  <option value="truck">Camion</option>
                  <option value="van">Fourgon</option>
                  <option value="trailer">Remorque</option>
                  <option value="semi_trailer">Semi-remorque</option>
                  <option value="other">Autre</option>
                </select>
              </div>
              
              <div>
                <label for="vehicle_brand" class="block text-sm font-medium text-gray-700">Marque</label>
                <input 
                  type="text" 
                  id="vehicle_brand" 
                  v-model="currentVehicle.brand" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
              </div>
              
              <div>
                <label for="vehicle_model" class="block text-sm font-medium text-gray-700">Modèle</label>
                <input 
                  type="text" 
                  id="vehicle_model" 
                  v-model="currentVehicle.model" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
              </div>
              
              <div>
                <label for="vehicle_year" class="block text-sm font-medium text-gray-700">Année</label>
                <input 
                  type="number" 
                  id="vehicle_year" 
                  v-model="currentVehicle.year" 
                  min="1900" 
                  max="2030" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
              </div>
              
              <div>
                <label for="vehicle_license_plate" class="block text-sm font-medium text-gray-700">Plaque d'immatriculation</label>
                <input 
                  type="text" 
                  id="vehicle_license_plate" 
                  v-model="currentVehicle.license_plate" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
              </div>
              
              <div>
                <label for="vehicle_capacity" class="block text-sm font-medium text-gray-700">Capacité (tonnes)</label>
                <input 
                  type="number" 
                  id="vehicle_capacity" 
                  v-model="currentVehicle.capacity" 
                  step="0.1" 
                  min="0" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
              </div>
              
              <div>
                <label for="vehicle_fuel_type" class="block text-sm font-medium text-gray-700">Type de carburant</label>
                <select 
                  id="vehicle_fuel_type" 
                  v-model="currentVehicle.fuel_type" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                >
                  <option value="diesel">Diesel</option>
                  <option value="gasoline">Essence</option>
                  <option value="electric">Électrique</option>
                  <option value="hybrid">Hybride</option>
                  <option value="other">Autre</option>
                </select>
              </div>
            </div>
            
            <div>
              <label for="vehicle_notes" class="block text-sm font-medium text-gray-700">Notes</label>
              <textarea 
                id="vehicle_notes" 
                v-model="currentVehicle.notes" 
                rows="3" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
              ></textarea>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
              <button 
                type="button" 
                @click="closeVehicleModal" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
              >
                Annuler
              </button>
              <button 
                type="submit" 
                class="px-4 py-2 rounded-md bg-green-600 text-white text-sm font-medium hover:bg-green-700"
              >
                Ajouter Véhicule
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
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
      showVehicleModal: false,
      vehicles: [],
      currentVehicle: {
        name: '',
        type: '',
        brand: '',
        model: '',
        year: '',
        license_plate: '',
        capacity: '',
        fuel_type: 'diesel',
        notes: ''
      },
      formData: {
        name: '',
        company: '',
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
        notes: ''
      }
    }
  },
  computed: {
    completionPercentage() {
      const requiredFields = ['name', 'phone', 'status', 'type'];
      const optionalFields = ['company', 'address', 'city', 'postal_code', 'country', 'region', 'industry', 'tax_number', 'website', 'annual_revenue', 'preferred_contact_method', 'preferred_language', 'notes'];
      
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
        // Populate form with existing client data
        Object.keys(this.formData).forEach(key => {
          if (this.client[key] !== undefined) {
            this.formData[key] = this.client[key];
          }
        });
        
        // Load client vehicles if they exist
        if (this.client.vehicles) {
          this.vehicles = [...this.client.vehicles];
        }
      }
    },
    
    async handleSubmit() {
      this.errors = {};
      this.isSubmitting = true;
      
      try {
        // Prepare data for submission
        const submitData = {
          ...this.formData,
          vehicles: this.vehicles
        };
        
        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        // Make API request to save client
        const response = await fetch('/crm/clients', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(submitData)
        });
        
        if (response.ok) {
          const result = await response.json();
          
          // Show success message
          alert('Client créé avec succès!');
          
          // Emit success event to parent component
          this.$emit('submit', result);
          
          // Reset form
          this.resetForm();
          
          // Redirect to clients list or emit close event
          if (window.location.pathname.includes('/crm/clients/create')) {
            window.location.href = '/crm/clients';
          }
          
        } else {
          // Handle validation errors
          if (response.status === 422) {
            const errorData = await response.json();
            this.errors = errorData.errors || {};
            alert('Veuillez corriger les erreurs dans le formulaire.');
          } else {
            throw new Error('Erreur lors de la création du client');
          }
        }
        
      } catch (error) {
        console.error('Error submitting form:', error);
        alert('Erreur lors de la création du client. Veuillez réessayer.');
      } finally {
        this.isSubmitting = false;
      }
    },
    
    resetForm() {
      this.formData = {
        name: '',
        company: '',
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
        notes: ''
      };
      this.vehicles = [];
      this.errors = {};
    },
    
    addVehicle() {
      // Validate required vehicle fields
      if (!this.currentVehicle.name || !this.currentVehicle.type) {
        alert('Veuillez remplir au moins le nom et le type du véhicule.');
        return;
      }
      
      // Add vehicle to the list
      this.vehicles.push({ ...this.currentVehicle });
      
      // Reset current vehicle form
      this.resetCurrentVehicle();
      
      // Close modal
      this.closeVehicleModal();
    },
    
    removeVehicle(index) {
      if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')) {
        this.vehicles.splice(index, 1);
      }
    },
    
    closeVehicleModal() {
      this.showVehicleModal = false;
      this.resetCurrentVehicle();
    },
    
    resetCurrentVehicle() {
      this.currentVehicle = {
        name: '',
        type: '',
        brand: '',
        model: '',
        year: '',
        license_plate: '',
        capacity: '',
        fuel_type: 'diesel',
        notes: ''
      };
    },
    
    getTypeLabel(type) {
      const labels = {
        'truck': 'Camion',
        'van': 'Fourgon',
        'trailer': 'Remorque',
        'semi_trailer': 'Semi-remorque',
        'other': 'Autre'
      };
      return labels[type] || type;
    }
  },
  
  mounted() {
    this.initializeForm();
  },
  
  watch: {
    client: {
      handler() {
        this.initializeForm();
      },
      deep: true
    }
  }
}
</script>

<style scoped>
.client-form {
  max-width: 100%;
}

.client-form .form-section {
  margin-bottom: 2rem;
}

.client-form .form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1rem;
}

.client-form .progress-bar {
  transition: width 0.3s ease-in-out;
}

.client-form .vehicle-card {
  transition: all 0.2s ease-in-out;
}

.client-form .vehicle-card:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.client-form .modal-overlay {
  backdrop-filter: blur(4px);
}

.client-form .form-input:focus {
  box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.1);
}

.client-form .btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  transition: all 0.2s ease-in-out;
}

.client-form .btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(147, 51, 234, 0.4);
}

.client-form .btn-secondary {
  transition: all 0.2s ease-in-out;
}

.client-form .btn-secondary:hover {
  transform: translateY(-1px);
}

@media (max-width: 768px) {
  .client-form .form-grid {
    grid-template-columns: 1fr;
  }
  
  .client-form .modal-content {
    margin: 1rem;
    width: calc(100% - 2rem);
  }
}
</style>
