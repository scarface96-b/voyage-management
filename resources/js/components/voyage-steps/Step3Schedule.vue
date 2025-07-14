<template>
  <div>
    <h2>Schedule</h2>
    <div>
      <label for="date_depart">Departure Date</label>
      <input
        id="date_depart"
        type="date"
        v-model="formData.date_depart"
        required
      />
    </div>
    <div>
      <label for="heure_depart">Departure Time</label>
      <input
        id="heure_depart"
        type="time"
        v-model="formData.heure_depart"
        required
      />
    </div>
    <div>
      <label for="date_retour">Return Date (optional)</label>
      <input
        id="date_retour"
        type="date"
        v-model="formData.date_retour"
      />
    </div>
    <div>
      <label for="heure_retour">Return Time (optional)</label>
      <input
        id="heure_retour"
        type="time"
        v-model="formData.heure_retour"
      />
    </div>
    <div>
      <label for="estimated_duration">Estimated Duration (optional)</label>
      <input
        id="estimated_duration"
        type="text"
        v-model="formData.estimated_duration"
        placeholder="e.g., 3 hours"
      />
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
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
input {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
}
</style>
