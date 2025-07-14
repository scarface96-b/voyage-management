<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <!-- Navigation Header -->
    <nav class="bg-blue-900 text-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <h1 class="text-xl font-bold">Logistics Management</h1>
            </div>
            <div class="hidden md:block ml-10">
              <div class="flex items-baseline space-x-4">
                <button 
                  @click="currentView = 'dashboard'" 
                  :class="currentView === 'dashboard' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                  class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  Dashboard
                </button>
                <button 
                  @click="currentView = 'voyages'" 
                  :class="currentView === 'voyages' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                  class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  {{ isDriver ? 'Mes Voyages' : 'Voyages' }}
                </button>
                <!-- Admin-only navigation items -->
                <template v-if="!isDriver">
                  <button 
                    @click="currentView = 'vehicles'" 
                    :class="currentView === 'vehicles' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Vehicles
                  </button>
                  <button 
                    @click="currentView = 'clients'" 
                    :class="currentView === 'clients' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Clients
                  </button>
                  <button 
                    @click="currentView = 'drivers'" 
                    :class="currentView === 'drivers' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors"
                  >
                    Drivers
                  </button>
                </template>
              </div>
            </div>
          </div>
          <div class="flex items-center">
            <div class="ml-4">
              <span class="text-sm">{{ currentUser.name }}</span>
              <button @click="logout" class="ml-2 text-sm hover:text-gray-300">Logout</button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <!-- Dashboard View -->
      <div v-if="currentView === 'dashboard'" class="px-4 py-6 sm:px-0">
        <!-- Driver Dashboard -->
        <DriverDashboard 
          v-if="isDriver"
          :current-user="currentUser"
          @view-voyage="viewVoyage"
        />
        <!-- Admin Dashboard -->
        <DashboardView 
          v-else
          :stats="dashboardStats" 
          :recent-voyages="voyages.slice(0, 5)"
          @create-voyage="showVoyageForm = true"
          @create-vehicle="showVehicleForm = true"
          @create-client="showClientForm = true"
          @create-driver="showDriverForm = true"
        />
      </div>

      <!-- Voyages View -->
      <div v-if="currentView === 'voyages'" class="px-4 py-6 sm:px-0">
        <VoyagesView 
          :voyages="voyages" 
          @create-voyage="showVoyageForm = true"
          @edit-voyage="editVoyage"
          @view-voyage="viewVoyage"
        />
      </div>

      <!-- Vehicles View -->
      <div v-if="currentView === 'vehicles'" class="px-4 py-6 sm:px-0">
        <VehiclesView 
          :vehicles="vehicles" 
          @create-vehicle="showVehicleForm = true"
          @edit-vehicle="editVehicle"
        />
      </div>

      <!-- Clients View -->
      <div v-if="currentView === 'clients'" class="px-4 py-6 sm:px-0">
        <ClientsView 
          :clients="clients" 
          @create-client="showClientForm = true"
          @edit-client="editClient"
          @view-client="viewClient"
          @delete-client="deleteClient"
        />
      </div>

      <!-- Drivers View -->
      <div v-if="currentView === 'drivers'" class="px-4 py-6 sm:px-0">
        <DriversView 
          :drivers="drivers" 
          @create-driver="showDriverForm = true"
          @edit-driver="editDriver"
          @view-driver="viewDriver"
          @delete-driver="deleteDriver"
          @assign-voyage-to-driver="assignVoyageToDriver"
          @update-driver-status="updateDriverStatus"
          @view-driver-performance="viewDriverPerformance"
          @view-driver-schedule="viewDriverSchedule"
          @send-message-to-driver="sendMessageToDriver"
          @duplicate-driver="duplicateDriver"
        />
      </div>
    </main>

    <!-- Modals -->
    <!-- Voyage Creation/Edit Modal -->
    <Modal v-if="showVoyageForm" size="2xl" @close="showVoyageForm = false">
      <VoyageCreationForm 
        :voyage="selectedVoyage"
        @save="saveVoyage"
        @cancel="showVoyageForm = false"
      />
    </Modal>

    <!-- Vehicle Creation/Edit Modal -->
    <Modal v-if="showVehicleForm" @close="showVehicleForm = false">
      <VehicleForm 
        :vehicle="selectedVehicle"
        @save="saveVehicle"
        @cancel="showVehicleForm = false"
      />
    </Modal>

    <!-- Client Creation/Edit Modal -->
    <Modal v-if="showClientForm" @close="showClientForm = false">
      <ClientForm 
        :client="selectedClient"
        @save="saveClient"
        @cancel="showClientForm = false"
      />
    </Modal>

    <!-- Driver Creation/Edit Modal -->
    <Modal v-if="showDriverForm" @close="showDriverForm = false">
      <DriverForm 
        :driver="selectedDriver"
        @save="saveDriver"
        @cancel="showDriverForm = false"
      />
    </Modal>

    <!-- Voyage Details Modal -->
    <Modal v-if="showVoyageDetails" @close="showVoyageDetails = false">
      <VoyageDetails 
        :voyage="selectedVoyage"
        @close="showVoyageDetails = false"
        @update-status="updateVoyageStatus"
      />
    </Modal>

    <!-- Client Details Modal -->
    <Modal v-if="showClientDetails" @close="showClientDetails = false">
      <div class="client-details">
        <div class="mb-6">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-lg leading-6 font-medium text-gray-900">
                Client Details - {{ selectedClient?.name }}
              </h3>
              <p class="mt-1 text-sm text-gray-500">
                Complete information about this client
              </p>
            </div>
            <span :class="getClientStatusClass(selectedClient?.status)" class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">
              {{ getClientStatusText(selectedClient?.status) }}
            </span>
          </div>
        </div>

        <div class="space-y-6">
          <!-- Basic Information -->
          <div class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Basic Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-500">Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Company</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.company || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Email</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.email }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Phone</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.phone }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Type</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.type || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Status</label>
                <p class="mt-1 text-sm text-gray-900">{{ getClientStatusText(selectedClient?.status) }}</p>
              </div>
            </div>
          </div>

          <!-- Address Information -->
          <div v-if="selectedClient?.address" class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Address Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-500">Address</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.address }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">City</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.city || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Postal Code</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.postal_code || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Country</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.country || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Region</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.region || 'N/A' }}</p>
              </div>
            </div>
          </div>

          <!-- Business Information -->
          <div v-if="selectedClient?.industry || selectedClient?.tax_number" class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Business Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-500">Industry</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.industry || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Tax Number</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedClient?.tax_number || 'N/A' }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Website</label>
                <p class="mt-1 text-sm text-gray-900">
                  <a v-if="selectedClient?.website" :href="selectedClient.website" target="_blank" class="text-blue-600 hover:text-blue-800">
                    {{ selectedClient.website }}
                  </a>
                  <span v-else>N/A</span>
                </p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Annual Revenue</label>
                <p class="mt-1 text-sm text-gray-900">
                  {{ selectedClient?.annual_revenue ? `€${formatCurrency(selectedClient.annual_revenue)}` : 'N/A' }}
                </p>
              </div>
            </div>
          </div>

          <!-- Statistics -->
          <div class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Statistics</h4>
            <div class="grid grid-cols-2 gap-4 text-center">
              <div>
                <div class="text-2xl font-semibold text-gray-900">{{ selectedClient?.total_voyages || 0 }}</div>
                <div class="text-sm text-gray-500">Total Voyages</div>
              </div>
              <div>
                <div class="text-2xl font-semibold text-gray-900">€{{ formatCurrency(selectedClient?.total_revenue || 0) }}</div>
                <div class="text-sm text-gray-500">Total Revenue</div>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div v-if="selectedClient?.notes" class="bg-white shadow rounded-lg p-6">
            <h4 class="text-md font-medium text-gray-900 mb-4">Notes</h4>
            <p class="text-sm text-gray-900">{{ selectedClient.notes }}</p>
          </div>
        </div>

        <!-- Close Button -->
        <div class="flex justify-end pt-6 border-t border-gray-200 mt-6">
          <button @click="showClientDetails = false" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">
            Close
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script>
import DashboardView from './DashboardView.vue'
import DriverDashboard from './DriverDashboard.vue'
import VoyagesView from './VoyagesView.vue'
import VehiclesView from './VehiclesView.vue'
import ClientsView from './ClientsView.vue'
import DriversView from './DriversView.vue'
import VoyageCreationForm from './VoyageCreationForm.vue'
import VehicleForm from './VehicleForm.vue'
import ClientForm from './ClientForm.vue'
import DriverForm from './DriverForm.vue'
import VoyageDetails from './VoyageDetails.vue'
import Modal from './Modal.vue'

