<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div>
        <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-green-100">
          <UserPlusIcon class="h-6 w-6 text-green-600" />
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Create your account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          Join 
          <span class="font-medium text-green-600">{{ storeName }}</span>
          and start shopping today
        </p>
      </div>

      <!-- Registration Form -->
      <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
        <div v-if="error" class="rounded-md bg-red-50 p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <ExclamationCircleIcon class="h-5 w-5 text-red-400" />
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">Registration Error</h3>
              <div class="mt-2 text-sm text-red-700">
                <p>{{ error }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-4">
          <!-- Name Field -->
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">
              Full name
            </label>
            <div class="mt-1 relative">
              <input
                id="name"
                name="name"
                type="text"
                autocomplete="name"
                required
                v-model="form.name"
                :class="[
                  'appearance-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                  errors.name 
                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                    : 'border-gray-300 focus:border-green-500 focus:ring-green-500'
                ]"
                placeholder="Enter your full name"
                @blur="validateField('name')"
                @input="clearFieldError('name')"
              />
              <div v-if="errors.name" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <ExclamationCircleIcon class="h-5 w-5 text-red-500" />
              </div>
            </div>
            <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
          </div>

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
                    : 'border-gray-300 focus:border-green-500 focus:ring-green-500'
                ]"
                placeholder="Enter your email address"
                @blur="validateField('email')"
                @input="clearFieldError('email')"
              />
              <div v-if="errors.email" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <ExclamationCircleIcon class="h-5 w-5 text-red-500" />
              </div>
              <div v-else-if="form.email && !errors.email && emailValid" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <CheckCircleIcon class="h-5 w-5 text-green-500" />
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
                autocomplete="new-password"
                required
                v-model="form.password"
                :class="[
                  'appearance-none relative block w-full px-3 py-2 pr-10 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                  errors.password 
                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                    : 'border-gray-300 focus:border-green-500 focus:ring-green-500'
                ]"
                placeholder="Create a strong password"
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
            
            <!-- Password Strength Indicator -->
            <div v-if="form.password" class="mt-2">
              <div class="flex items-center space-x-2">
                <div class="flex-1 bg-gray-200 rounded-full h-2">
                  <div
                    :class="[
                      'h-2 rounded-full transition-all duration-300',
                      passwordStrength.color
                    ]"
                    :style="{ width: passwordStrength.percentage + '%' }"
                  ></div>
                </div>
                <span class="text-xs font-medium" :class="passwordStrength.textColor">
                  {{ passwordStrength.label }}
                </span>
              </div>
              <ul class="mt-2 text-xs text-gray-600 space-y-1">
                <li :class="form.password.length >= 8 ? 'text-green-600' : 'text-gray-400'">
                  <CheckIcon v-if="form.password.length >= 8" class="inline w-3 h-3 mr-1" />
                  <XMarkIcon v-else class="inline w-3 h-3 mr-1" />
                  At least 8 characters
                </li>
                <li :class="/[A-Z]/.test(form.password) ? 'text-green-600' : 'text-gray-400'">
                  <CheckIcon v-if="/[A-Z]/.test(form.password)" class="inline w-3 h-3 mr-1" />
                  <XMarkIcon v-else class="inline w-3 h-3 mr-1" />
                  One uppercase letter
                </li>
                <li :class="/[0-9]/.test(form.password) ? 'text-green-600' : 'text-gray-400'">
                  <CheckIcon v-if="/[0-9]/.test(form.password)" class="inline w-3 h-3 mr-1" />
                  <XMarkIcon v-else class="inline w-3 h-3 mr-1" />
                  One number
                </li>
                <li :class="/[!@#$%^&*(),.?\':{}|<>]/.test(form.password) ? 'text-green-600' : 'text-gray-400'">
                  <CheckIcon v-if="/[!@#$%^&*(),.?\':{}|<>]/.test(form.password)" class="inline w-3 h-3 mr-1" />
                  <XMarkIcon v-else class="inline w-3 h-3 mr-1"/>
                  One special character
                </li>
              </ul>
            </div>
          </div>

          <!-- Confirm Password Field -->
          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
              Confirm password
            </label>
            <div class="mt-1 relative">
              <input
                id="password_confirmation"
                name="password_confirmation"
                :type="showConfirmPassword ? 'text' : 'password'"
                autocomplete="new-password"
                required
                v-model="form.password_confirmation"
                :class="[
                  'appearance-none relative block w-full px-3 py-2 pr-10 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                  errors.password_confirmation 
                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                    : 'border-gray-300 focus:border-green-500 focus:ring-green-500'
                ]"
                placeholder="Confirm your password"
                @blur="validateField('password_confirmation')"
                @input="clearFieldError('password_confirmation')"
              />
              <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <button
                  type="button"
                  @click="showConfirmPassword = !showConfirmPassword"
                  class="text-gray-400 hover:text-gray-500 focus:outline-none focus:text-gray-500 mr-6"
                >
                  <EyeIcon v-if="!showConfirmPassword" class="h-5 w-5" />
                  <EyeSlashIcon v-else class="h-5 w-5" />
                </button>
                <div v-if="form.password_confirmation && form.password === form.password_confirmation" class="pointer-events-none">
                  <CheckCircleIcon class="h-5 w-5 text-green-500" />
                </div>
                <div v-else-if="form.password_confirmation && form.password !== form.password_confirmation" class="pointer-events-none">
                  <ExclamationCircleIcon class="h-5 w-5 text-red-500" />
                </div>
              </div>
            </div>
            <p v-if="errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ errors.password_confirmation }}</p>
          </div>
        </div>

        <!-- Terms and Privacy -->
        <div class="space-y-4">
          <div class="flex items-start">
            <input
              id="agree-terms"
              name="agree-terms"
              type="checkbox"
              v-model="form.agreeToTerms"
              :class="[
                'h-4 w-4 rounded border-gray-300 focus:ring-offset-0',
                errors.agreeToTerms 
                  ? 'text-red-600 focus:ring-red-500 border-red-300' 
                  : 'text-green-600 focus:ring-green-500'
              ]"
              @change="clearFieldError('agreeToTerms')"
            />
            <label for="agree-terms" class="ml-2 block text-sm text-gray-900">
              I agree to the
              <button type="button" @click="showTerms = true" class="text-green-600 hover:text-green-500 font-medium">
                Terms of Service
              </button>
              and
              <button type="button" @click="showPrivacy = true" class="text-green-600 hover:text-green-500 font-medium">
                Privacy Policy
              </button>
            </label>
          </div>
          <p v-if="errors.agreeToTerms" class="text-sm text-red-600">{{ errors.agreeToTerms }}</p>

          <div class="flex items-center">
            <input
              id="marketing-emails"
              name="marketing-emails"
              type="checkbox"
              v-model="form.marketingEmails"
              class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
            />
            <label for="marketing-emails" class="ml-2 block text-sm text-gray-900">
              I would like to receive marketing emails about new products and special offers
            </label>
          </div>
        </div>

        <!-- Submit Button -->
        <div>
          <button
            type="submit"
            :disabled="loading || !isFormValid"
            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
          >
            <span v-if="loading" class="absolute left-0 inset-y-0 flex items-center pl-3">
              <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
            </span>
            <UserPlusIcon v-if="!loading" class="w-5 h-5 mr-2" />
            {{ loading ? 'Creating account...' : 'Create account' }}
          </button>
        </div>

        <!-- Sign In Link -->
        <div class="text-center">
          <p class="text-sm text-gray-600">
            Already have an account?
            <router-link
              to="/login"
              class="font-medium text-green-600 hover:text-green-500 focus:outline-none focus:underline transition-colors duration-200"
            >
              Sign in here
            </router-link>
          </p>
        </div>
      </form>
    </div>

    <!-- Terms Modal -->
    <TermsModal
      v-if="showTerms"
      @close="showTerms = false"
    />

    <!-- Privacy Modal -->
    <PrivacyModal
      v-if="showPrivacy"
      @close="showPrivacy = false"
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
import { useRouter } from 'vue-router';
import {
  UserPlusIcon,
  ExclamationCircleIcon,
  EyeIcon,
  EyeSlashIcon,
  CheckCircleIcon,
  CheckIcon,
  XMarkIcon
} from '@heroicons/vue/24/outline';
import { useAuthStore } from '../../stores/auth';
import TermsModal from './../common/TermsModal.vue';
import PrivacyModal from './../common/PrivacyModal.vue';

