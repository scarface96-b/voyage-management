<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Step 4: Transport Details</h2>
    <div class="mb-4">
      <label for="transportType" class="block mb-1 font-medium">Transport Type</label>
      <select id="transportType" v-model="localData.transportType" class="w-full border rounded p-2">
        <option disabled value="">Select transport type</option>
        <option value="camion">Camion (Truck)</option>
        <option value="fourgon">Fourgon (Van)</option>
        <option value="conteneur">Conteneur (Container)</option>
        <option value="autre">Autre (Other)</option>
      </select>
    </div>
    <div class="mb-4">
      <label for="cargoDescription" class="block mb-1 font-medium">Cargo Description</label>
      <textarea id="cargoDescription" v-model="localData.cargoDescription" class="w-full border rounded p-2" rows="3"></textarea>
    </div>
    <div class="mb-4 flex space-x-4">
      <div class="flex-1">
        <label for="weight" class="block mb-1 font-medium">Weight</label>
        <input id="weight" type="number" v-model="localData.weight" class="w-full border rounded p-2" />
      </div>
      <div class="flex-1">
        <label for="volumeUnit" class="block mb-1 font-medium">Unit</label>
        <select id="volumeUnit" v-model="localData.volumeUnit" class="w-full border rounded p-2">
          <option disabled value="">Select unit</option>
          <option value="kg">kg</option>
          <option value="m³">m³</option>
        </select>
      </div>
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-medium">Special Conditions</label>
      <div>
        <label><input type="checkbox" v-model="localData.specialConditions.refrigerated" /> Refrigerated</label>
      </div>
      <div>
        <label><input type="checkbox" v-model="localData.specialConditions.dangerous" /> Dangerous materials</label>
      </div>
      <div>
        <label><input type="checkbox" v-model="localData.specialConditions.fragile" /> Fragile goods</label>
      </div>
    </div>
    <div class="mb-4">
      <label for="driver" class="block mb-1 font-medium">Driver (optional)</label>
      <select id="driver" v-model="localData.driver" class="w-full border rounded p-2">
        <option disabled value="">Select driver</option>
        <option v-for="driver in drivers" :key="driver.id" :value="driver.id">{{ driver.name }}</option>
      </select>
    </div>
    <div class="mb-4">
      <label for="vehicle" class="block mb-1 font-medium">Vehicle (optional)</label>
      <select id="vehicle" v-model="localData.vehicle" class="w-full border rounded p-2">
        <option disabled value="">Select vehicle</option>
        <option v-for="vehicle in vehicles" :key="vehicle.id" :value="vehicle.id">{{ vehicle.plate }}</option>
      </select>
    </div>
    <div class="flex justify-between">
      <button @click="prevStep" class="bg-gray-300 px-4 py-2 rounded">Previous</button>
      <button @click="nextStep" :disabled="!isValid" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
    </div>
  </div>
</template>

<script>
export default {
  props: ['formData'],
  data() {
    return {
      localData: { ...this.formData },
      drivers: [],
      vehicles: [],
    };
  },
  computed: {
    isValid() {
      return this.localData.transportType && this.localData.cargoDescription;
    },
  },
  methods: {
    fetchDrivers() {
      // Fetch drivers from API or static list
      this.drivers = [
        { id: 1, name: 'Driver One' },
        { id: 2, name: 'Driver Two' },
      ];
    },
    fetchVehicles() {
      // Fetch vehicles from API or static list
      this.vehicles = [
        { id: 1, plate: 'ABC-123' },
        { id: 2, plate: 'XYZ-789' },
      ];
    },
    nextStep() {
      this.$emit('updateForm', this.localData);
      this.$emit('next');
    },
    prevStep() {
      this.$emit('updateForm', this.localData);
      this.$emit('prev');
    },
  },
  mounted() {
    this.fetchDrivers();
    this.fetchVehicles();
  },
};
</script>
