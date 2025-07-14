<template>
  <div class="voyage-stepper-container">
    <div class="stepper-header">
      <h1 class="title">Créer un nouveau voyage</h1>
      <p class="subtitle">Suivez les étapes pour créer votre voyage</p>
    </div>
    <div class="stepper">
      <div
        v-for="(step, index) in steps"
        :key="index"
        class="step"
        :class="{
          active: currentStep === index,
          completed: currentStep > index
        }"
        @click="goToStep(index)"
      >
        <div class="step-number">{{ index + 1 }}</div>
        <div class="step-label">{{ step.label }}</div>
        <div v-if="index < steps.length - 1" class="step-bar"></div>
      </div>
    </div>

    <form @submit.prevent="submitForm" class="form-container">
      <component 
        :is="steps[currentStep].component" 
        :formData="formData" 
        @update:modelValue="updateFormData" 
      />

      <div class="navigation-buttons">
        <button type="button" @click="prevStep" :disabled="currentStep === 0" class="btn-prev">Précédent</button>
        <button type="button" @click="nextStep" v-if="currentStep < steps.length - 1" class="btn-next">Suivant</button>
        <button type="submit" v-if="currentStep === steps.length - 1" class="btn-submit">Soumettre</button>
      </div>
    </form>
  </div>
</template>

<script>
import ClientTypeStep from './voyage-steps/ClientTypeStep.vue';
import RouteStep from './voyage-steps/RouteStep.vue';
import ScheduleStep from './voyage-steps/ScheduleStep.vue';
import ReviewStep from './voyage-steps/ReviewStep.vue';

