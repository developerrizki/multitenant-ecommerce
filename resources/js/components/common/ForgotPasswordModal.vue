<!-- resources/js/components/auth/ForgotPasswordModal.vue -->

<template>
  <TransitionRoot as="template" :show="true">
    <Dialog as="div" class="relative z-50" @close="$emit('close')">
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
              <!-- Close Button -->
              <div class="absolute top-0 right-0 pt-4 pr-4">
                <button
                  type="button"
                  class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                  @click="$emit('close')"
                >
                  <span class="sr-only">Close</span>
                  <XMarkIcon class="h-6 w-6" />
                </button>
              </div>

              <!-- Content -->
              <div v-if="!emailSent">
                <div class="sm:flex sm:items-start">
                  <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                    <KeyIcon class="h-6 w-6 text-blue-600" />
                  </div>
                  <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                    <DialogTitle as="h3" class="text-lg font-medium leading-6 text-gray-900">
                      Reset Your Password
                    </DialogTitle>
                    <div class="mt-2">
                      <p class="text-sm text-gray-500">
                        Enter your email address and we'll send you a link to reset your password.
                      </p>
                    </div>
                  </div>
                </div>

                <form @submit.prevent="handleSubmit" class="mt-6">
                  <div v-if="error" class="mb-4 rounded-md bg-red-50 p-4">
                    <div class="flex">
                      <div class="flex-shrink-0">
                        <ExclamationCircleIcon class="h-5 w-5 text-red-400" />
                      </div>
                      <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Error</h3>
                        <div class="mt-2 text-sm text-red-700">
                          <p>{{ error }}</p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">
                      Email address
                    </label>
                    <div class="mt-1">
                      <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        v-model="email"
                        :class="[
                          'appearance-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                          error 
                            ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                            : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500'
                        ]"
                        placeholder="Enter your email address"
                      />
                    </div>
                  </div>

                  <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                    <button
                      type="submit"
                      :disabled="loading"
                      class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                    >
                      <span v-if="loading" class="flex items-center">
                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                        Sending...
                      </span>
                      <span v-else>Send Reset Link</span>
                    </button>
                    <button
                      type="button"
                      class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:mt-0 sm:w-auto sm:text-sm"
                      @click="$emit('close')"
                    >
                      Cancel
                    </button>
                  </div>
                </form>
              </div>

              <!-- Success State -->
              <div v-else>
                <div class="sm:flex sm:items-start">
                  <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                    <CheckCircleIcon class="h-6 w-6 text-green-600" />
                  </div>
                  <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                    <DialogTitle as="h3" class="text-lg font-medium leading-6 text-gray-900">
                      Check Your Email
                    </DialogTitle>
                    <div class="mt-2">
                      <p class="text-sm text-gray-500">
                        We've sent a password reset link to <strong>{{ email }}</strong>. 
                        Please check your email and follow the instructions to reset your password.
                      </p>
                      <p class="text-sm text-gray-500 mt-2">
                        Didn't receive the email? Check your spam folder or try again.
                      </p>
                    </div>
                  </div>
                </div>

                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                  <button
                    type="button"
                    @click="handleResendEmail"
                    :disabled="loading || resendCooldown > 0"
                    class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                  >
                    <span v-if="loading">
                      <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2 inline-block"></div>
                      Sending...
                    </span>
                    <span v-else-if="resendCooldown > 0">
                      Resend in {{ resendCooldown }}s
                    </span>
                    <span v-else>Resend Email</span>
                  </button>
                  <button
                    type="button"
                    class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:mt-0 sm:w-auto sm:text-sm"
                    @click="$emit('close')"
                  >
                    Close
                  </button>
                </div>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script>
import { ref, onUnmounted } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { 
  XMarkIcon, 
  KeyIcon, 
  ExclamationCircleIcon, 
  CheckCircleIcon 
} from '@heroicons/vue/24/outline';
import axios from 'axios';

export default {
  name: 'ForgotPasswordModal',
  components: {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
    XMarkIcon,
    KeyIcon,
    ExclamationCircleIcon,
    CheckCircleIcon,
  },
  emits: ['close', 'success'],
  setup(props, { emit }) {
    const email = ref('');
    const loading = ref(false);
    const error = ref('');
    const emailSent = ref(false);
    const resendCooldown = ref(0);
    let cooldownInterval = null;

    const validateEmail = (email) => {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return emailRegex.test(email);
    };

    const handleSubmit = async () => {
      error.value = '';

      if (!email.value) {
        error.value = 'Email address is required';
        return;
      }

      if (!validateEmail(email.value)) {
        error.value = 'Please enter a valid email address';
        return;
      }

      loading.value = true;

      try {
        // Simulate API call for demo
        await new Promise(resolve => setTimeout(resolve, 1500));
        
        // In a real app, make the actual API call:
        // await axios.post('/api/password/email', { email: email.value });
        
        emailSent.value = true;
        startResendCooldown();
        
        emit('success', `Password reset email sent to ${email.value}`);
      } catch (err) {
        console.error('Password reset error:', err);
        
        if (err.response?.status === 404) {
          error.value = 'No account found with this email address';
        } else if (err.response?.status === 429) {
          error.value = 'Too many reset attempts. Please try again later';
        } else if (err.response?.data?.message) {
          error.value = err.response.data.message;
        } else {
          error.value = 'Failed to send reset email. Please try again';
        }
      } finally {
        loading.value = false;
      }
    };

    const handleResendEmail = async () => {
      if (resendCooldown.value > 0) return;
      
      await handleSubmit();
    };

    const startResendCooldown = () => {
      resendCooldown.value = 60; // 60 seconds cooldown
      
      cooldownInterval = setInterval(() => {
        resendCooldown.value--;
        if (resendCooldown.value <= 0) {
          clearInterval(cooldownInterval);
        }
      }, 1000);
    };

    onUnmounted(() => {
      if (cooldownInterval) {
        clearInterval(cooldownInterval);
      }
    });

    return {
      email,
      loading,
      error,
      emailSent,
      resendCooldown,
      handleSubmit,
      handleResendEmail,
    };
  },
};
</script>

<style scoped>
/* Loading spinner animation */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Form validation */
.border-red-300 {
  animation: shake 0.5s ease-in-out;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  75% { transform: translateX(5px); }
}

/* Button hover effects */
button:hover {
  transform: translateY(-1px);
  transition: all 0.2s ease-in-out;
}

/* Success state animation */
.bg-green-100 {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.8;
  }
}
</style>