<template>
  <div class="driver-form">
    <div class="mb-6">
      <h3 class="text-lg leading-6 font-medium text-gray-900">
        {{ driver ? 'Edit Driver' : 'Add New Driver' }}
      </h3>
      <p class="mt-1 text-sm text-gray-500">
        {{ driver ? 'Update driver information' : 'Add a new driver to your workforce' }}
      </p>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6">
      <!-- Personal Information -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
          <input 
            type="text" 
            id="name" 
            v-model="formData.name" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            placeholder="e.g., John Doe"
          >
          <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email Address *</label>
          <input 
            type="email" 
            id="email" 
            v-model="formData.email" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            placeholder="e.g., john@example.com"
          >
          <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
        </div>

        <div>
          <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number *</label>
          <input 
            type="tel" 
            id="phone" 
            v-model="formData.phone" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            placeholder="e.g., +33 1 23 45 67 89"
          >
          <p v-if="errors.phone" class="mt-1 text-sm text-red-600">{{ errors.phone }}</p>
        </div>

        <div>
          <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
          <input 
            type="date" 
            id="date_of_birth" 
            v-model="formData.date_of_birth" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
          >
        </div>

        <div>
          <label for="nationality" class="block text-sm font-medium text-gray-700">Nationality</label>
          <select 
            id="nationality" 
            v-model="formData.nationality" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
          >
            <option value="">Select Nationality</option>
            <option value="FR">French</option>
            <option value="DE">German</option>
            <option value="ES">Spanish</option>
            <option value="IT">Italian</option>
            <option value="BE">Belgian</option>
            <option value="NL">Dutch</option>
            <option value="PT">Portuguese</option>
            <option value="PL">Polish</option>
            <option value="RO">Romanian</option>
            <option value="BG">Bulgarian</option>
            <option value="OTHER">Other</option>
          </select>
        </div>

        <div>
          <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
          <select 
            id="status" 
            v-model="formData.status" 
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
          >
            <option value="">Select Status</option>
            <option value="available">Available</option>
            <option value="busy">Busy</option>
            <option value="on_leave">On Leave</option>
            <option value="inactive">Inactive</option>
          </select>
          <p v-if="errors.status" class="mt-1 text-sm text-red-600">{{ errors.status }}</p>
        </div>
      </div>

      <!-- Login Credentials -->
      <div class="border-t border-gray-200 pt-6" v-if="!driver">
        <h4 class="text-md font-medium text-gray-900 mb-4">Login Credentials</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
            <input 
              type="password" 
              id="password" 
              v-model="formData.password" 
              required
              minlength="8"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="Enter password for driver login"
            >
            <p class="mt-1 text-xs text-gray-500">Minimum 8 characters. Give this password to the driver for login.</p>
            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</p>
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password *</label>
            <input 
              type="password" 
              id="password_confirmation" 
              v-model="formData.password_confirmation" 
              required
              minlength="8"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="Confirm the password"
            >
            <p v-if="errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ errors.password_confirmation }}</p>
          </div>
        </div>
      </div>

      <!-- Address Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Address Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="md:col-span-2">
            <label for="address" class="block text-sm font-medium text-gray-700">Street Address</label>
            <input 
              type="text" 
              id="address" 
              v-model="formData.address" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., 123 Main Street"
            >
          </div>

          <div>
            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
            <input 
              type="text" 
              id="city" 
              v-model="formData.city" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., Paris"
            >
          </div>

          <div>
            <label for="postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
            <input 
              type="text" 
              id="postal_code" 
              v-model="formData.postal_code" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., 75001"
            >
          </div>
        </div>
      </div>

      <!-- License Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">License Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="license_number" class="block text-sm font-medium text-gray-700">License Number *</label>
            <input 
              type="text" 
              id="license_number" 
              v-model="formData.license_number" 
              required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., DL123456789"
            >
            <p v-if="errors.license_number" class="mt-1 text-sm text-red-600">{{ errors.license_number }}</p>
          </div>

          <div>
            <label for="license_type" class="block text-sm font-medium text-gray-700">License Type *</label>
            <select 
              id="license_type" 
              v-model="formData.license_type" 
              required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
              <option value="">Select License Type</option>
              <option value="B">B - Car (up to 3.5t)</option>
              <option value="C1">C1 - Medium Truck (3.5-7.5t)</option>
              <option value="C">C - Heavy Truck (over 7.5t)</option>
              <option value="CE">CE - Truck + Trailer</option>
              <option value="D1">D1 - Minibus</option>
              <option value="D">D - Bus</option>
              <option value="DE">DE - Bus + Trailer</option>
            </select>
            <p v-if="errors.license_type" class="mt-1 text-sm text-red-600">{{ errors.license_type }}</p>
          </div>

          <div>
            <label for="license_issued" class="block text-sm font-medium text-gray-700">License Issued Date</label>
            <input 
              type="date" 
              id="license_issued" 
              v-model="formData.license_issued" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
          </div>

          <div>
            <label for="license_expiry" class="block text-sm font-medium text-gray-700">License Expiry Date</label>
            <input 
              type="date" 
              id="license_expiry" 
              v-model="formData.license_expiry" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
          </div>

          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Additional Certifications</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              <div class="flex items-center">
                <input 
                  id="cert_adr" 
                  type="checkbox" 
                  v-model="formData.certifications.adr"
                  class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300 rounded"
                >
                <label for="cert_adr" class="ml-2 text-sm text-gray-700">ADR (Dangerous Goods)</label>
              </div>
              <div class="flex items-center">
                <input 
                  id="cert_cqc" 
                  type="checkbox" 
                  v-model="formData.certifications.cqc"
                  class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300 rounded"
                >
                <label for="cert_cqc" class="ml-2 text-sm text-gray-700">CQC</label>
              </div>
              <div class="flex items-center">
                <input 
                  id="cert_fimo" 
                  type="checkbox" 
                  v-model="formData.certifications.fimo"
                  class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300 rounded"
                >
                <label for="cert_fimo" class="ml-2 text-sm text-gray-700">FIMO</label>
              </div>
              <div class="flex items-center">
                <input 
                  id="cert_fco" 
                  type="checkbox" 
                  v-model="formData.certifications.fco"
                  class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300 rounded"
                >
                <label for="cert_fco" class="ml-2 text-sm text-gray-700">FCO</label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Employment Information -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Employment Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="subcontractor_id" class="block text-sm font-medium text-gray-700">Sous-traitant</label>
            <select 
              id="subcontractor_id" 
              v-model="formData.subcontractor_id" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
              <option value="">Sélectionner un sous-traitant (optionnel)</option>
              <option v-for="subcontractor in subcontractors" :key="subcontractor.id" :value="subcontractor.id">
                {{ subcontractor.name }} {{ subcontractor.company ? `(${subcontractor.company})` : '' }}
              </option>
            </select>
            <p class="mt-1 text-xs text-gray-500">Associer ce chauffeur à un sous-traitant existant</p>
          </div>

          <div>
            <label for="hire_date" class="block text-sm font-medium text-gray-700">Hire Date</label>
            <input 
              type="date" 
              id="hire_date" 
              v-model="formData.hire_date" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
          </div>

          <div>
            <label for="employment_type" class="block text-sm font-medium text-gray-700">Employment Type</label>
            <select 
              id="employment_type" 
              v-model="formData.employment_type" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
              <option value="">Select Type</option>
              <option value="full_time">Full Time</option>
              <option value="part_time">Part Time</option>
              <option value="contract">Contract</option>
              <option value="freelance">Freelance</option>
              <option value="temporary">Temporary</option>
            </select>
          </div>

          <div>
            <label for="experience_years" class="block text-sm font-medium text-gray-700">Years of Experience</label>
            <input 
              type="number" 
              id="experience_years" 
              v-model="formData.experience_years" 
              min="0"
              max="50"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., 5"
            >
          </div>

          <div>
            <label for="hourly_rate" class="block text-sm font-medium text-gray-700">Hourly Rate (€)</label>
            <input 
              type="number" 
              id="hourly_rate" 
              v-model="formData.hourly_rate" 
              min="0"
              step="0.01"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., 15.50"
            >
          </div>
        </div>
      </div>

      <!-- Emergency Contact -->
      <div class="border-t border-gray-200 pt-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Emergency Contact</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700">Contact Name</label>
            <input 
              type="text" 
              id="emergency_contact_name" 
              v-model="formData.emergency_contact_name" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., Jane Doe"
            >
          </div>

          <div>
            <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700">Contact Phone</label>
            <input 
              type="tel" 
              id="emergency_contact_phone" 
              v-model="formData.emergency_contact_phone" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
              placeholder="e.g., +33 1 23 45 67 89"
            >
          </div>

          <div>
            <label for="emergency_contact_relationship" class="block text-sm font-medium text-gray-700">Relationship</label>
            <select 
              id="emergency_contact_relationship" 
              v-model="formData.emergency_contact_relationship" 
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            >
              <option value="">Select Relationship</option>
              <option value="spouse">Spouse</option>
              <option value="parent">Parent</option>
              <option value="child">Child</option>
              <option value="sibling">Sibling</option>
              <option value="friend">Friend</option>
              <option value="other">Other</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Additional Information -->
      <div class="border-t border-gray-200 pt-6">
        <div>
          <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
          <textarea 
            id="notes" 
            v-model="formData.notes" 
            rows="4"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"
            placeholder="Any additional information about this driver..."
          ></textarea>
        </div>
      </div>

      <!-- Form Actions -->
      <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
        <button 
          type="button" 
          @click="$emit('cancel')"
          class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500"
        >
          Cancel
        </button>
        <button 
          type="submit" 
          :disabled="isSubmitting"
          class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 disabled:opacity-50"
        >
          <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ isSubmitting ? 'Saving...' : (driver ? 'Update Driver' : 'Add Driver') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script>