export default {
  components: {
    ClientTypeStep,
    RouteStep,
    ScheduleStep,
    ReviewStep,
  },
  data() {
    return {
      currentStep: 0,
      steps: [
        { label: 'Client & Type', component: 'ClientTypeStep' },
        { label: 'Route', component: 'RouteStep' },
        { label: 'Schedule', component: 'ScheduleStep' },
        { label: 'Review & Confirm', component: 'ReviewStep' },
      ],
      formData: {
        invoiceNumber: '',
        client_id: null,
        client: null,
        type_voyage: 'aller',
        voyageType: null,
        depart_place_type: '',
        arrive_place_type: '',
        intermediate_stops: [],
        multiRoutes: [{ depart: '', arrive: '' }],
        date_depart: '',
        heure_depart: '',
        date_retour: '',
        heure_retour: '',
        estimated_duration: '',
        transport_type: '',
        cargo_description: '',
        weight: null,
        volume: null,
        special_requirements: '',
        driver_id: null,
        vehicle_id: null,
        confirm: false,
      },
    };
  },
  methods: {
    nextStep() {
      if (this.validateStep()) {
        if (this.currentStep < this.steps.length - 1) {
          this.currentStep++;
        }
      }
    },
    prevStep() {
      if (this.currentStep > 0) {
        this.currentStep--;
      }
    },
    goToStep(index) {
      if (index <= this.currentStep + 1) {
        this.currentStep = index;
      }
    },
    validateStep() {
      // Basic validation per step, can be expanded
      switch (this.currentStep) {
        case 0:
          if (!this.formData.client_id && !this.formData.client) {
            alert('Veuillez sélectionner un client.');
            return false;
          }
          if (!this.formData.type_voyage && !this.formData.voyageType) {
            alert('Veuillez sélectionner un type de voyage.');
            return false;
          }
          if (!this.formData.invoiceNumber || this.formData.invoiceNumber.trim() === '') {
            alert('Veuillez saisir un numéro de facture.');
            return false;
          }
          break;
        case 1:
          if (this.formData.type_voyage === 'multi_destination') {
            if (!this.formData.multiRoutes || this.formData.multiRoutes.length === 0 || 
                !this.formData.multiRoutes.every(route => route.depart && route.arrive)) {
              alert('Veuillez saisir tous les lieux de départ et d\'arrivée pour les itinéraires multi-destinations.');
              return false;
            }
          } else {
            if (!this.formData.depart_place_type || !this.formData.arrive_place_type) {
              alert('Veuillez saisir les lieux de départ et d\'arrivée.');
              return false;
            }
          }
          break;
        case 2:
          if (!this.formData.date_depart || !this.formData.heure_depart) {
            alert('Veuillez saisir la date et l\'heure de départ.');
            return false;
          }
          break;
        case 3:
          if (!this.formData.confirm) {
            alert('Veuillez confirmer que tous les détails sont corrects.');
            return false;
          }
          break;
      }
      return true;
    },
    updateFormData(newData) {
      this.formData = { ...this.formData, ...newData };
    },
    async submitForm() {
      if (this.validateStep()) {
        try {
          // Show loading state
          const submitButton = document.querySelector('.btn-submit');
          if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Envoi en cours...';
          }

          // Prepare the data for API submission
          const voyageData = this.prepareVoyageData();
          
          // Debug: Log the exact data being sent
          console.log('=== VOYAGE DATA BEING SENT ===');
          console.log(JSON.stringify(voyageData, null, 2));
          
          // Always use test endpoint for now (no authentication required)
          const response = await fetch('/api/test/voyages', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(voyageData),
          });

          if (response.ok) {
            const result = await response.json();
            
            // Show success message
            alert('Voyage créé avec succès! Le chauffeur a été notifié.');
            
            // Emit success event to parent component with the created voyage data
            this.$emit('voyage-created', result.data);
            
            // Reset form
            this.resetForm();
            
          } else {
            const errorText = await response.text();
            console.error('Error response:', errorText);
            
            try {
              const error = JSON.parse(errorText);
              alert('Erreur lors de la création du voyage: ' + (error.message || 'Erreur inconnue'));
            } catch (parseError) {
              alert('Erreur lors de la création du voyage. Veuillez réessayer.');
            }
          }
        } catch (error) {
          console.error('Network error:', error);
          console.error('Error details:', error.message);
          alert('Erreur de connexion: ' + error.message + '. Veuillez réessayer.');
        } finally {
          // Reset button state
          const submitButton = document.querySelector('.btn-submit');
          if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = 'Soumettre';
          }
        }
      }
    },
    prepareVoyageData() {
      console.log('Form data before preparation:', this.formData);
      
      // Handle multi-destination routes first
      let departPlace = this.formData.depart_place_type;
      let arrivePlace = this.formData.arrive_place_type;
      
      if (this.formData.type_voyage === 'multi_destination' && this.formData.multiRoutes?.length > 0) {
        // For multi-destination, use first route as main route
        departPlace = this.formData.multiRoutes[0].depart;
        arrivePlace = this.formData.multiRoutes[0].arrive;
      }
      
      // Generate unique identifiers to avoid duplicates
      const timestamp = Date.now();
      const randomSuffix = Math.random().toString(36).substring(2, 8);
      
      // Map form data to API expected format
      const data = {
        // Required fields with unique values
        id_facture: this.formData.invoiceNumber || `FAC-${timestamp}-${randomSuffix}`,
        date_recu: new Date().toISOString().split('T')[0], // Today's date
        tracteur_matricule: `TR-${timestamp}-${randomSuffix}`, // Generate unique tracteur matricule
        sr_matricule: `SR-${timestamp}-${randomSuffix}`, // Generate unique sr matricule
        depart_place_type: departPlace || 'Paris', // Fallback
        arrive_place_type: arrivePlace || 'Lyon', // Fallback
        n_cmr: `CMR-${timestamp}-${randomSuffix}`, // Generate unique CMR number
        montant_achat: 1000.00, // Default values - can be updated later
        montant_vente: 1200.00,
        echeances: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0], // 30 days from now
        modalites_paiement: 'virement', // Default payment method
        
        // Optional fields - ensure proper assignment
        fournisseur_id: this.formData.client_id || null,
        driver_id: this.formData.driver_id || null,
        sous_traitant_id: this.formData.driver_id || null, // Same as driver_id for notification
        vehicle_id: this.formData.vehicle_id || null,
        type_voyage: this.mapVoyageType(this.formData.type_voyage),
        
        // Schedule data
        date_depart: this.formData.date_depart || new Date().toISOString().split('T')[0],
        heure_depart: this.formData.heure_depart || '08:00',
        date_retour: this.formData.date_retour,
        heure_retour: this.formData.heure_retour,
        
        // Transport details
        cargo_description: this.formData.cargoDescription || this.formData.cargo_description || 'Transport standard',
        weight: this.formData.weight || 1000,
        volume_unit: this.formData.volumeUnit || this.formData.volume_unit || 'kg',
        
        // Special conditions
        special_refrigerated: this.formData.specialConditions?.refrigerated || false,
        special_dangerous: this.formData.specialConditions?.dangerous || false,
        special_fragile: this.formData.specialConditions?.fragile || false,
        
        // Multi-destination or intermediate stops
        intermediate_stops: this.formData.type_voyage === 'multi_destination' 
          ? this.formData.multiRoutes 
          : this.formData.intermediate_stops || [],
      };

      console.log('Prepared voyage data:', data);
      return data;
    },
    mapVoyageType(frontendType) {
      // Map frontend voyage types to database enum values
      const typeMapping = {
        'aller_simple': 'aller',
        'aller': 'aller',
        'retour': 'retour',
        'aller_retour': 'aller-retour',
        'multi_destination': 'aller-retour', // Multi-destination maps to aller-retour
      };
      
      return typeMapping[frontendType] || 'aller'; // Default to 'aller'
    },
    resetForm() {
      // Reset form to initial state
      this.currentStep = 0;
      this.formData = {
        invoiceNumber: '',
        client_id: null,
        client: null,
        type_voyage: 'aller_simple',
        voyageType: null,
        depart_place_type: '',
        arrive_place_type: '',
        intermediate_stops: [],
        multiRoutes: [{ depart: '', arrive: '' }],
        date_depart: '',
        heure_depart: '',
        date_retour: '',
        heure_retour: '',
        estimated_duration: '',
        transport_type: '',
        cargo_description: '',
        weight: null,
        volume: null,
        special_requirements: '',
        driver_id: null,
        vehicle_id: null,
        confirm: false,
      };
    },
  },
};
</script>

