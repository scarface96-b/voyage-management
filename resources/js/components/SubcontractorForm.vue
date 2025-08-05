<template>
  <div class="subcontractor-form">
    <div class="mb-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">
        {{ subcontractor ? 'Modifier le sous-traitant' : 'Nouveau sous-traitant' }}
      </h3>
      <p class="mt-1 text-sm text-gray-500">
        {{ subcontractor ? 'Modifiez les informations du sous-traitant' : 'Créez un nouveau sous-traitant pour votre système' }}
      </p>
    </div>

    <form @submit.prevent="submitForm" class="space-y-6">
      <!-- Basic Information -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Informations de base</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nom *</label>
            <input
              type="text"
              id="name"
              v-model="formData.name"
              required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="Nom du sous-traitant"
            />
          </div>
          
          <div>
            <label for="company" class="block text-sm font-medium text-gray-700">Entreprise</label>
            <input
              type="text"
              id="company"
              v-model="formData.company"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="Nom de l'entreprise"
            />
          </div>
          
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
            <input
              type="email"
              id="email"
              v-model="formData.email"
              required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="email@exemple.com"
            />
          </div>
          
          <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
            <input
              type="tel"
              id="phone"
              v-model="formData.phone"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="+33 1 23 45 67 89"
            />
          </div>
          
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Statut *</label>
            <select
              id="status"
              v-model="formData.status"
              required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Sélectionner un statut</option>
              <option value="available">Disponible</option>
              <option value="busy">Occupé</option>
              <option value="on_leave">En congé</option>
              <option value="inactive">Inactif</option>
            </select>
          </div>
          
          <div>
            <label for="siret" class="block text-sm font-medium text-gray-700">SIRET</label>
            <input
              type="text"
              id="siret"
              v-model="formData.siret"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="12345678901234"
            />
          </div>
        </div>
      </div>

      <!-- Address Information -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Adresse</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label for="address" class="block text-sm font-medium text-gray-700">Adresse</label>
            <input
              type="text"
              id="address"
              v-model="formData.address"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="123 Rue de la Paix"
            />
          </div>
          
          <div>
            <label for="city" class="block text-sm font-medium text-gray-700">Ville</label>
            <input
              type="text"
              id="city"
              v-model="formData.city"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="Paris"
            />
          </div>
          
          <div>
            <label for="postal_code" class="block text-sm font-medium text-gray-700">Code postal</label>
            <input
              type="text"
              id="postal_code"
              v-model="formData.postal_code"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="75001"
            />
          </div>
          
          <div>
            <label for="country" class="block text-sm font-medium text-gray-700">Pays</label>
            <input
              type="text"
              id="country"
              v-model="formData.country"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="France"
            />
          </div>
        </div>
      </div>

      <!-- Additional Information -->
      <div class="bg-white shadow rounded-lg p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Informations supplémentaires</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="contact_person" class="block text-sm font-medium text-gray-700">Personne de contact</label>
            <input
              type="text"
              id="contact_person"
              v-model="formData.contact_person"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="Jean Dupont"
            />
          </div>
          
          <div>
            <label for="specialization" class="block text-sm font-medium text-gray-700">Spécialisation</label>
            <select
              id="specialization"
              v-model="formData.specialization"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Sélectionner une spécialisation</option>
              <option value="transport_general">Transport général</option>
              <option value="transport_frigorifique">Transport frigorifique</option>
              <option value="transport_dangereux">Transport de matières dangereuses</option>
              <option value="transport_exceptionnel">Transport exceptionnel</option>
              <option value="messagerie">Messagerie</option>
              <option value="demenagement">Déménagement</option>
            </select>
          </div>
          
          <div class="md:col-span-2">
            <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea
              id="notes"
              v-model="formData.notes"
              rows="3"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              placeholder="Notes supplémentaires..."
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
        <button
          type="button"
          @click="$emit('cancel')"
          class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          Annuler
        </button>
        <button
          type="submit"
          :disabled="isSubmitting"
          class="bg-blue-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
        >
          {{ isSubmitting ? 'Enregistrement...' : (subcontractor ? 'Modifier' : 'Créer') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
export default {
  name: 'SubcontractorForm',
  props: {
    subcontractor: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      isSubmitting: false,
      formData: {
        name: '',
        company: '',
        email: '',
        phone: '',
        status: 'available',
        siret: '',
        address: '',
        city: '',
        postal_code: '',
        country: 'France',
        contact_person: '',
        specialization: '',
        notes: ''
      }
    }
  },
  mounted() {
    if (this.subcontractor) {
      // Populate form with existing subcontractor data
      this.formData = {
        name: this.subcontractor.name || '',
        company: this.subcontractor.company || '',
        email: this.subcontractor.email || '',
        phone: this.subcontractor.phone || '',
        status: this.subcontractor.status || 'available',
        siret: this.subcontractor.siret || '',
        address: this.subcontractor.address || '',
        city: this.subcontractor.city || '',
        postal_code: this.subcontractor.postal_code || '',
        country: this.subcontractor.country || 'France',
        contact_person: this.subcontractor.contact_person || '',
        specialization: this.subcontractor.specialization || '',
        notes: this.subcontractor.notes || ''
      }
    }
  },
  methods: {
    async submitForm() {
      this.isSubmitting = true
      
      try {
        // Validate required fields
        if (!this.formData.name.trim()) {
          alert('Le nom est requis')
          return
        }
        
        if (!this.formData.email.trim()) {
          alert('L\'email est requis')
          return
        }
        
        if (!this.formData.status) {
          alert('Le statut est requis')
          return
        }
        
        // Emit the save event with form data
        this.$emit('save', {
          ...this.formData,
          id: this.subcontractor?.id
        })
        
      } catch (error) {
        console.error('Error submitting form:', error)
        alert('Erreur lors de l\'enregistrement')
      } finally {
        this.isSubmitting = false
      }
    }
  }
}
</script>

<style scoped>
.subcontractor-form {
  max-width: 4xl;
  width: 100%;
}
</style>
