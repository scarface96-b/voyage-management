<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Étape 3: Horaires</h2>
    <div class="mb-4">
      <label for="departureDate" class="block mb-1 font-medium">Date de Départ</label>
      <input id="departureDate" type="date" v-model="localData.date_depart" class="w-full border rounded p-2" />
    </div>
    <div class="mb-4">
      <label for="departureTime" class="block mb-1 font-medium">Heure de Départ</label>
      <input id="departureTime" type="time" v-model="localData.heure_depart" class="w-full border rounded p-2" />
    </div>
    <div v-if="formData.type_voyage === 'aller_retour'" class="mb-4">
      <label for="returnDate" class="block mb-1 font-medium">Date de Retour</label>
      <input id="returnDate" type="date" v-model="localData.date_retour" class="w-full border rounded p-2" />
    </div>
    <div v-if="formData.type_voyage === 'aller_retour'" class="mb-4">
      <label for="returnTime" class="block mb-1 font-medium">Heure de Retour</label>
      <input id="returnTime" type="time" v-model="localData.heure_retour" class="w-full border rounded p-2" />
    </div>
    <div class="mb-4">
      <label for="estimatedDuration" class="block mb-1 font-medium">Durée Estimée (optionnel)</label>
      <input id="estimatedDuration" type="text" v-model="localData.estimated_duration" placeholder="ex: 3 heures, 2 jours" class="w-full border rounded p-2" />
    </div>
  </div>
</template>

<script>
export default {
  props: ['formData'],
  data() {
    return {
      localData: { ...this.formData },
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
      },
      deep: true,
    }
  },
  computed: {
    isValid() {
      return this.localData.date_depart && this.localData.heure_depart;
    },
  },
  methods: {},
};
</script>