export default {
  name: 'App',
  components: {
    DashboardView,
    DriverDashboard,
    VoyagesView,
    VehiclesView,
    ClientsView,
    DriversView,
    VoyageCreationForm,
    VehicleForm,
    ClientForm,
    DriverForm,
    VoyageDetails,
    Modal
  },
  data() {
    return {
      currentView: 'dashboard',
      showVoyageForm: false,
      showVehicleForm: false,
      showClientForm: false,
      showDriverForm: false,
      showVoyageDetails: false,
      showClientDetails: false,
      selectedVoyage: null,
      selectedVehicle: null,
      selectedClient: null,
      selectedDriver: null,
      currentUser: window.Laravel?.user || { name: 'Admin User', role: 'admin' },
      dashboardStats: {
        totalVoyages: 0,
        activeVoyages: 0,
        completedVoyages: 0,
        totalVehicles: 0,
        totalDrivers: 0,
        totalClients: 0,
        revenue: 0,
        pendingPayments: 0
      },
      voyages: [],
      vehicles: [],
      clients: [],
      drivers: []
    }
  },
  computed: {
    isDriver() {
      // Check both role_name (from appends) and role.name (from relationship)
      const roleName = this.currentUser.role_name || (this.currentUser.role && this.currentUser.role.name)
      return roleName === 'sous_traitant' || roleName === 'driver' || roleName === 'chauffeur'
    }
  },
  methods: {
    logout() {
      // Create a form to submit POST request to logout
      const form = document.createElement('form')
      form.method = 'POST'
      form.action = '/logout'
      
      // Add CSRF token
      const csrfToken = document.createElement('input')
      csrfToken.type = 'hidden'
      csrfToken.name = '_token'
      csrfToken.value = window.Laravel?.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      form.appendChild(csrfToken)
      
      document.body.appendChild(form)
      form.submit()
    },

    // API methods
    async fetchData(endpoint) {
      try {
        const response = await fetch(`${window.Laravel.apiUrl}${endpoint}`, {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken
          }
        })
        if (response.ok) {
          return await response.json()
        }
        throw new Error('Failed to fetch data')
      } catch (error) {
        console.error('API Error:', error)
        return null
      }
    },

    // Voyage methods
    editVoyage(voyage) {
      this.selectedVoyage = voyage
      this.showVoyageForm = true
    },
    
    viewVoyage(voyage) {
      this.selectedVoyage = voyage
      this.showVoyageDetails = true
    },

    async updateVoyageStatus(voyageId, status) {
      try {
        const response = await fetch(`${window.Laravel.apiUrl}/voyages/${voyageId}/status`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken
          },
          body: JSON.stringify({ status })
        })

        if (response.ok) {
          await this.loadVoyages()
          // Update the selected voyage if it's currently being viewed
          if (this.selectedVoyage && this.selectedVoyage.id === voyageId) {
            const updatedVoyage = this.voyages.find(v => v.id === voyageId)
            if (updatedVoyage) {
              this.selectedVoyage = updatedVoyage
            }
          }
        } else {
          console.error('Failed to update voyage status')
        }
      } catch (error) {
        console.error('Error updating voyage status:', error)
      }
    },

    async saveVoyage(voyageData) {
      try {
        console.log('App.vue saveVoyage called with:', voyageData)
        
        // Use test endpoint for voyage creation (no authentication required)
        const url = this.selectedVoyage 
          ? `${window.Laravel.apiUrl}/voyages/${this.selectedVoyage.id}`
          : '/api/test/voyages'
        
        const method = this.selectedVoyage ? 'PUT' : 'POST'
        
        const response = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(voyageData)
        })

        console.log('Voyage save response status:', response.status)
        
        if (response.ok) {
          const result = await response.json()
          console.log('Voyage saved successfully:', result)
          
          // Force reload voyages to show the new voyage in the list
          console.log('Reloading voyages after creation...')
          await this.loadVoyages()
          console.log('Voyages reloaded, new count:', this.voyages.length)
          
          // Reload dashboard stats to reflect the new voyage
          await this.loadDashboardStats()
          
          // Close the form and reset selection
          this.showVoyageForm = false
          this.selectedVoyage = null
          
          // Show success message
          alert('Voyage créé avec succès! Le chauffeur a été notifié.')
          
          // Switch to voyages view to show the new voyage
          this.currentView = 'voyages'
          
          // Force Vue reactivity update
          this.$forceUpdate()
        } else {
          const errorText = await response.text()
          console.error('Error saving voyage:', errorText)
          
          try {
            const error = JSON.parse(errorText)
            alert('Erreur lors de la création du voyage: ' + (error.message || 'Erreur inconnue'))
          } catch (parseError) {
            alert('Erreur lors de la création du voyage. Veuillez réessayer.')
          }
        }
      } catch (error) {
        console.error('Network error saving voyage:', error)
        alert('Erreur de connexion: ' + error.message + '. Veuillez réessayer.')
      }
    },

    // Vehicle methods
    editVehicle(vehicle) {
      this.selectedVehicle = vehicle
      this.showVehicleForm = true
    },

    async saveVehicle(vehicleData) {
      try {
        console.log('Saving vehicle data:', vehicleData)
        
        const url = this.selectedVehicle 
          ? `${window.Laravel.apiUrl}/vehicles/${this.selectedVehicle.id}`
          : `${window.Laravel.apiUrl}/test/vehicles`
        
        const method = this.selectedVehicle ? 'PUT' : 'POST'
        
        // Try without authentication first (for testing)
        const response = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify(vehicleData)
        })

        console.log('Response status:', response.status)
        console.log('Response headers:', response.headers)
        
        const responseText = await response.text()
        console.log('Raw response:', responseText)
        
        if (response.ok) {
          try {
            const result = JSON.parse(responseText)
            console.log('Vehicle saved successfully:', result)
            await this.loadVehicles()
            this.showVehicleForm = false
            this.selectedVehicle = null
            alert('Vehicle saved successfully!')
          } catch (parseError) {
            console.error('JSON parse error:', parseError)
            alert('Vehicle may have been saved, but response parsing failed')
          }
        } else {
          console.error('Error response status:', response.status)
          console.error('Error response text:', responseText)
          
          // Try to parse as JSON, fallback to text
          let errorMessage = 'Unknown error'
          let detailedErrors = ''
          try {
            const errorData = JSON.parse(responseText)
            console.log('Parsed error data:', errorData)
            
            if (errorData.errors) {
              // Laravel validation errors
              detailedErrors = Object.entries(errorData.errors)
                .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                .join('\n')
              errorMessage = `Validation failed:\n${detailedErrors}`
            } else {
              errorMessage = errorData.message || errorData.error || 'API Error'
            }
          } catch {
            errorMessage = responseText.substring(0, 200) + '...'
          }
          
          alert(`Error saving vehicle (${response.status}): ${errorMessage}`)
        }
      } catch (error) {
        console.error('Network error saving vehicle:', error)
        alert(`Network error saving vehicle: ${error.message}`)
      }
    },

    // Client methods
    editClient(client) {
      this.selectedClient = client
      this.showClientForm = true
    },

    viewClient(client) {
      this.selectedClient = client
      this.showClientDetails = true
    },

    async deleteClient(client) {
      try {
        console.log('Deleting client:', client.id)
        
        const response = await fetch(`${window.Laravel.apiUrl}/test/clients/${client.id}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'Accept': 'application/json'
          }
        })

        console.log('Delete response status:', response.status)
        
        const responseText = await response.text()
        console.log('Delete response:', responseText)
        
        if (response.ok) {
          // Remove client from local array
          this.clients = this.clients.filter(c => c.id !== client.id)
          
          // Close client details modal if it's open for this client
          if (this.selectedClient && this.selectedClient.id === client.id) {
            this.showClientDetails = false
            this.selectedClient = null
          }
          
          alert(`Client "${client.name}" a été supprimé avec succès.`)
          
          // Reload clients to ensure consistency
          await this.loadClients()
        } else {
          console.error('Error deleting client:', responseText)
          
          let errorMessage = 'Erreur inconnue'
          try {
            const errorData = JSON.parse(responseText)
            errorMessage = errorData.message || errorData.error || 'Erreur lors de la suppression'
          } catch {
            errorMessage = 'Erreur lors de la suppression du client'
          }
          
          alert(`Erreur lors de la suppression du client: ${errorMessage}`)
        }
      } catch (error) {
        console.error('Network error deleting client:', error)
        alert(`Erreur réseau lors de la suppression: ${error.message}`)
      }
    },

    async saveClient(clientData) {
      try {
        console.log('Saving client data:', clientData)
        
        const url = this.selectedClient 
          ? `${window.Laravel.apiUrl}/clients/${this.selectedClient.id}`
          : `${window.Laravel.apiUrl}/test/clients`
        
        const method = this.selectedClient ? 'PUT' : 'POST'
        
        const response = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify(clientData)
        })

        console.log('Response status:', response.status)
        
        const responseText = await response.text()
        console.log('Raw response:', responseText)
        
        if (response.ok) {
          try {
            const result = JSON.parse(responseText)
            console.log('Client saved successfully:', result)
            await this.loadClients()
            this.showClientForm = false
            this.selectedClient = null
            alert('Client saved successfully!')
          } catch (parseError) {
            console.error('JSON parse error:', parseError)
            alert('Client may have been saved, but response parsing failed')
          }
        } else {
          console.error('Error response status:', response.status)
          console.error('Error response text:', responseText)
          
          let errorMessage = 'Unknown error'
          let detailedErrors = ''
          try {
            const errorData = JSON.parse(responseText)
            console.log('Parsed error data:', errorData)
            
            if (errorData.errors) {
              detailedErrors = Object.entries(errorData.errors)
                .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                .join('\n')
              errorMessage = `Validation failed:\n${detailedErrors}`
            } else {
              errorMessage = errorData.message || errorData.error || 'API Error'
            }
          } catch {
            errorMessage = responseText.substring(0, 200) + '...'
          }
          
          alert(`Error saving client (${response.status}): ${errorMessage}`)
        }
      } catch (error) {
        console.error('Network error saving client:', error)
        alert(`Network error saving client: ${error.message}`)
      }
    },

    // Driver methods
    editDriver(driver) {
      this.selectedDriver = driver
      this.showDriverForm = true
    },

    viewDriver(driver) {
      // TODO: Implement driver details view
      console.log('View driver:', driver)
      alert(`Viewing driver: ${driver.name}`)
    },

    async deleteDriver(driver) {
      try {
        console.log('Deleting driver:', driver.id)
        
        const response = await fetch(`${window.Laravel.apiUrl}/test/drivers/${driver.id}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'Accept': 'application/json'
          }
        })

        console.log('Delete response status:', response.status)
        
        const responseText = await response.text()
        console.log('Delete response:', responseText)
        
        if (response.ok) {
          // Remove driver from local array
          this.drivers = this.drivers.filter(d => d.id !== driver.id)
          alert(`Chauffeur "${driver.name}" a été supprimé avec succès.`)
          
          // Reload drivers to ensure consistency
          await this.loadDrivers()
        } else {
          console.error('Error deleting driver:', responseText)
          
          let errorMessage = 'Erreur inconnue'
          try {
            const errorData = JSON.parse(responseText)
            errorMessage = errorData.message || errorData.error || 'Erreur lors de la suppression'
          } catch {
            errorMessage = 'Erreur lors de la suppression du chauffeur'
          }
          
          alert(`Erreur lors de la suppression du chauffeur: ${errorMessage}`)
        }
      } catch (error) {
        console.error('Network error deleting driver:', error)
        alert(`Erreur réseau lors de la suppression: ${error.message}`)
      }
    },

    assignVoyageToDriver(driver) {
      // TODO: Implement voyage assignment
      console.log('Assign voyage to driver:', driver)
      alert(`Assigner un voyage à: ${driver.name}`)
    },

    updateDriverStatus(driver) {
      // TODO: Implement status update
      console.log('Update driver status:', driver)
      alert(`Mettre à jour le statut de: ${driver.name}`)
    },

    viewDriverPerformance(driver) {
      // TODO: Implement performance view
      console.log('View driver performance:', driver)
      alert(`Voir les performances de: ${driver.name}`)
    },

    viewDriverSchedule(driver) {
      // TODO: Implement schedule view
      console.log('View driver schedule:', driver)
      alert(`Voir le planning de: ${driver.name}`)
    },

    sendMessageToDriver(driver) {
      // TODO: Implement messaging
      console.log('Send message to driver:', driver)
      alert(`Envoyer un message à: ${driver.name}`)
    },

    duplicateDriver(driver) {
      // TODO: Implement driver duplication
      console.log('Duplicate driver:', driver)
      alert(`Dupliquer le chauffeur: ${driver.name}`)
    },

    async saveDriver(driverData) {
      try {
        console.log('Saving driver data:', driverData)
        
        const url = this.selectedDriver 
          ? `${window.Laravel.apiUrl}/users/${this.selectedDriver.id}`
          : `${window.Laravel.apiUrl}/test/drivers`
        
        const method = this.selectedDriver ? 'PUT' : 'POST'
        
        const response = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.Laravel.csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify(driverData)
        })

        console.log('Response status:', response.status)
        
        const responseText = await response.text()
        console.log('Raw response:', responseText)
        
        if (response.ok) {
          try {
            const result = JSON.parse(responseText)
            console.log('Driver saved successfully:', result)
            await this.loadDrivers()
            this.showDriverForm = false
            this.selectedDriver = null
            alert('Driver saved successfully!')
          } catch (parseError) {
            console.error('JSON parse error:', parseError)
            alert('Driver may have been saved, but response parsing failed')
          }
        } else {
          console.error('Error response status:', response.status)
          console.error('Error response text:', responseText)
          
          let errorMessage = 'Unknown error'
          let detailedErrors = ''
          try {
            const errorData = JSON.parse(responseText)
            console.log('Parsed error data:', errorData)
            
            if (errorData.errors) {
              detailedErrors = Object.entries(errorData.errors)
                .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                .join('\n')
              errorMessage = `Validation failed:\n${detailedErrors}`
            } else {
              errorMessage = errorData.message || errorData.error || 'API Error'
            }
          } catch {
            errorMessage = responseText.substring(0, 200) + '...'
          }
          
          alert(`Error saving driver (${response.status}): ${errorMessage}`)
        }
      } catch (error) {
        console.error('Network error saving driver:', error)
        alert(`Network error saving driver: ${error.message}`)
      }
    },

    // Data loading methods
    async loadVoyages() {
      // Try test endpoint first, then regular endpoint
      try {
        const response = await fetch('/api/test/voyages', {
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        
        if (response.ok) {
          const data = await response.json()
          this.voyages = data.data || []
          console.log('Loaded voyages:', this.voyages.length)
        } else {
          console.error('Failed to load voyages:', response.status)
          // Fallback to authenticated endpoint
          const data = await this.fetchData('/voyages')
          if (data) {
            this.voyages = data.data || []
          }
        }
      } catch (error) {
        console.error('Error loading voyages:', error)
        // Fallback to authenticated endpoint
        const data = await this.fetchData('/voyages')
        if (data) {
          this.voyages = data.data || []
        }
      }
    },

    async loadVehicles() {
      // Try both endpoints - test and regular
      let data = await this.fetchData('/test/vehicles')
      if (!data) {
        data = await this.fetchData('/vehicles')
      }
      if (data) {
        this.vehicles = data.data || []
      }
    },

    async loadClients() {
      // Try both endpoints - test and regular
      let data = await this.fetchData('/test/clients')
      if (!data) {
        data = await this.fetchData('/clients')
      }
      if (data) {
        this.clients = data.data || []
      }
    },

    async loadDrivers() {
      // Try test endpoint first, then regular endpoint
      let data = await this.fetchData('/test/drivers')
      if (!data) {
        data = await this.fetchData('/users?role=driver')
      }
      if (data) {
        this.drivers = data.data || []
      }
    },

    async loadDashboardStats() {
      // Load stats from test endpoints to get real data
      try {
        const [voyagesResponse, vehiclesResponse, clientsResponse, driversResponse] = await Promise.all([
          fetch('/api/test/voyages', {
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          }),
          fetch('/api/test/vehicles', {
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          }),
          fetch('/api/test/clients', {
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          }),
          fetch('/api/test/drivers', {
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          })
        ])

        const voyagesData = voyagesResponse.ok ? await voyagesResponse.json() : { data: [] }
        const vehiclesData = vehiclesResponse.ok ? await vehiclesResponse.json() : { data: [] }
        const clientsData = clientsResponse.ok ? await clientsResponse.json() : { data: [] }
        const driversData = driversResponse.ok ? await driversResponse.json() : { data: [] }

        const voyages = voyagesData.data || []
        const vehicles = vehiclesData.data || []
        const clients = clientsData.data || []
        const drivers = driversData.data || []

        this.dashboardStats = {
          totalVoyages: voyages.length,
          activeVoyages: voyages.filter(v => !['complet', 'cancelled'].includes(v.status)).length,
          completedVoyages: voyages.filter(v => v.status === 'complet').length,
          totalVehicles: vehicles.length,
          totalDrivers: drivers.length,
          totalClients: clients.length,
          revenue: voyages.reduce((sum, v) => sum + (parseFloat(v.montant_vente) || 0), 0),
          pendingPayments: voyages.filter(v => !v.date_paiement).length
        }

        console.log('Dashboard stats loaded:', this.dashboardStats)
      } catch (error) {
        console.error('Error loading dashboard stats:', error)
        // Set default values if there's an error
        this.dashboardStats = {
          totalVoyages: 0,
          activeVoyages: 0,
          completedVoyages: 0,
          totalVehicles: 0,
          totalDrivers: 0,
          totalClients: 0,
          revenue: 0,
          pendingPayments: 0
        }
      }
    },

    async loadInitialData() {
      await Promise.all([
        this.loadVoyages(),
        this.loadVehicles(),
        this.loadClients(),
        this.loadDrivers(),
        this.loadDashboardStats()
      ])
    },

    // Helper methods for client details
    formatCurrency(amount) {
      if (!amount) return '0'
      return new Intl.NumberFormat('fr-FR').format(amount)
    },

    getClientStatusClass(status) {
      const classes = {
        'active': 'bg-green-100 text-green-800',
        'inactive': 'bg-gray-100 text-gray-800',
        'prospect': 'bg-blue-100 text-blue-800'
      }
      return classes[status] || 'bg-gray-100 text-gray-800'
    },

    getClientStatusText(status) {
      const texts = {
        'active': 'Active',
        'inactive': 'Inactive',
        'prospect': 'Prospect'
      }
      return texts[status] || status
    }
  },
  async mounted() {
    // Debug: Log current user data to understand role detection
    console.log('Current user data:', this.currentUser)
    console.log('User role:', this.currentUser.role)
    console.log('User role_name:', this.currentUser.role_name)
    console.log('isDriver computed:', this.isDriver)
    
    await this.loadInitialData()
  }
}
</script>

<style>
/* Global styles */
body {
  margin: 0;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen',
    'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue',
    sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

#app {
  min-height: 100vh;
}
</style>
