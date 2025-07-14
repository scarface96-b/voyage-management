<template>
  <div>
    <h2>Route</h2>
    <div>
      <label for="depart_place_type">Departure Location</label>
      <input
        id="depart_place_type"
        type="text"
        v-model="formData.depart_place_type"
        required
      />
    </div>
    <div>
      <label for="arrive_place_type">Arrival Location</label>
      <input
        id="arrive_place_type"
        type="text"
        v-model="formData.arrive_place_type"
        required
      />
    </div>
    <div>
      <label>Intermediate Stops (optional)</label>
      <div v-for="(stop, index) in formData.intermediate_stops" :key="index" class="stop-item">
        <input
          type="text"
          v-model="formData.intermediate_stops[index]"
          placeholder="Stop location"
        />
        <button type="button" @click="removeStop(index)">Remove</button>
      </div>
      <button type="button" @click="addStop">Add Stop</button>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    formData: Object,
  },
  methods: {
    addStop() {
      if (!this.formData.intermediate_stops) {
        this.$set(this.formData, 'intermediate_stops', []);
      }
      this.formData.intermediate_stops.push('');
    },
    removeStop(index) {
      this.formData.intermediate_stops.splice(index, 1);
    },
  },
};
</script>

<style scoped>
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
input[type="text"] {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
}
.stop-item {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 5px;
}
button {
  padding: 5px 10px;
}
</style>
