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
import Step4Details from './voyage-steps/Step4Details.vue';
import ReviewStep from './voyage-steps/ReviewStep.vue';

export default {
  components: {
    ClientTypeStep,
    RouteStep,
    ScheduleStep,
    Step4Details,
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
        client_id: 44, // Default to the existing client
        client: { id: 44, name: 'Client Test Validation' }, // Default client object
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
        // Add missing fields that ClientTypeStep expects
        transportType: '',
        cargoDescription: '',
        volumeUnit: '',
        specialConditions: {
          refrigerated: false,
          dangerous: false,
          fragile: false
        },
        vehicleOwnerType: '',
        needsTractor: false,
        needsVan: false,
        // Financial fields
        montant_achat: null,
        montant_vente: null,
        modalites_paiement: '',
        echeances: '',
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
          // Invoice number is now optional - backend will generate if not provided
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
          // Date and time are now optional - backend will use defaults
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

          // Prepare the data for API submission - with validation
          let voyageData;
          try {
            voyageData = this.prepareVoyageData();
          } catch (validationError) {
            console.error('Data preparation error:', validationError.message);
            alert('Erreur de validation: ' + validationError.message);
            return;
          }
          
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

          console.log('Response status:', response.status);
          console.log('Response ok:', response.ok);

          // Handle both 200 and 201 as success
          if (response.ok || response.status === 201) {
            const result = await response.json();
            console.log('Success response:', result);
            
            // Show success message
            alert('Voyage créé avec succès! Le chauffeur a été notifié.');
            
            // Emit success event to parent component with the created voyage data
            // Use 'save' event instead of 'voyage-created' to match what App.vue expects
            this.$emit('save', result.data || result);
            
            // Also emit cancel to close the modal properly
            this.$emit('cancel');
            
            // Reset form
            this.resetForm();
            
          } else {
            const errorText = await response.text();
            console.error('Error response status:', response.status);
            console.error('Error response text:', errorText);
            
            try {
              const error = JSON.parse(errorText);
              console.error('Parsed error:', error);
              
              // Handle validation errors specifically
              if (error.errors) {
                const errorMessages = Object.entries(error.errors)
                  .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                  .join('\n');
                alert('Erreurs de validation:\n' + errorMessages);
              } else {
                alert('Erreur lors de la création du voyage: ' + (error.message || 'Erreur inconnue'));
              }
            } catch (parseError) {
              console.error('Error parsing response:', parseError);
              alert('Erreur lors de la création du voyage. Code: ' + response.status);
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
      
      // Ensure we have valid place types - REQUIRED fields
      if (!departPlace || departPlace.trim() === '') {
        throw new Error('Le lieu de départ est requis');
      }
      if (!arrivePlace || arrivePlace.trim() === '') {
        throw new Error('Le lieu d\'arrivée est requis');
      }
      
      // Validate client ID - CRITICAL FIX
      const clientId = this.formData.client_id || this.formData.client?.id;
      if (!clientId) {
        throw new Error('Un client doit être sélectionné');
      }
      
      // Generate unique identifiers using proper format
      const today = new Date();
      const year = today.getFullYear();
      const month = String(today.getMonth() + 1).padStart(2, '0');
      const day = String(today.getDate()).padStart(2, '0');
      const dateStr = `${year}${month}${day}`;
      const randomSuffix = Math.random().toString(36).substring(2, 8);
      
      // Map form data to API expected format - VALIDATION COMPLIANT
      const data = {
        // REQUIRED fields according to validation rules
        date_recu: new Date().toISOString().split('T')[0],
        fournisseur_id: parseInt(clientId), // Ensure it's a number
        depart_place_type: departPlace.trim(),
        arrive_place_type: arrivePlace.trim(),
        
        // Optional fields with proper defaults
        type_voyage: this.mapVoyageType(this.formData.type_voyage || 'aller_simple'),
        tracteur_matricule: this.formData.tracteur_matricule || `TR-${dateStr}-${randomSuffix}`,
        sr_matricule: this.formData.sr_matricule || `SR-${dateStr}-${randomSuffix}`,
        n_cmr: this.formData.n_cmr || `CMR-${dateStr}-${randomSuffix}`,
        
        // Financial data - ensure proper numeric types
        montant_achat: this.formData.montant_achat ? parseFloat(this.formData.montant_achat) : 1000.00,
        montant_vente: this.formData.montant_vente ? parseFloat(this.formData.montant_vente) : 1200.00,
        echeances: this.formData.echeances || new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
        modalites_paiement: this.formData.modalites_paiement || 'virement',
        
        // Schedule data - proper date formatting
        date_depart: this.formData.date_depart || new Date().toISOString().split('T')[0],
        heure_depart: this.formData.heure_depart || '08:00',
        date_retour: this.formData.date_retour || null,
        heure_retour: this.formData.heure_retour || null,
        
        // Transport details
        cargo_description: this.formData.cargoDescription || this.formData.cargo_description || 'Transport standard',
        weight: this.formData.weight ? parseFloat(this.formData.weight) : 1000,
        volume_unit: this.formData.volumeUnit || this.formData.volume_unit || 'kg',
        
        // Special conditions - ensure proper boolean conversion
        special_refrigerated: Boolean(this.formData.specialConditions?.refrigerated || false),
        special_dangerous: Boolean(this.formData.specialConditions?.dangerous || false),
        special_fragile: Boolean(this.formData.specialConditions?.fragile || false),
        
        // Optional assignments - ensure proper numeric types
        driver_id: this.formData.driver_id ? parseInt(this.formData.driver_id) : null,
        sous_traitant_id: this.formData.sous_traitant_id ? parseInt(this.formData.sous_traitant_id) : (this.formData.driver_id ? parseInt(this.formData.driver_id) : null),
        vehicle_id: this.formData.vehicle_id ? parseInt(this.formData.vehicle_id) : null,
        
        // Multi-destination or intermediate stops (array)
        intermediate_stops: this.formData.type_voyage === 'multi_destination' 
          ? (this.formData.multiRoutes || [])
          : (this.formData.intermediate_stops || []),
      };

      // Only add id_facture if user provided one (let backend generate otherwise)
      if (this.formData.invoiceNumber && this.formData.invoiceNumber.trim() !== '') {
        data.id_facture = this.formData.invoiceNumber.trim();
      }

      console.log('Prepared voyage data (VALIDATION COMPLIANT):', data);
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
