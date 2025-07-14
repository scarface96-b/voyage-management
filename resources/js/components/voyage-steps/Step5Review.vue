<template>
  <div>
    <h2>Review &amp; Confirm</h2>
    <div class="review-section">
      <h3>Client &amp; Type</h3>
      <p><strong>Client ID:</strong> {{ formData.client_id }}</p>
      <p><strong>Type of Voyage:</strong> {{ formData.type_voyage }}</p>
    </div>
    <div class="review-section">
      <h3>Route</h3>
      <p><strong>Departure Location:</strong> {{ formData.depart_place_type }}</p>
      <p><strong>Arrival Location:</strong> {{ formData.arrive_place_type }}</p>
      <p><strong>Intermediate Stops:</strong> 
        <span v-if="formData.intermediate_stops && formData.intermediate_stops.length">
          {{ formData.intermediate_stops.join(', ') }}
        </span>
        <span v-else>None</span>
      </p>
    </div>
    <div class="review-section">
      <h3>Schedule</h3>
      <p><strong>Departure Date:</strong> {{ formData.date_depart }}</p>
      <p><strong>Departure Time:</strong> {{ formData.heure_depart }}</p>
      <p><strong>Return Date:</strong> {{ formData.date_retour || 'N/A' }}</p>
      <p><strong>Return Time:</strong> {{ formData.heure_retour || 'N/A' }}</p>
      <p><strong>Estimated Duration:</strong> {{ formData.estimated_duration || 'N/A' }}</p>
    </div>
    <div class="review-section">
      <h3>Details</h3>
      <p><strong>Transport Type:</strong> {{ formData.transport_type }}</p>
      <p><strong>Cargo Description:</strong> {{ formData.cargo_description || 'N/A' }}</p>
      <p><strong>Weight:</strong> {{ formData.weight || 'N/A' }}</p>
      <p><strong>Volume:</strong> {{ formData.volume || 'N/A' }}</p>
      <p><strong>Special Requirements:</strong> {{ formData.special_requirements || 'N/A' }}</p>
      <p><strong>Driver ID:</strong> {{ formData.driver_id || 'N/A' }}</p>
      <p><strong>Vehicle ID:</strong> {{ formData.vehicle_id || 'N/A' }}</p>
    </div>
    <div>
      <label>
        <input type="checkbox" v-model="formData.confirm" />
        I confirm all details are correct
      </label>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    formData: Object,
  },
};
</script>

<style scoped>
.review-section {
  margin-bottom: 15px;
}
h3 {
  margin-bottom: 5px;
}
p {
  margin: 2px 0;
}
label {
  font-weight: bold;
  display: flex;
  align-items: center;
  gap: 8px;
}
</style>
