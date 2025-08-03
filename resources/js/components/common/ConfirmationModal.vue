<!-- resources/js/components/common/ConfirmationModal.vue -->

<template>
  <TransitionRoot as="template" :show="true">
    <Dialog as="div" class="relative z-50" @close="$emit('cancel')">
      <!-- Backdrop -->
      <TransitionChild
        as="template"
        enter="ease-out duration-300"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="ease-in duration-200"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
      </TransitionChild>

      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <TransitionChild
            as="template"
            enter="ease-out duration-300"
            enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            enter-to="opacity-100 translate-y-0 sm:scale-100"
            leave="ease-in duration-200"
            leave-from="opacity-100 translate-y-0 sm:scale-100"
            leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          >
            <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
              <div class="sm:flex sm:items-start">
                <!-- Icon -->
                <div :class="[
                  'mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-10 sm:w-10',
                  iconClasses
                ]">
                  <component :is="iconComponent" class="h-6 w-6" aria-hidden="true" />
                </div>

                <!-- Content -->
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                  <DialogTitle as="h3" class="text-lg font-medium leading-6 text-gray-900">
                    {{ title }}
                  </DialogTitle>
                  
                  <div class="mt-2">
                    <p class="text-sm text-gray-500" v-html="message"></p>
                  </div>

                  <!-- Additional Content Slot -->
                  <div v-if="$slots.content" class="mt-4">
                    <slot name="content" />
                  </div>
                </div>
              </div>

              <!-- Actions -->
              <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button
                  ref="confirmButton"
                  type="button"
                  :disabled="loading"
                  :class="[
                    'inline-flex w-full justify-center rounded-md border border-transparent px-4 py-2 text-base font-medium text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm transition-colors duration-200',
                    confirmButtonClasses,
                    loading ? 'opacity-50 cursor-not-allowed' : ''
                  ]"
                  @click="handleConfirm"
                >
                  <span v-if="loading" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ loadingText }}
                  </span>
                  <span v-else>{{ confirmText }}</span>
                </button>

                <button
                  type="button"
                  :disabled="loading"
                  class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:mt-0 sm:w-auto sm:text-sm transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                  @click="$emit('cancel')"
                >
                  {{ cancelText }}
                </button>
              </div>

              <!-- Keyboard Shortcuts Help -->
              <div v-if="showKeyboardHelp" class="mt-4 text-center border-t border-gray-200 pt-3">
                <p class="text-xs text-gray-400">
                  Press <kbd class="px-1 py-0.5 bg-gray-100 border border-gray-300 rounded text-xs">Enter</kbd> to confirm, 
                  <kbd class="px-1 py-0.5 bg-gray-100 border border-gray-300 rounded text-xs">Esc</kbd> to cancel
                </p>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { 
  ExclamationTriangleIcon,
  InformationCircleIcon,
  CheckCircleIcon,
  XCircleIcon,
  QuestionMarkCircleIcon
} from '@heroicons/vue/24/outline';

export default {
  name: 'ConfirmationModal',
  components: {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
    ExclamationTriangleIcon,
    InformationCircleIcon,
    CheckCircleIcon,
    XCircleIcon,
    QuestionMarkCircleIcon,
  },
  props: {
    title: {
      type: String,
      required: true,
    },
    message: {
      type: String,
      required: true,
    },
    confirmText: {
      type: String,
      default: 'Confirm',
    },
    cancelText: {
      type: String,
      default: 'Cancel',
    },
    type: {
      type: String,
      default: 'warning',
      validator: (value) => ['warning', 'danger', 'info', 'success', 'question'].includes(value),
    },
    loading: {
      type: Boolean,
      default: false,
    },
    loadingText: {
      type: String,
      default: 'Processing...',
    },
    showKeyboardHelp: {
      type: Boolean,
      default: true,
    },
    autoFocus: {
      type: Boolean,
      default: true,
    },
    preventEscapeClose: {
      type: Boolean,
      default: false,
    },
  },
  emits: ['confirm', 'cancel'],
  setup(props, { emit }) {
    const confirmButton = ref(null);

    const iconComponent = computed(() => {
      const iconMap = {
        warning: ExclamationTriangleIcon,
        danger: ExclamationTriangleIcon,
        info: InformationCircleIcon,
        success: CheckCircleIcon,
        error: XCircleIcon,
        question: QuestionMarkCircleIcon,
      };
      return iconMap[props.type] || ExclamationTriangleIcon;
    });

    const iconClasses = computed(() => {
      const classMap = {
        warning: 'bg-yellow-100 text-yellow-600',
        danger: 'bg-red-100 text-red-600',
        info: 'bg-blue-100 text-blue-600',
        success: 'bg-green-100 text-green-600',
        error: 'bg-red-100 text-red-600',
        question: 'bg-gray-100 text-gray-600',
      };
      return classMap[props.type] || classMap.warning;
    });

    const confirmButtonClasses = computed(() => {
      const classMap = {
        warning: 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500',
        danger: 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
        info: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
        success: 'bg-green-600 hover:bg-green-700 focus:ring-green-500',
        error: 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
        question: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
      };
      return classMap[props.type] || classMap.warning;
    });

    const handleConfirm = () => {
      if (!props.loading) {
        emit('confirm');
      }
    };

    const handleCancel = () => {
      if (!props.loading && !props.preventEscapeClose) {
        emit('cancel');
      }
    };

    const handleKeydown = (event) => {
      if (props.loading) return;

      switch (event.key) {
        case 'Enter':
          event.preventDefault();
          handleConfirm();
          break;
        case 'Escape':
          if (!props.preventEscapeClose) {
            event.preventDefault();
            handleCancel();
          }
          break;
      }
    };

    onMounted(async () => {
      // Focus the confirm button for keyboard accessibility
      if (props.autoFocus) {
        await nextTick();
        confirmButton.value?.focus();
      }

      // Add keyboard event listener
      document.addEventListener('keydown', handleKeydown);
    });

    onUnmounted(() => {
      // Remove keyboard event listener
      document.removeEventListener('keydown', handleKeydown);
    });

    return {
      confirmButton,
      iconComponent,
      iconClasses,
      confirmButtonClasses,
      handleConfirm,
      handleCancel,
    };
  },
};
</script>

<style scoped>
/* Custom styles for keyboard shortcuts */
kbd {
  font-family: ui-monospace, SFMono-Regular, "SF Mono", Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
}

/* Focus styles for better accessibility */
button:focus {
  outline: none;
}

/* Loading animation */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

/* Transition improvements */
.transition-colors {
  transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 200ms;
}
</style>