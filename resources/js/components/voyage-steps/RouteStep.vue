<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Étape 2: Itinéraire</h2>
    
    <!-- Single Route (Aller simple / Aller-retour) -->
    <div v-if="formData.type_voyage !== 'multi_destination'">
      <div class="mb-4">
        <label for="departure" class="block mb-1 font-medium">Lieu de Départ</label>
        <input id="departure" v-model="localData.depart_place_type" type="text" class="w-full border rounded p-2" placeholder="Entrez le lieu de départ" />
      </div>
      <div class="mb-4">
        <label for="arrival" class="block mb-1 font-medium">Lieu d'Arrivée</label>
        <input id="arrival" v-model="localData.arrive_place_type" type="text" class="w-full border rounded p-2" placeholder="Entrez le lieu d'arrivée" />
      </div>
      
      <!-- Show return fields for Aller-retour -->
      <div v-if="formData.type_voyage === 'aller_retour'" class="mb-4">
        <div class="bg-blue-50 p-4 rounded-lg">
          <h3 class="text-lg font-medium mb-2">Voyage de Retour</h3>
          <p class="text-sm text-gray-600 mb-2">Le retour se fera automatiquement d'{{ localData.arrive_place_type || 'arrivée' }} vers {{ localData.depart_place_type || 'départ' }}</p>
        </div>
      </div>
    </div>

    <!-- Multi-destination Routes -->
    <div v-if="formData.type_voyage === 'multi_destination'">
      <div class="mb-4">
        <div class="flex items-center justify-between mb-2">
          <label class="block font-medium">Itinéraires Multi-destinations</label>
          <button @click="addRoute" type="button" class="px-3 py-1 bg-blue-600 text-white rounded">+ Ajouter Itinéraire</button>
        </div>
        <div v-for="(route, index) in localData.multiRoutes" :key="index" class="grid grid-cols-2 gap-4 mb-3 p-3 border rounded-lg">
          <div>
            <label class="block text-sm font-medium mb-1">Départ {{ index + 1 }}</label>
            <input 
              type="text" 
              v-model="route.depart" 
              placeholder="Lieu de départ" 
              class="w-full border rounded p-2" 
            />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Arrivée {{ index + 1 }}</label>
            <input 
              type="text" 
              v-model="route.arrive" 
              placeholder="Lieu d'arrivée" 
              class="w-full border rounded p-2" 
            />
          </div>
          <div v-if="localData.multiRoutes.length > 1" class="col-span-2">
            <button @click="removeRoute(index)" type="button" class="px-2 py-1 bg-red-600 text-white rounded text-sm">Supprimer</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Intermediate Stops for single routes -->
    <div v-if="formData.type_voyage !== 'multi_destination'" class="mb-4">
      <label class="block mb-1 font-medium">Arrêts Intermédiaires (Optionnel)</label>
      <div v-for="(stop, index) in localData.intermediate_stops" :key="index" class="flex mb-2">
        <input v-model="localData.intermediate_stops[index]" type="text" class="flex-grow border rounded p-2" placeholder="Entrez un arrêt intermédiaire" />
        <button @click="removeStop(index)" class="ml-2 bg-red-600 text-white px-2 rounded">Supprimer</button>
      </div>
      <button @click="addStop" class="bg-green-600 text-white px-4 py-2 rounded">+ Ajouter Arrêt</button>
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
        multiRoutes: this.formData.multiRoutes || [{ depart: '', arrive: '' }],
        intermediate_stops: this.formData.intermediate_stops || [],
      },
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
        if (!this.localData.intermediate_stops) {
          this.localData.intermediate_stops = [];
        }
      },
      deep: true,
    }
  },
  computed: {
    isValid() {
      if (this.formData.type_voyage === 'multi_destination') {
        return this.localData.multiRoutes && this.localData.multiRoutes.length > 0 && 
               this.localData.multiRoutes.every(route => route.depart && route.arrive);
      } else {
        return this.localData.depart_place_type && this.localData.arrive_place_type;
      }
    },
  },
  methods: {
    addRoute() {
      this.localData.multiRoutes.push({ depart: '', arrive: '' });
    },
    removeRoute(index) {
      if (this.localData.multiRoutes.length > 1) {
        this.localData.multiRoutes.splice(index, 1);
      }
    },
    addStop() {
      this.localData.intermediate_stops.push('');
    },
    removeStop(index) {
      this.localData.intermediate_stops.splice(index, 1);
    },
  },
};
</script>
