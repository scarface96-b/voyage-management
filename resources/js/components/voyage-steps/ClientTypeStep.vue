<template>
  <div class="space-y-8">
    <!-- Header Section -->
    <div class="text-center">
      <h2 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
        Étape 1 : Configuration du Voyage
      </h2>
      <p class="text-gray-600">Définissez les informations de base pour votre voyage</p>
    </div>

    <!-- Progress Indicator -->
    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <span class="font-medium text-gray-900">Configuration en cours</span>
        </div>
        <div class="text-sm text-gray-500">
          {{ completionPercentage }}% complété
        </div>
      </div>
      <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
        <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full transition-all duration-300" 
             :style="{ width: completionPercentage + '%' }"></div>
      </div>
    </div>

    <!-- Section Numéro de Facture -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
      <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-6 py-4">
        <h3 class="text-lg font-bold text-white flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          Numéro de Facture
        </h3>
        <p class="text-green-100 text-sm">Identifiant unique pour ce voyage</p>
      </div>
      <div class="p-6">
        <label for="invoiceNumber" class="block text-sm font-medium text-gray-700 mb-2">
          Numéro de facture *
        </label>
        <div class="relative">
          <input
            id="invoiceNumber"
            type="text"
            v-model="localData.invoiceNumber"
            @blur="checkInvoiceNumber"
            @input="clearInvoiceValidation"
            :class="[
              'w-full border-2 rounded-xl px-4 py-3 text-lg focus:ring-4 focus:ring-opacity-50 transition-all duration-200',
              invoiceValidation.isChecking ? 'border-yellow-400 focus:border-yellow-500 focus:ring-yellow-200' : '',
              invoiceValidation.isDuplicate ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : '',
              invoiceValidation.isValid ? 'border-green-500 focus:border-green-500 focus:ring-green-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200'
            ]"
            placeholder="Ex: FAC-2024-001"
          />
          <div v-if="invoiceValidation.isChecking" class="absolute right-3 top-1/2 transform -translate-y-1/2">
            <svg class="animate-spin h-5 w-5 text-yellow-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
        </div>
        
        <!-- Validation Messages -->
        <div v-if="invoiceValidation.isChecking" class="flex items-center mt-2 text-yellow-600">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
          </svg>
          <span class="text-sm">Vérification du numéro de facture...</span>
        </div>
        <div v-if="invoiceValidation.isDuplicate" class="flex items-center mt-2 text-red-600">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
          </svg>
          <span class="text-sm">Ce numéro de facture existe déjà. Veuillez en choisir un autre.</span>
        </div>
        <div v-if="invoiceValidation.isValid" class="flex items-center mt-2 text-green-600">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
          </svg>
          <span class="text-sm">Numéro de facture disponible.</span>
        </div>
        
        <button 
          type="button" 
          @click="generateUniqueInvoiceNumber" 
          class="mt-4 inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
          Générer un numéro unique
        </button>
      </div>
    </div>
    
    <!-- Section Client & Type -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
      <h3 class="text-lg font-medium mb-4">Client</h3>
      <div class="mb-4">
        <label for="client" class="block mb-1 font-medium">Sélectionnez un client</label>
        <select id="client" v-model="localData.client_id" class="w-full border rounded p-2">
          <option disabled value="">Veuillez sélectionner un client</option>
          <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.name }}</option>
        </select>
        <p v-if="clients.length === 0" class="text-sm text-orange-600 mt-1">
          Aucun client trouvé. Vérifiez la connexion à l'API.
        </p>
        <p v-else class="text-sm text-green-600 mt-1">
          {{ clients.length }} client(s) disponible(s)
        </p>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-medium">Type de voyage</label>
        <div class="space-y-2">
          <div>
            <label class="flex items-center">
              <input type="radio" value="aller_simple" v-model="localData.type_voyage" class="mr-2" /> 
              Aller simple
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="radio" value="aller_retour" v-model="localData.type_voyage" class="mr-2" /> 
              Aller-retour
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="radio" value="multi_destination" v-model="localData.type_voyage" class="mr-2" /> 
              Multi-destination
            </label>
          </div>
        </div>
      </div>
    </div>

    <!-- Section Transport Details -->
    <div class="bg-blue-50 p-4 rounded-lg mb-6">
      <h3 class="text-lg font-medium mb-4">Détails du Transport</h3>
      <div class="mb-4">
        <label for="transportType" class="block mb-1 font-medium">Type de Transport</label>
        <select id="transportType" v-model="localData.transportType" class="w-full border rounded p-2">
          <option disabled value="">Sélectionnez le type de transport</option>
          <option value="camion">Camion</option>
          <option value="fourgon">Fourgon</option>
          <option value="conteneur">Conteneur</option>
          <option value="autre">Autre</option>
        </select>
      </div>
      <div class="mb-4">
        <label for="cargoDescription" class="block mb-1 font-medium">Description de la Cargaison</label>
        <textarea id="cargoDescription" v-model="localData.cargoDescription" class="w-full border rounded p-2" rows="3" placeholder="Décrivez la cargaison à transporter..."></textarea>
      </div>
      <div class="mb-4 grid grid-cols-2 gap-4">
        <div>
          <label for="weight" class="block mb-1 font-medium">Poids</label>
          <input id="weight" type="number" v-model="localData.weight" class="w-full border rounded p-2" placeholder="Entrez le poids" />
        </div>
        <div>
          <label for="volumeUnit" class="block mb-1 font-medium">Unité</label>
          <select id="volumeUnit" v-model="localData.volumeUnit" class="w-full border rounded p-2">
            <option disabled value="">Sélectionnez l'unité</option>
            <option value="kg">kg</option>
            <option value="tonnes">tonnes</option>
            <option value="m³">m³</option>
            <option value="litres">litres</option>
          </select>
        </div>
      </div>
      <div class="mb-4">
        <label class="block mb-2 font-medium">Conditions Spéciales</label>
        <div class="space-y-2">
          <div>
            <label class="flex items-center">
              <input type="checkbox" v-model="localData.specialConditions.refrigerated" class="mr-2" /> 
              Transport réfrigéré requis
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="checkbox" v-model="localData.specialConditions.dangerous" class="mr-2" /> 
              Matières dangereuses (ADR)
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="checkbox" v-model="localData.specialConditions.fragile" class="mr-2" /> 
              Marchandises fragiles
            </label>
          </div>
        </div>
      </div>
    </div>

    <!-- Section Driver & Vehicle Assignment -->
    <div class="bg-green-50 p-4 rounded-lg mb-6">
      <h3 class="text-lg font-medium mb-4">Affectation Chauffeur & Véhicule (Optionnel)</h3>
      
      <!-- Driver Selection -->
      <div class="mb-4">
        <label for="driver" class="block mb-1 font-medium">Assigner un Chauffeur</label>
        <select id="driver" v-model="localData.driver_id" class="w-full border rounded p-2">
          <option disabled value="">Sélectionnez un chauffeur (optionnel)</option>
          <option v-for="driver in drivers" :key="driver.id" :value="driver.id">{{ driver.name }}</option>
        </select>
      </div>

      <!-- Vehicle Selection Type -->
      <div class="mb-4">
        <label class="block mb-2 font-medium">Type de Véhicule</label>
        <div class="space-y-2">
          <div>
            <label class="flex items-center">
              <input type="radio" value="company" v-model="localData.vehicleOwnerType" class="mr-2" /> 
              Véhicules de l'entreprise
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="radio" value="client" v-model="localData.vehicleOwnerType" class="mr-2" /> 
              Véhicules du client
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="radio" value="subcontractor" v-model="localData.vehicleOwnerType" class="mr-2" /> 
              Véhicules de sous-traitant
            </label>
          </div>
        </div>
      </div>

      <!-- Vehicle Selection -->
      <div class="mb-4">
        <label for="vehicle" class="block mb-1 font-medium">Assigner un Véhicule</label>
        <select id="vehicle" v-model="localData.vehicle_id" class="w-full border rounded p-2" :disabled="!localData.vehicleOwnerType">
          <option disabled value="">{{ getVehicleSelectPlaceholder() }}</option>
          <option v-for="vehicle in filteredVehicles" :key="vehicle.id" :value="vehicle.id">
            {{ vehicle.display_name || `${vehicle.name} - ${vehicle.license_plate}` }}
          </option>
        </select>
        <p v-if="!localData.vehicleOwnerType" class="text-sm text-gray-500 mt-1">
          Veuillez d'abord sélectionner un type de véhicule
        </p>
        <p v-else-if="filteredVehicles.length === 0" class="text-sm text-orange-600 mt-1">
          Aucun véhicule disponible pour ce type
        </p>
      </div>

      <!-- Vehicle Combination for Logistics -->
      <div v-if="localData.vehicleOwnerType" class="bg-blue-50 p-3 rounded-lg">
        <h4 class="text-md font-medium mb-2">Configuration Logistique</h4>
        <div class="space-y-2">
          <div>
            <label class="flex items-center">
              <input type="checkbox" v-model="localData.needsTractor" class="mr-2" /> 
              Tracteur requis
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="checkbox" v-model="localData.needsVan" class="mr-2" /> 
              Van/Remorque requis
            </label>
          </div>
        </div>
        <p class="text-xs text-gray-600 mt-2">
          Cochez les éléments nécessaires selon le type de transport
        </p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: ['formData'],
  data() {
    return {
      localData: { 
        ...this.formData,
        specialConditions: {
          refrigerated: false,
          dangerous: false,
          fragile: false
        },
        multiRoutes: this.formData.multiRoutes || [{ depart: '', arrive: '' }],
      },
      clients: [],
      drivers: [],
      vehicles: [],
      invoiceValidation: {
        isChecking: false,
        isDuplicate: false,
        isValid: false
      },
      checkTimeout: null,
    };
  },
  watch: {
    localData: {
      handler(newVal) {
        this.$emit('update:modelValue', newVal);
      },
      deep: true,
    },
    formData: {
      handler(newVal) {
        this.localData = { ...newVal };
        if (!this.localData.multiRoutes || this.localData.multiRoutes.length === 0) {
          this.localData.multiRoutes = [{ depart: '', arrive: '' }];
        }
      },
      deep: true,
    },
    'localData.client_id': {
      handler(newClientId) {
        console.log('Client changed to:', newClientId);
        // Reset vehicle selection when client changes
        if (this.localData.vehicleOwnerType === 'client') {
          this.localData.vehicle_id = '';
          console.log('Reset vehicle selection because client changed');
        }
      }
    }
  },
  computed: {
    completionPercentage() {
      const requiredFields = ['invoiceNumber', 'client_id', 'type_voyage'];
      const optionalFields = ['transportType', 'cargoDescription', 'weight', 'volumeUnit', 'driver_id', 'vehicleOwnerType', 'vehicle_id'];
      
      let filledRequired = 0;
      let filledOptional = 0;
      
      // Count filled required fields
      requiredFields.forEach(field => {
        if (this.localData[field] && this.localData[field].toString().trim()) {
          filledRequired++;
        }
      });
      
      // Count filled optional fields
      optionalFields.forEach(field => {
        if (this.localData[field] && this.localData[field].toString().trim()) {
          filledOptional++;
        }
      });
      
      // Check special conditions
      if (this.localData.specialConditions && 
          (this.localData.specialConditions.refrigerated || 
           this.localData.specialConditions.dangerous || 
           this.localData.specialConditions.fragile)) {
        filledOptional++;
      }
      
      // Required fields count for 70%, optional for 30%
      const requiredPercentage = (filledRequired / requiredFields.length) * 70;
      const optionalPercentage = (filledOptional / (optionalFields.length + 1)) * 30; // +1 for special conditions
      
      return Math.round(requiredPercentage + optionalPercentage);
    },

    isValid() {
      return this.localData.client_id && 
             this.localData.type_voyage && 
             this.localData.invoiceNumber &&
             this.localData.invoiceNumber.trim() !== '';
    },
    
    filteredVehicles() {
      if (!this.localData.vehicleOwnerType) {
        return [];
      }
      
      console.log('Filtering vehicles:', {
        vehicleOwnerType: this.localData.vehicleOwnerType,
        client_id: this.localData.client_id,
        allVehicles: this.vehicles
      });
      
      const filtered = this.vehicles.filter(vehicle => {
        switch (this.localData.vehicleOwnerType) {
          case 'company':
            return vehicle.owner_type === 'company' || !vehicle.owner_type;
          case 'client':
            // Si un client est sélectionné, ne montrer que ses véhicules
            if (this.localData.client_id) {
              const matches = vehicle.owner_type === 'client' && 
                             parseInt(vehicle.owner_id) === parseInt(this.localData.client_id);
              console.log('Vehicle check:', {
                vehicle: vehicle,
                owner_type: vehicle.owner_type,
                owner_id: vehicle.owner_id,
                client_id: this.localData.client_id,
                matches: matches
              });
              return matches;
            }
            // Sinon, montrer tous les véhicules clients
            return vehicle.owner_type === 'client';
          case 'subcontractor':
            return vehicle.owner_type === 'subcontractor';
          default:
            return false;
        }
      });
      
      console.log('Filtered vehicles result:', filtered);
      return filtered;
    },
  },
  methods: {
    addRoute() {
      this.localData.multiRoutes.push({ depart: '', arrive: '' });
    },
    
    getVehicleSelectPlaceholder() {
      if (!this.localData.vehicleOwnerType) {
        return 'Sélectionnez d\'abord un type de véhicule';
      }
      switch (this.localData.vehicleOwnerType) {
        case 'company':
          return 'Sélectionnez un véhicule de l\'entreprise';
        case 'client':
          return 'Sélectionnez un véhicule du client';
        case 'subcontractor':
          return 'Sélectionnez un véhicule de sous-traitant';
        default:
          return 'Sélectionnez un véhicule';
      }
    },
    
    async fetchClients() {
      try {
        // Use the clients endpoint to get real clients from the clients table
        let response = await fetch('http://localhost:8000/api/test/clients', {
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
        });
        
        if (response.ok) {
          const data = await response.json();
          this.clients = data.data || [];
          console.log('Loaded clients:', this.clients);
        } else {
          console.error('Failed to fetch clients, using fallback');
          // Fallback to empty array - no clients available
          this.clients = [];
        }
      } catch (error) {
        console.error('Error fetching clients:', error);
        // Fallback to empty array - no clients available
        this.clients = [];
      }
    },
    async fetchDrivers() {
      try {
        // Try test endpoint first, then regular endpoint
        let response = await fetch('http://localhost:8000/api/test/drivers', {
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel?.csrfToken || 'test'
          },
        });
        
        if (!response.ok) {
          response = await fetch('http://localhost:8000/api/users?role=driver', {
            headers: {
              'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
              'Content-Type': 'application/json',
            },
          });
        }
        
        if (response.ok) {
          const data = await response.json();
          this.drivers = data.data || [];
        } else {
          // Fallback to static data
          this.drivers = [
            { id: 1, name: 'Driver One' },
            { id: 2, name: 'Driver Two' },
          ];
        }
      } catch (error) {
        console.error('Error fetching drivers:', error);
        // Fallback to static data
        this.drivers = [
          { id: 1, name: 'Driver One' },
          { id: 2, name: 'Driver Two' },
        ];
      }
    },
    async fetchVehicles() {
      try {
        // Try test endpoint first, then regular endpoint
        let response = await fetch('http://localhost:8000/api/test/vehicles', {
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel?.csrfToken || 'test'
          },
        });
        
        if (!response.ok) {
          response = await fetch('http://localhost:8000/api/vehicles/available', {
            headers: {
              'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
              'Content-Type': 'application/json',
            },
          });
        }
        
        if (response.ok) {
          const data = await response.json();
          this.vehicles = data.data || [];
        } else {
          // Fallback to static data
          this.vehicles = [
            { id: 1, name: 'Truck 1', license_plate: 'ABC-123' },
            { id: 2, name: 'Van 1', license_plate: 'XYZ-789' },
          ];
        }
      } catch (error) {
        console.error('Error fetching vehicles:', error);
        // Fallback to static data
        this.vehicles = [
          { id: 1, name: 'Truck 1', license_plate: 'ABC-123' },
          { id: 2, name: 'Van 1', license_plate: 'XYZ-789' },
        ];
      }
    },
    
    // Invoice validation methods
    clearInvoiceValidation() {
      this.invoiceValidation = {
        isChecking: false,
        isDuplicate: false,
        isValid: false
      };
      
      // Clear any existing timeout
      if (this.checkTimeout) {
        clearTimeout(this.checkTimeout);
      }
    },
    
    async checkInvoiceNumber() {
      const invoiceNumber = this.localData.invoiceNumber?.trim();
      
      if (!invoiceNumber) {
        this.clearInvoiceValidation();
        return;
      }
      
      // Clear any existing timeout
      if (this.checkTimeout) {
        clearTimeout(this.checkTimeout);
      }
      
      // Set checking state
      this.invoiceValidation.isChecking = true;
      this.invoiceValidation.isDuplicate = false;
      this.invoiceValidation.isValid = false;
      
      // Debounce the check
      this.checkTimeout = setTimeout(async () => {
        try {
          const response = await fetch('/api/test/voyages', {
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          });
          
          if (response.ok) {
            const data = await response.json();
            const existingVoyages = data.data || [];
            
            // Check if invoice number already exists
            const isDuplicate = existingVoyages.some(voyage => 
              voyage.id_facture === invoiceNumber
            );
            
            this.invoiceValidation.isChecking = false;
            this.invoiceValidation.isDuplicate = isDuplicate;
            this.invoiceValidation.isValid = !isDuplicate;
          } else {
            this.invoiceValidation.isChecking = false;
          }
        } catch (error) {
          console.error('Error checking invoice number:', error);
          this.invoiceValidation.isChecking = false;
        }
      }, 500); // 500ms debounce
    },
    
    generateUniqueInvoiceNumber() {
      const timestamp = Date.now();
      const randomSuffix = Math.random().toString(36).substring(2, 8);
      const uniqueInvoice = `FAC-${timestamp}-${randomSuffix}`;
      
      this.localData.invoiceNumber = uniqueInvoice;
      
      // Clear validation state and mark as valid
      this.invoiceValidation = {
        isChecking: false,
        isDuplicate: false,
        isValid: true
      };
    },
  },
  mounted() {
    this.fetchClients();
    this.fetchDrivers();
    this.fetchVehicles();
  },
};
</script>
