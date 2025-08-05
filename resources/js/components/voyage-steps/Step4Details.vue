<template>
  <div>
    <h2>Details</h2>
    <div>
      <label for="transport_type">Type of Transport</label>
      <select id="transport_type" v-model="formData.transport_type" required>
        <option value="" disabled>Select transport type</option>
        <option value="truck">Truck</option>
        <option value="van">Van</option>
        <option value="container">Container</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div>
      <label for="cargo_description">Cargo Description</label>
      <textarea id="cargo_description" v-model="formData.cargo_description" rows="3"></textarea>
    </div>
    <div>
      <label for="weight">Weight</label>
      <input id="weight" type="number" v-model.number="formData.weight" min="0" />
    </div>
    <div>
      <label for="volume">Volume</label>
      <input id="volume" type="number" v-model.number="formData.volume" min="0" />
    </div>
    <div>
      <label for="special_requirements">Special Requirements</label>
      <input id="special_requirements" type="text" v-model="formData.special_requirements" />
    </div>
    
    <!-- Financial Information -->
    <div class="financial-section">
      <h3>Financial Information</h3>
      <div class="financial-grid">
        <div>
          <label for="montant_achat">Purchase Amount (€)</label>
          <input id="montant_achat" type="number" v-model.number="formData.montant_achat" min="0" step="0.01" />
        </div>
        <div>
          <label for="montant_vente">Sale Amount (€)</label>
          <input id="montant_vente" type="number" v-model.number="formData.montant_vente" min="0" step="0.01" />
        </div>
        <div>
          <label for="modalites_paiement">Payment Method</label>
          <select id="modalites_paiement" v-model="formData.modalites_paiement">
            <option value="">Select payment method</option>
            <option value="virement">Bank Transfer</option>
            <option value="cheque">Check</option>
            <option value="especes">Cash</option>
            <option value="carte">Card</option>
          </select>
        </div>
        <div>
          <label for="echeances">Due Date</label>
          <input id="echeances" type="date" v-model="formData.echeances" />
        </div>
      </div>
    </div>
    <div>
      <label for="driver_id">Driver</label>
      <select id="driver_id" v-model="formData.driver_id">
        <option value="" disabled>Select a driver</option>
        <option v-for="driver in drivers" :key="driver.id" :value="driver.id">
          {{ driver.name }}
        </option>
      </select>
    </div>
    <div>
      <label for="vehicle_id">Vehicle</label>
      <select id="vehicle_id" v-model="formData.vehicle_id">
        <option value="" disabled>Select a vehicle</option>
        <option v-for="vehicle in vehicles" :key="vehicle.id" :value="vehicle.id">
          {{ vehicle.name }}
        </option>
      </select>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    formData: Object,
    drivers: Array,
    vehicles: Array,
  },
};
</script>

<style scoped>
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
input, select, textarea {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
}

.financial-section {
  margin-top: 20px;
  padding: 15px;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background-color: #f8fafc;
}

.financial-section h3 {
  margin-top: 0;
  margin-bottom: 15px;
  color: #2d3748;
  font-size: 1.1rem;
}

.financial-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

@media (max-width: 768px) {
  .financial-grid {
    grid-template-columns: 1fr;
  }
}
</style>