export default {
  name: 'DriverForm',
  props: {
    subcontractors: {
      type: Array,
      default: () => []
    },
    driver: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      isSubmitting: false,
      errors: {},
      formData: {
        name: '',
        email: '',
        phone: '',
        date_of_birth: '',
        nationality: '',
        status: 'available',
        address: '',
        city: '',
        postal_code: '',
        license_number: '',
        license_type: '',
        license_issued: '',
        license_expiry: '',
        certifications: {
          adr: false,
          cqc: false,
          fimo: false,
          fco: false
        },
        hire_date: '',
        employment_type: '',
        experience_years: null,
        hourly_rate: null,
        emergency_contact_name: '',
        emergency_contact_phone: '',
        emergency_contact_relationship: '',
        notes: '',
        subcontractor_id: null,
        password: '',
        password_confirmation: ''
      }
    }
  },
  methods: {
    initializeForm() {
      if (this.driver) {
        // Edit mode - populate form with existing data
        Object.keys(this.formData).forEach(key => {
          if (this.driver[key] !== undefined) {
            if (key === 'certifications' && typeof this.driver[key] === 'object') {
              this.formData[key] = { ...this.formData[key], ...this.driver[key] }
            } else {
              this.formData[key] = this.driver[key]
            }
          }
        })
      } else {
        // Create mode - reset form
        this.formData = {
          name: '',
          email: '',
          phone: '',
          date_of_birth: '',
          nationality: '',
          status: 'available',
          address: '',
          city: '',
          postal_code: '',
          license_number: '',
          license_type: '',
          license_issued: '',
          license_expiry: '',
          certifications: {
            adr: false,
            cqc: false,
            fimo: false,
            fco: false
          },
          hire_date: '',
          employment_type: '',
          experience_years: null,
          hourly_rate: null,
          emergency_contact_name: '',
          emergency_contact_phone: '',
          emergency_contact_relationship: '',
          notes: '',
          subcontractor_id: null,
          password: '',
          password_confirmation: ''
        }
      }
      this.errors = {}
    },
    validateForm() {
      this.errors = {}

      // Required fields validation
      if (!this.formData.name.trim()) {
        this.errors.name = 'Name is required'
      }

      if (!this.formData.email.trim()) {
        this.errors.email = 'Email is required'
      } else if (!this.isValidEmail(this.formData.email)) {
        this.errors.email = 'Please enter a valid email address'
      }

      if (!this.formData.phone.trim()) {
        this.errors.phone = 'Phone number is required'
      }

      if (!this.formData.license_number.trim()) {
        this.errors.license_number = 'License number is required'
      }

      if (!this.formData.license_type) {
        this.errors.license_type = 'License type is required'
      }

      if (!this.formData.status) {
        this.errors.status = 'Status is required'
      }

      // Password validation (only for new drivers)
      if (!this.driver) {
        if (!this.formData.password.trim()) {
          this.errors.password = 'Password is required'
        } else if (this.formData.password.length < 8) {
          this.errors.password = 'Password must be at least 8 characters long'
        }

        if (!this.formData.password_confirmation.trim()) {
          this.errors.password_confirmation = 'Password confirmation is required'
        } else if (this.formData.password !== this.formData.password_confirmation) {
          this.errors.password_confirmation = 'Passwords do not match'
        }
      }

      // Experience years validation
      if (this.formData.experience_years && (this.formData.experience_years < 0 || this.formData.experience_years > 50)) {
        this.errors.experience_years = 'Experience years must be between 0 and 50'
      }

      // Hourly rate validation
      if (this.formData.hourly_rate && this.formData.hourly_rate < 0) {
        this.errors.hourly_rate = 'Hourly rate cannot be negative'
      }

      // Date validations
      if (this.formData.license_expiry && this.formData.license_issued) {
        if (new Date(this.formData.license_expiry) <= new Date(this.formData.license_issued)) {
          this.errors.license_expiry = 'License expiry date must be after issued date'
        }
      }

      return Object.keys(this.errors).length === 0
    },
    isValidEmail(email) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      return emailRegex.test(email)
    },
    async handleSubmit() {
      if (!this.validateForm()) {
        return
      }

      this.isSubmitting = true

      try {
        // Clean up the data before submitting
        const submitData = { ...this.formData }
        
        // Convert empty strings to null for optional fields
        Object.keys(submitData).forEach(key => {
          if (key !== 'certifications' && submitData[key] === '') {
            submitData[key] = null
          }
        })

        // Emit the save event with the form data
        this.$emit('save', submitData)
        
        // Reset form if it's a create operation
        if (!this.driver) {
          this.initializeForm()
        }
      } catch (error) {
        console.error('Error saving driver:', error)
        // Handle error (show notification, etc.)
      } finally {
        this.isSubmitting = false
      }
    }
  },
  mounted() {
    this.initializeForm()
  },
  watch: {
    driver: {
      handler() {
        this.initializeForm()
      },
      deep: true
    }
  }
}
</script>
