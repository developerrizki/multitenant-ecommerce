<!-- resources/js/components/auth/Login.vue -->

<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div>
        <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-blue-100">
          <LockClosedIcon class="h-6 w-6 text-blue-600" />
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Sign in to your account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          Welcome back to 
          <span class="font-medium text-blue-600">{{ storeName }}</span>
        </p>
      </div>

      <!-- Login Form -->
      <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
        <div v-if="error" class="rounded-md bg-red-50 p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <ExclamationCircleIcon class="h-5 w-5 text-red-400" />
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">Authentication Error</h3>
              <div class="mt-2 text-sm text-red-700">
                <p>{{ error }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-4">
          <!-- Email Field -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
              Email address
            </label>
            <div class="mt-1 relative">
              <input
                id="email"
                name="email"
                type="email"
                autocomplete="email"
                required
                v-model="form.email"
                :class="[
                  'appearance-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                  errors.email 
                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500'
                ]"
                placeholder="Enter your email address"
                @blur="validateField('email')"
                @input="clearFieldError('email')"
              />
              <div v-if="errors.email" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <ExclamationCircleIcon class="h-5 w-5 text-red-500" />
              </div>
            </div>
            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
          </div>

          <!-- Password Field -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
              Password
            </label>
            <div class="mt-1 relative">
              <input
                id="password"
                name="password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                required
                v-model="form.password"
                :class="[
                  'appearance-none relative block w-full px-3 py-2 pr-10 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                  errors.password 
                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500'
                ]"
                placeholder="Enter your password"
                @blur="validateField('password')"
                @input="clearFieldError('password')"
              />
              <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="text-gray-400 hover:text-gray-500 focus:outline-none focus:text-gray-500"
                >
                  <EyeIcon v-if="!showPassword" class="h-5 w-5" />
                  <EyeSlashIcon v-else class="h-5 w-5" />
                </button>
              </div>
            </div>
            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password }}</p>
          </div>
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input
              id="remember-me"
              name="remember-me"
              type="checkbox"
              v-model="form.remember"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            />
            <label for="remember-me" class="ml-2 block text-sm text-gray-900">
              Remember me
            </label>
          </div>

          <div class="text-sm">
            <button
              type="button"
              @click="showForgotPassword = true"
              class="font-medium text-blue-600 hover:text-blue-500 focus:outline-none focus:underline"
            >
              Forgot your password?
            </button>
          </div>
        </div>

        <!-- Submit Button -->
        <div>
          <button
            type="submit"
            :disabled="loading || !isFormValid"
            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
          >
            <span v-if="loading" class="absolute left-0 inset-y-0 flex items-center pl-3">
              <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
            </span>
            {{ loading ? 'Signing in...' : 'Sign in' }}
          </button>
        </div>

        <!-- Sign Up Link -->
        <div class="text-center">
          <p class="text-sm text-gray-600">
            Don't have an account?
            <router-link
              to="/register"
              class="font-medium text-blue-600 hover:text-blue-500 focus:outline-none focus:underline transition-colors duration-200"
            >
              Sign up for free
            </router-link>
          </p>
        </div>
      </form>

      <!-- Demo Credentials -->
      <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-md">
        <div class="flex">
          <div class="flex-shrink-0">
            <InformationCircleIcon class="h-5 w-5 text-blue-400" />
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">Demo Credentials</h3>
            <div class="mt-2 text-sm text-blue-700">
              <p><strong>Admin:</strong> admin@example.com / password</p>
              <p><strong>Customer:</strong> customer@example.com / password</p>
            </div>
            <div class="mt-3 flex space-x-2">
              <button
                @click="fillDemoCredentials('admin')"
                class="text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 px-2 py-1 rounded"
              >
                Use Admin
              </button>
              <button
                @click="fillDemoCredentials('customer')"
                class="text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 px-2 py-1 rounded"
              >
                Use Customer
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Forgot Password Modal -->
    <ForgotPasswordModal
      v-if="showForgotPassword"
      @close="showForgotPassword = false"
      @success="handleForgotPasswordSuccess"
    />

    <!-- Success Toast -->
    <Transition
      enter-active-class="transition ease-out duration-300"
      enter-from-class="opacity-0 translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-2"
    >
      <div
        v-if="showSuccessMessage"
        class="fixed bottom-4 right-4 px-6 py-3 bg-green-500 text-white rounded-lg shadow-lg z-50 max-w-sm"
      >
        <div class="flex items-center">
          <CheckCircleIcon class="w-5 h-5 mr-2" />
          <span>{{ successMessage }}</span>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script>