export default {
  name: 'Register',
  components: {
    UserPlusIcon,
    ExclamationCircleIcon,
    EyeIcon,
    EyeSlashIcon,
    CheckCircleIcon,
    CheckIcon,
    XMarkIcon,
    TermsModal,
    PrivacyModal,
  },
  setup() {
    const router = useRouter();
    const authStore = useAuthStore();

    const form = ref({
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
      agreeToTerms: false,
      marketingEmails: false,
    });

    const errors = ref({});
    const error = ref('');
    const loading = ref(false);
    const showPassword = ref(false);
    const showConfirmPassword = ref(false);
    const showTerms = ref(false);
    const showPrivacy = ref(false);
    const showSuccessMessage = ref(false);
    const successMessage = ref('');

    const storeName = computed(() => {
      return "Rizki's Store";
    });

    const emailValid = computed(() => {
      return /\S+@\S+\.\S+/.test(form.value.email);
    });

    const passwordStrength = computed(() => {
      const password = form.value.password;
      let score = 0;
      let feedback = [];

      if (password.length >= 8) score += 1;
      if (/[A-Z]/.test(password)) score += 1;
      if (/[a-z]/.test(password)) score += 1;
      if (/[0-9]/.test(password)) score += 1;
      if (/[!@#$%^&*(),.?\":{}|<>]/.test(password)) score += 1;

      switch (score) {
        case 0:
        case 1:
          return {
            percentage: 20,
            label: 'Very Weak',
            color: 'bg-red-500',
            textColor: 'text-red-600'
          };
        case 2:
          return {
            percentage: 40,
            label: 'Weak',
            color: 'bg-orange-500',
            textColor: 'text-orange-600'
          };
        case 3:
          return {
            percentage: 60,
            label: 'Fair',
            color: 'bg-yellow-500',
            textColor: 'text-yellow-600'
          };
        case 4:
          return {
            percentage: 80,
            label: 'Good',
            color: 'bg-green-500',
            textColor: 'text-green-600'
          };
        case 5:
          return {
            percentage: 100,
            label: 'Strong',
            color: 'bg-green-600',
            textColor: 'text-green-700'
          };
        default:
          return {
            percentage: 0,
            label: '',
            color: 'bg-gray-300',
            textColor: 'text-gray-500'
          };
      }
    });

    const isFormValid = computed(() => {
      return form.value.name && 
             form.value.email && 
             form.value.password && 
             form.value.password_confirmation &&
             form.value.agreeToTerms &&
             !errors.value.name && 
             !errors.value.email && 
             !errors.value.password && 
             !errors.value.password_confirmation &&
             !errors.value.agreeToTerms;
    });

    const validateField = (field) => {
      switch (field) {
        case 'name':
          if (!form.value.name) {
            errors.value.name = 'Name is required';
          } else if (form.value.name.length < 2) {
            errors.value.name = 'Name must be at least 2 characters';
          } else if (form.value.name.length > 50) {
            errors.value.name = 'Name must be less than 50 characters';
          } else {
            delete errors.value.name;
          }
          break;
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
          } else if (form.value.password.length < 8) {
            errors.value.password = 'Password must be at least 8 characters';
          } else if (passwordStrength.value.percentage < 60) {
            errors.value.password = 'Password is too weak. Please choose a stronger password.';
          } else {
            delete errors.value.password;
          }
          break;
        case 'password_confirmation':
          if (!form.value.password_confirmation) {
            errors.value.password_confirmation = 'Please confirm your password';
          } else if (form.value.password !== form.value.password_confirmation) {
            errors.value.password_confirmation = 'Passwords do not match';
          } else {
            delete errors.value.password_confirmation;
          }
          break;
        case 'agreeToTerms':
          if (!form.value.agreeToTerms) {
            errors.value.agreeToTerms = 'You must agree to the Terms of Service and Privacy Policy';
          } else {
            delete errors.value.agreeToTerms;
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
      validateField('name');
      validateField('email');
      validateField('password');
      validateField('password_confirmation');
      validateField('agreeToTerms');
      return Object.keys(errors.value).length === 0;
    };

    const handleRegister = async () => {
      if (!validateForm()) {
        return;
      }

      loading.value = true;
      error.value = '';

      try {
        await authStore.register(form.value);
        
        // Show success message
        successMessage.value = 'Account created successfully! Welcome aboard!';
        showSuccessMessage.value = true;
        
        setTimeout(() => {
          showSuccessMessage.value = false;
        }, 3000);

        // Redirect to home
        router.push('/');
        
      } catch (err) {
        console.error('Registration error:', err);
        
        if (err.response?.status === 422) {
          // Validation errors from server
          const serverErrors = err.response.data.errors;
          if (serverErrors) {
            Object.keys(serverErrors).forEach(field => {
              errors.value[field] = serverErrors[field][0];
            });
          } else {
            error.value = err.response.data.message || 'Registration failed. Please check your information.';
          }
        } else if (err.response?.status === 409) {
          error.value = 'An account with this email already exists. Please try logging in instead.';
        } else if (err.response?.data?.message) {
          error.value = err.response.data.message;
        } else {
          error.value = 'Registration failed. Please check your connection and try again.';
        }
      } finally {
        loading.value = false;
      }
    };

    const registerWithGoogle = () => {
      // In a real app, this would integrate with Google OAuth
      error.value = 'Social registration is not implemented in this demo';
      setTimeout(() => {
        error.value = '';
      }, 3000);
    };

    const registerWithFacebook = () => {
      // In a real app, this would integrate with Facebook OAuth
      error.value = 'Social registration is not implemented in this demo';
      setTimeout(() => {
        error.value = '';
      }, 3000);
    };

    return {
      form,
      errors,
      error,
      loading,
      showPassword,
      showConfirmPassword,
      showTerms,
      showPrivacy,
      showSuccessMessage,
      successMessage,
      storeName,
      emailValid,
      passwordStrength,
      isFormValid,
      validateField,
      clearFieldError,
      handleRegister,
      registerWithGoogle,
      registerWithFacebook,
    };
  },
};
</script>

<style scoped>
/* Custom focus styles */
input:focus {
  box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
}

/* Button hover effects */
button:hover {
  transform: translateY(-1px);
  transition: all 0.2s ease-in-out;
}

/* Password strength animation */
.bg-gray-200 > div {
  transition: width 0.3s ease-in-out, background-color 0.3s ease-in-out;
}

/* Form validation styling */
.border-red-300 {
  animation: shake 0.5s ease-in-out;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  75% { transform: translateX(5px); }
}

/* Success indicators */
.text-green-600 {
  transition: color 0.2s ease-in-out;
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

/* Checkbox styling */
input[type="checkbox"]:checked {
  background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='m13.854 3.646-7.5 7.5a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6 10.293l7.146-7.147a.5.5 0 0 1 .708.708z'/%3e%3c/svg%3e");
}

/* Social button hover effects */
.grid button svg {
  transition: transform 0.2s ease-in-out;
}

.grid button:hover svg {
  transform: scale(1.1);
}

/* Terms and privacy links */
button[type="button"]:not([disabled]):hover {
  text-decoration: underline;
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