<style scoped>
.voyage-stepper-container {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  padding: 20px;
}
.stepper-header {
  text-align: center;
  margin-bottom: 30px;
}
.title {
  font-size: 2.2rem;
  font-weight: 700;
  color: #3b3b98;
  margin-bottom: 8px;
}
.subtitle {
  font-size: 1.1rem;
  color: #6c757d;
}
.stepper {
  display: flex;
  justify-content: space-between;
  background: linear-gradient(90deg, #3b82f6, #8b5cf6);
  padding: 20px 30px;
  border-radius: 12px;
  margin-bottom: 40px;
  position: relative;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
.step {
  display: flex;
  flex-direction: column;
  align-items: center;
  cursor: pointer;
  position: relative;
  flex: 1;
  color: #d1d5db;
  user-select: none;
}
.step:not(:last-child) {
  margin-right: 15px;
}
.step-number {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.3);
  color: white;
  font-weight: 700;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 8px;
  transition: background-color 0.3s ease;
  z-index: 2;
}
.step-label {
  font-size: 0.9rem;
  text-align: center;
  max-width: 100px;
  white-space: nowrap;
  font-weight: 500;
}
.step-bar {
  position: absolute;
  top: 21px;
  right: -50%;
  width: 100%;
  height: 4px;
  background-color: rgba(255, 255, 255, 0.3);
  z-index: 1;
  border-radius: 2px;
}
.step.completed .step-number,
.step.active .step-number {
  background-color: white;
  color: #6b46c1;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
.step.completed .step-label,
.step.active .step-label {
  color: white;
  font-weight: 700;
}
.form-container {
  min-height: 500px;
}
.navigation-buttons {
  margin-top: 30px;
  display: flex;
  justify-content: space-between;
  padding-top: 20px;
  border-top: 1px solid #e2e8f0;
}
.btn-prev,
.btn-next,
.btn-submit {
  padding: 12px 24px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  min-width: 120px;
}
.btn-prev {
  background-color: #e2e8f0;
  color: #4a5568;
}
.btn-prev:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.btn-prev:hover:not(:disabled) {
  background-color: #cbd5e0;
}
.btn-next {
  background-color: #6b46c1;
  color: white;
  box-shadow: 0 2px 8px rgba(107, 70, 193, 0.3);
}
.btn-next:hover {
  background-color: #553c9a;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(107, 70, 193, 0.4);
}
.btn-submit {
  background-color: #38a169;
  color: white;
  box-shadow: 0 2px 8px rgba(56, 161, 105, 0.3);
}
.btn-submit:hover {
  background-color: #2f855a;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(56, 161, 105, 0.4);
}
</style>
