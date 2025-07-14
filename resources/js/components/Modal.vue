<template>
  <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <!-- Background overlay -->
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="$emit('close')"></div>

      <!-- This element is to trick the browser into centering the modal contents. -->
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

      <!-- Modal panel -->
      <div class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6" :class="modalSizeClass">
        <!-- Close button -->
        <div class="absolute top-0 right-0 pt-4 pr-4">
          <button @click="$emit('close')" type="button" class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <span class="sr-only">Close</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Modal content -->
        <div class="mt-3 sm:mt-0">
          <slot></slot>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Modal',
  props: {
    size: {
      type: String,
      default: 'md',
      validator: value => ['sm', 'md', 'lg', 'xl', '2xl'].includes(value)
    }
  },
  computed: {
    modalSizeClass() {
      const sizeClasses = {
        'sm': 'sm:max-w-sm',
        'md': 'sm:max-w-lg',
        'lg': 'sm:max-w-2xl',
        'xl': 'sm:max-w-4xl',
        '2xl': 'sm:max-w-6xl'
      }
      return sizeClasses[this.size] || sizeClasses.md
    }
  },
  mounted() {
    // Prevent body scroll when modal is open
    document.body.style.overflow = 'hidden'
    
    // Handle escape key
    const handleEscape = (e) => {
      if (e.key === 'Escape') {
        this.$emit('close')
      }
    }
    document.addEventListener('keydown', handleEscape)
    
    // Store the cleanup function
    this._cleanup = () => {
      document.body.style.overflow = ''
      document.removeEventListener('keydown', handleEscape)
    }
  },
  beforeUnmount() {
    // Restore body scroll and remove event listener
    if (this._cleanup) {
      this._cleanup()
    }
  }
}
</script>
