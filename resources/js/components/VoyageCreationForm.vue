<template>
  <div>
    <VoyageCreationStepper @voyage-created="handleVoyageCreated" />
  </div>
</template>

<script>
import VoyageCreationStepper from './VoyageCreationStepper.vue';

export default {
  components: {
    VoyageCreationStepper,
  },
  props: {
    voyage: {
      type: Object,
      default: null
    }
  },
  methods: {
    handleVoyageCreated(voyageData) {
      // Emit the save event that App.vue expects
      this.$emit('save', voyageData);
      
      // Also emit cancel to close the modal
      this.$emit('cancel');
    },
  },
};
</script>

<style scoped>
/* Add any additional styling if needed */
</style>
