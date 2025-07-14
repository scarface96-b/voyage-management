<template>
  <div>
    <h2 class="text-xl font-semibold mb-6">Étape 1 : Informations Client et Numéro de Facture</h2>

    <!-- Section Numéro de Facture -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
      <label for="invoiceNumber" class="block mb-1 font-medium">Numéro de facture</label>
      <input
        id="invoiceNumber"
        type="text"
        v-model="localData.invoiceNumber"
        class="w-full border rounded p-2"
        placeholder="Entrez le numéro de facture"
      />
    </div>

    <!-- Section Client & Type -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
      <h3 class="text-lg font-medium mb-4">Client & Informations sur le voyage</h3>
      <div class="mb-4">
        <label for="client" class="block mb-1 font-medium">Sélectionnez un client</label>
        <select id="client" v-model="localData.client" class="w-full border rounded p-2">
          <option disabled value="">Veuillez sélectionner un client</option>
          <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.name }}</option>
        </select>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-medium">Type de voyage</label>
        <div class="space-y-2">
          <div>
            <label class="flex items-center">
              <input type="radio" value="aller_simple" v-model="localData.voyageType" class="mr-2" />
              Aller simple
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="radio" value="aller_retour" v-model="localData.voyageType" class="mr-2" />
              Aller-retour
            </label>
          </div>
          <div>
            <label class="flex items-center">
              <input type="radio" value="multi_destination" v-model="localData.voyageType" class="mr-2" />
              Multi-destination
            </label>
          </div>
        </div>
      </div>
    </div>

    <!-- Section Transport Details -->
    <div class="bg-blue-50 p-4 rounded-lg mb-6">
      <h3 class="text-lg font-medium mb-4">Détails du transport</h3>
      <div class="mb-4">
        <label for="transportType" class="block mb-1 font-medium">Type de transport</label>
        <select id="transportType" v-model="localData.transportType" class="w-full border rounded p-2">
          <option disabled value="">Sélectionnez le type de transport</option>
          <option value="camion">Camion (Truck)</option>
          <option value="fourgon">Fourgon (Van)</option>
          <option value="conteneur">Conteneur (Container)</option>
          <option value="autre">Autre (Other)</option>
        </select>
      </div>
      <div class="mb-4">
        <label for="cargoDescription" class="block mb-1 font-medium">Description du cargo</label>
        <textarea
          id="cargoDescription"
          v-model="localData.cargoDescription"
          class="w-full border rounded p-2"
          rows="3"
          placeholder="Décrivez le cargo à transporter..."
        ></textarea>
      </div>
      <div class="mb-4 grid grid-cols-2 gap-4">
        <div>
          <label for="weight" class="block mb-1 font-medium">Poids</label>
          <input
            id="weight"
            type="number"
            v-model="localData.weight"
            class="w-full border rounded p-2"
            placeholder="Entrez le poids"
          />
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
        <label class="block mb-2 font-medium">Conditions spéciales</label>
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
              Matériaux dangereux (ADR)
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
      <h3 class="text-lg font-medium mb-4">Assignation du chauffeur et du véhicule (optionnel)</h3>
      <div class="mb-4">
        <label for="driver" class="block mb-1 font-medium">Assigner un chauffeur</label>
        <select id="driver" v-model="localData.driver" class="w-full border rounded p-2">
          <option disabled value="">Sélectionnez un chauffeur (optionnel)</option>
          <option v-for="driver in drivers" :key="driver.id" :value="driver.id">{{ driver.name }}</option>
        </select>
      </div>
      <div class="mb-4">
        <label for="vehicle" class="block mb-1 font-medium">Assigner un véhicule</label>
        <select id="vehicle" v-model="localData.vehicle" class="w-full border rounded p-2">
          <option disabled value="">Sélectionnez un véhicule (optionnel)</option>
          <option v-for="vehicle in vehicles" :key="vehicle.id" :value="vehicle.id">{{ vehicle.name }} - {{ vehicle.license_plate }}</option>
        </select>
      </div>
    </div>

    <div class="flex justify-between">
      <button @click="$emit('prev')" disabled class="opacity-50 cursor-not-allowed bg-gray-300 px-4 py-2 rounded">Précédent</button>
      <button @click="nextStep" :disabled="!isValid" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-50">Suivant</button>
    </div>
  </div>
</template>


<script>
export default {
  props: ['formData'],
  data() {
    return {
      localData: { ...this.formData },
      clients: [],
      drivers: [],
      vehicles: [],
    };
  },
  computed: {
    isValid() {
      return (
        this.localData.client &&
        this.localData.voyageType &&
        this.localData.transportType &&
        this.localData.cargoDescription &&
        this.localData.invoiceNumber &&
        this.localData.invoiceNumber.trim() !== ''
      );
    },
  },
  methods: {
    nextStep() {
      this.$emit('updateForm', this.localData);
      this.$emit('next');
    },
    async fetchClients() {
      try {
        const response = await fetch('http://localhost:8000/api/clients/active', {
          headers: {
            Authorization: `Bearer ${localStorage.getItem('auth_token')}`,
            'Content-Type': 'application/json',
          },
        });
        if (response.ok) {
          const data = await response.json();
          this.clients = data.data || [];
        } else {
          // Fallback to static data
          this.clients = [
            { id: 1, name: 'Entreprise X' },
            { id: 2, name: 'Client Y' },
          ];
        }
      } catch (error) {
        console.error('Error fetching clients:', error);
        // Fallback to static data
        this.clients = [
          { id: 1, name: 'Entreprise X' },
          { id: 2, name: 'Client Y' },
        ];
      }
    },
    async fetchDrivers() {
      try {
        const response = await fetch('http://localhost:8000/api/users?role=driver', {
          headers: {
            Authorization: `Bearer ${localStorage.getItem('auth_token')}`,
            'Content-Type': 'application/json',
          },
        });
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
        const response = await fetch('http://localhost:8000/api/vehicles/available', {
          headers: {
            Authorization: `Bearer ${localStorage.getItem('auth_token')}`,
            'Content-Type': 'application/json',
          },
        });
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
  },
  mounted() {
    this.fetchClients();
    this.fetchDrivers();
    this.fetchVehicles();
  },
};
</script>


<style scoped>
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
select {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
}
</style>