import { ref, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import {
  LockClosedIcon,
  ExclamationCircleIcon,
  EyeIcon,
  EyeSlashIcon,
  InformationCircleIcon,
  CheckCircleIcon
} from '@heroicons/vue/24/outline';
import { useAuthStore } from '../../stores/auth';
import { useCartStore } from '../../stores/cart';
import ForgotPasswordModal from './../common/ForgotPasswordModal.vue';

export default {
  name: 'Login',
  components: {
    LockClosedIcon,
    ExclamationCircleIcon,
    EyeIcon,
    EyeSlashIcon,
    InformationCircleIcon,
    CheckCircleIcon,
    ForgotPasswordModal,
  },
  setup() {
    const router = useRouter();
    const route = useRoute();
    const authStore = useAuthStore();
    const cartStore = useCartStore();

    const form = ref({
      email: '',
      password: '',
      remember: false,
    });

    const errors = ref({});
    const error = ref('');
    const loading = ref(false);
    const showPassword = ref(false);
    const showForgotPassword = ref(false);
    const showSuccessMessage = ref(false);
    const successMessage = ref('');

    const storeName = computed(() => {
      return "Rizki's Store";
    });

    const isFormValid = computed(() => {
      return form.value.email && 
             form.value.password && 
             !errors.value.email && 
             !errors.value.password;
    });

    const validateField = (field) => {
      switch (field) {
        case 'email':
          if (!form.value.email) {
            errors.value.email = 'Email is required';
          } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
            errors.value.email = 'Please enter a valid email address';
          } else {
            delete errors.value.email;
          }
          break;
        case 'password':
          if (!form.value.password) {
            errors.value.password = 'Password is required';
          } else if (form.value.password.length < 6) {
            errors.value.password = 'Password must be at least 6 characters';
          } else {
            delete errors.value.password;
          }
          break;
      }
    };

    const clearFieldError = (field) => {
      if (errors.value[field]) {
        delete errors.value[field];
      }
      if (error.value) {
        error.value = '';
      }
    };

    const validateForm = () => {
      validateField('email');
      validateField('password');
      return Object.keys(errors.value).length === 0;
    };

    const handleLogin = async () => {
      if (!validateForm()) {
        return;
      }

      loading.value = true;
      error.value = '';

      try {
        await authStore.login(form.value);
        
        // Load user's cart after successful login
        await cartStore.fetchCart();
        
        // Show success message
        successMessage.value = 'Successfully signed in!';
        showSuccessMessage.value = true;
        
        setTimeout(() => {
          showSuccessMessage.value = false;
        }, 3000);

        // Redirect to intended page or home
        const redirectTo = route.query.redirect || '/';
        router.push(redirectTo);
        
      } catch (err) {
        console.error('Login error:', err);
        
        if (err.response?.status === 401) {
          error.value = 'Invalid email or password. Please try again.';
        } else if (err.response?.status === 429) {
          error.value = 'Too many login attempts. Please try again later.';
        } else if (err.response?.data?.message) {
          error.value = err.response.data.message;
        } else {
          error.value = 'Login failed. Please check your connection and try again.';
        }
      } finally {
        loading.value = false;
      }
    };

    const fillDemoCredentials = (type) => {
      if (type === 'admin') {
        form.value.email = 'admin@example.com';
        form.value.password = 'password';
      } else {
        form.value.email = 'customer@example.com';
        form.value.password = 'password';
      }
      
      // Clear any existing errors
      errors.value = {};
      error.value = '';
    };

    const loginWithGoogle = () => {
      // In a real app, this would integrate with Google OAuth
      error.value = 'Social login is not implemented in this demo';
      setTimeout(() => {
        error.value = '';
      }, 3000);
    };

    const loginWithFacebook = () => {
      // In a real app, this would integrate with Facebook OAuth
      error.value = 'Social login is not implemented in this demo';
      setTimeout(() => {
        error.value = '';
      }, 3000);
    };

    const handleForgotPasswordSuccess = (message) => {
      showForgotPassword.value = false;
      successMessage.value = message;
      showSuccessMessage.value = true;
      
      setTimeout(() => {
        showSuccessMessage.value = false;
      }, 5000);
    };

    return {
      form,
      errors,
      error,
      loading,
      showPassword,
      showForgotPassword,
      showSuccessMessage,
      successMessage,
      storeName,
      isFormValid,
      validateField,
      clearFieldError,
      handleLogin,
      fillDemoCredentials,
      loginWithGoogle,
      loginWithFacebook,
      handleForgotPasswordSuccess,
    };
  },
};
</script>

<style scoped>
/* Custom focus styles */
input:focus {
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Button hover effects */
button:hover {
  transform: translateY(-1px);
  transition: all 0.2s ease-in-out;
}

/* Social button styling */
.grid button svg {
  transition: transform 0.2s ease-in-out;
}

.grid button:hover svg {
  transform: scale(1.1);
}

/* Demo credentials animation */
.bg-blue-50 {
  animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Error state styling */
.border-red-300 {
  animation: shake 0.5s ease-in-out;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  75% { transform: translateX(5px); }
}

/* Loading spinner */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Success message animation */
.fixed.bottom-4 {
  animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(100%);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}
</style>