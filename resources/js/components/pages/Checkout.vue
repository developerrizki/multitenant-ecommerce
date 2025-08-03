<!-- resources/js/components/pages/Checkout.vue -->

<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
        <p class="mt-2 text-sm text-gray-600">
          Complete your order securely and safely
        </p>
      </div>
      <router-link
        to="/cart"
        class="inline-flex items-center text-sm text-blue-600 hover:text-blue-500"
      >
        <ArrowLeftIcon class="w-4 h-4 mr-1" />
        Back to Cart
      </router-link>
    </div>

    <!-- Empty Cart Redirect -->
    <div v-if="!loading && cartItems.length === 0" class="text-center py-12">
      <ShoppingCartIcon class="mx-auto h-16 w-16 text-gray-400" />
      <h3 class="mt-4 text-lg font-medium text-gray-900">Your cart is empty</h3>
      <p class="mt-2 text-sm text-gray-500">
        Add some items to your cart before checkout.
      </p>
      <div class="mt-6">
        <router-link
          to="/products"
          class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700"
        >
          <ShoppingBagIcon class="w-5 h-5 mr-2" />
          Continue Shopping
        </router-link>
      </div>
    </div>

    <!-- Checkout Form -->
    <div v-else-if="!loading">
      <!-- Progress Steps -->
      <div class="mb-8">
        <nav aria-label="Progress">
          <ol class="flex items-center">
            <li
              v-for="(step, stepIdx) in steps"
              :key="step.name"
              :class="[
                stepIdx !== steps.length - 1 ? 'pr-8 sm:pr-20' : '',
                'relative'
              ]"
            >
              <div v-if="step.status === 'complete'" class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="h-0.5 w-full bg-blue-600"></div>
              </div>
              <div
                v-else-if="step.status === 'current'"
                class="absolute inset-0 flex items-center"
                aria-hidden="true"
              >
                <div class="h-0.5 w-full bg-gray-200"></div>
              </div>
              <div
                v-else
                class="absolute inset-0 flex items-center"
                aria-hidden="true"
              >
                <div class="h-0.5 w-full bg-gray-200"></div>
              </div>
              
              <button
                @click="goToStep(stepIdx)"
                :class="[
                  'relative w-8 h-8 flex items-center justify-center rounded-full',
                  step.status === 'complete'
                    ? 'bg-blue-600 hover:bg-blue-900'
                    : step.status === 'current'
                    ? 'border-2 border-blue-600 bg-white'
                    : 'border-2 border-gray-300 bg-white hover:border-gray-400'
                ]"
                :aria-current="step.status === 'current' ? 'step' : undefined"
              >
                <CheckIcon
                  v-if="step.status === 'complete'"
                  class="w-5 h-5 text-white"
                  aria-hidden="true"
                />
                <span
                  v-else-if="step.status === 'current'"
                  class="text-blue-600 font-medium text-sm"
                  aria-hidden="true"
                >
                  {{ stepIdx + 1 }}
                </span>
                <span
                  v-else
                  class="text-gray-500 font-medium text-sm"
                  aria-hidden="true"
                >
                  {{ stepIdx + 1 }}
                </span>
              </button>
              <span class="ml-4 text-sm font-medium text-gray-900">{{ step.name }}</span>
            </li>
          </ol>
        </nav>
      </div>

      <form @submit.prevent="handleSubmit" class="lg:grid lg:grid-cols-2 lg:gap-x-12">
        <!-- Left Column - Forms -->
        <div class="lg:col-span-1">
          <div class="space-y-8">
            <!-- Contact Information -->
            <div v-show="currentStep >= 0">
              <h2 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h2>
              <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                <div class="sm:col-span-2">
                  <label for="email" class="block text-sm font-medium text-gray-700">
                    Email address <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="email"
                    id="email"
                    v-model="form.email"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                      errors.email 
                        ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500'
                    ]"
                    placeholder="Enter your email address"
                  />
                  <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email }}</p>
                </div>

                <div>
                  <label for="firstName" class="block text-sm font-medium text-gray-700">
                    First name <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="firstName"
                    v-model="form.firstName"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 sm:text-sm',
                      errors.firstName 
                        ? 'border-red-300 focus:border-red-500 focus:ring-red-500' 
                        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500'
                    ]"
                    placeholder="First name"
                  />
                  <p v-if="errors.firstName" class="mt-1 text-sm text-red-600">{{ errors.firstName }}</p>
                </div>

                <div>
                  <label for="lastName" class="block text-sm font-medium text-gray-700">
                    Last name <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="lastName"
                    v-model="form.lastName"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm',
                      errors.lastName ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                    ]"
                    placeholder="Last name"
                  />
                  <p v-if="errors.lastName" class="mt-1 text-sm text-red-600">{{ errors.lastName }}</p>
                </div>

                <div>
                  <label for="phone" class="block text-sm font-medium text-gray-700">
                    Phone number
                  </label>
                  <input
                    type="tel"
                    id="phone"
                    v-model="form.phone"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    placeholder="(555) 123-4567"
                  />
                </div>
              </div>
            </div>

            <!-- Shipping Address -->
            <div v-show="currentStep >= 1">
              <h2 class="text-lg font-medium text-gray-900 mb-4">Shipping Address</h2>
              <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                <div class="sm:col-span-2">
                  <label for="address" class="block text-sm font-medium text-gray-700">
                    Street address <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="address"
                    v-model="form.shippingAddress.street"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm',
                      errors['shippingAddress.street'] ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                    ]"
                    placeholder="123 Main Street"
                  />
                  <p v-if="errors['shippingAddress.street']" class="mt-1 text-sm text-red-600">{{ errors['shippingAddress.street'] }}</p>
                </div>

                <div class="sm:col-span-2">
                  <label for="apartment" class="block text-sm font-medium text-gray-700">
                    Apartment, suite, etc. (optional)
                  </label>
                  <input
                    type="text"
                    id="apartment"
                    v-model="form.shippingAddress.apartment"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    placeholder="Apartment 2B"
                  />
                </div>

                <div>
                  <label for="city" class="block text-sm font-medium text-gray-700">
                    City <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="city"
                    v-model="form.shippingAddress.city"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm',
                      errors['shippingAddress.city'] ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                    ]"
                    placeholder="New York"
                  />
                  <p v-if="errors['shippingAddress.city']" class="mt-1 text-sm text-red-600">{{ errors['shippingAddress.city'] }}</p>
                </div>

                <div>
                  <label for="state" class="block text-sm font-medium text-gray-700">
                    State / Province <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="state"
                    v-model="form.shippingAddress.state"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm',
                      errors['shippingAddress.state'] ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                    ]"
                  >
                    <option value="">Select state</option>
                    <option v-for="state in states" :key="state.code" :value="state.code">
                      {{ state.name }}
                    </option>
                  </select>
                  <p v-if="errors['shippingAddress.state']" class="mt-1 text-sm text-red-600">{{ errors['shippingAddress.state'] }}</p>
                </div>

                <div>
                  <label for="zip" class="block text-sm font-medium text-gray-700">
                    ZIP / Postal code <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="zip"
                    v-model="form.shippingAddress.zip"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm',
                      errors['shippingAddress.zip'] ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                    ]"
                    placeholder="10001"
                  />
                  <p v-if="errors['shippingAddress.zip']" class="mt-1 text-sm text-red-600">{{ errors['shippingAddress.zip'] }}</p>
                </div>

                <div>
                  <label for="country" class="block text-sm font-medium text-gray-700">
                    Country <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="country"
                    v-model="form.shippingAddress.country"
                    required
                    :class="[
                      'appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm',
                      errors['shippingAddress.country'] ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''
                    ]"
                  >
                    <option value="">Select country</option>
                    <option v-for="country in countries" :key="country.code" :value="country.code">
                      {{ country.name }}
                    </option>
                  </select>
                  <p v-if="errors['shippingAddress.country']" class="mt-1 text-sm text-red-600">{{ errors['shippingAddress.country'] }}</p>
                </div>
              </div>

              <!-- Shipping Method -->
              <div class="mt-6">
                <h3 class="text-base font-medium text-gray-900 mb-4">Shipping Method</h3>
                <div class="space-y-3">
                  <div
                    v-for="method in shippingMethods"
                    :key="method.id"
                    class="relative"
                  >
                    <label :class="[
                      'flex items-center p-4 border rounded-lg cursor-pointer transition-colors duration-200',
                      form.shippingMethod === method.id
                        ? 'border-blue-500 bg-blue-50'
                        : 'border-gray-300 hover:border-gray-400'
                    ]">
                      <input
                        type="radio"
                        :value="method.id"
                        v-model="form.shippingMethod"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                      />
                      <div class="ml-3 flex-1">
                        <div class="flex justify-between">
                          <div>
                            <span class="block text-sm font-medium text-gray-900">{{ method.name }}</span>
                            <span class="block text-sm text-gray-500">{{ method.description }}</span>
                          </div>
                          <span class="text-sm font-medium text-gray-900">
                            {{ method.price === 0 ? 'Free' : `$${method.price.toFixed(2)}` }}
                          </span>
                        </div>
                      </div>
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <!-- Billing Address -->
            <div v-show="currentStep >= 2">
              <h2 class="text-lg font-medium text-gray-900 mb-4">Billing Address</h2>
              
              <div class="mb-4">
                <div class="flex items-center">
                  <input
                    id="sameAsShipping"
                    type="checkbox"
                    v-model="sameAsShipping"
                    @change="toggleBillingSameAsShipping"
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label for="sameAsShipping" class="ml-2 block text-sm text-gray-900">
                    Same as shipping address
                  </label>
                </div>
              </div>

              <div v-if="!sameAsShipping" class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                <div class="sm:col-span-2">
                  <label for="billingAddress" class="block text-sm font-medium text-gray-700">
                    Street address <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="billingAddress"
                    v-model="form.billingAddress.street"
                    :required="!sameAsShipping"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    placeholder="123 Main Street"
                  />
                </div>

                <div class="sm:col-span-2">
                  <label for="billingApartment" class="block text-sm font-medium text-gray-700">
                    Apartment, suite, etc. (optional)
                  </label>
                  <input
                    type="text"
                    id="billingApartment"
                    v-model="form.billingAddress.apartment"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    placeholder="Apartment 2B"
                  />
                </div>

                <div>
                  <label for="billingCity" class="block text-sm font-medium text-gray-700">
                    City <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="billingCity"
                    v-model="form.billingAddress.city"
                    :required="!sameAsShipping"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    placeholder="New York"
                  />
                </div>

                <div>
                  <label for="billingState" class="block text-sm font-medium text-gray-700">
                    State / Province <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="billingState"
                    v-model="form.billingAddress.state"
                    :required="!sameAsShipping"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                  >
                    <option value="">Select state</option>
                    <option v-for="state in states" :key="state.code" :value="state.code">
                      {{ state.name }}
                    </option>
                  </select>
                </div>

                <div>
                  <label for="billingZip" class="block text-sm font-medium text-gray-700">
                    ZIP / Postal code <span class="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="billingZip"
                    v-model="form.billingAddress.zip"
                    :required="!sameAsShipping"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    placeholder="10001"
                  />
                </div>

                <div>
                  <label for="billingCountry" class="block text-sm font-medium text-gray-700">
                    Country <span class="text-red-500">*</span>
                  </label>
                  <select
                    id="billingCountry"
                    v-model="form.billingAddress.country"
                    :required="!sameAsShipping"
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                  >
                    <option value="">Select country</option>
                    <option v-for="country in countries" :key="country.code" :value="country.code">
                      {{ country.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Payment Information -->
            <div v-show="currentStep >= 3">
              <h2 class="text-lg font-medium text-gray-900 mb-4">Payment Information</h2>
              
              <!-- Demo Notice -->
              <div class="mb-6 bg-blue-50 border border-blue-200 rounded-md p-4">
                <div class="flex">
                  <InformationCircleIcon class="h-5 w-5 text-blue-400 mr-2" />
                  <div class="text-sm text-blue-700">
                    <h3 class="font-medium">Demo Mode</h3>
                    <p class="mt-1">This is a demo checkout. No real payment will be processed. You can use any test card information.</p>
                  </div>
                </div>
              </div>

              <!-- Payment Methods -->
              <div class="space-y-4">
                <div>
                  <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer">
                    <input
                      type="radio"
                      value="card"
                      v-model="form.paymentMethod"
                      class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                      checked
                    />
                    <div class="ml-3 flex-1">
                      <span class="block text-sm font-medium text-gray-900">Credit / Debit Card</span>
                      <div class="flex space-x-2 mt-1">
                        <div class="w-8 h-5 bg-gray-200 rounded text-xs flex items-center justify-center font-bold">VISA</div>
                        <div class="w-8 h-5 bg-gray-200 rounded text-xs flex items-center justify-center font-bold">MC</div>
                        <div class="w-8 h-5 bg-gray-200 rounded text-xs flex items-center justify-center font-bold">AMEX</div>
                      </div>
                    </div>
                  </label>
                </div>

                <!-- Card Details -->
                <div v-if="form.paymentMethod === 'card'" class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4 p-4 border border-gray-200 rounded-lg bg-gray-50">
                  <div class="sm:col-span-2">
                    <label for="cardNumber" class="block text-sm font-medium text-gray-700">
                      Card number <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      id="cardNumber"
                      v-model="form.cardNumber"
                      placeholder="1234 5678 9012 3456"
                      maxlength="19"
                      @input="formatCardNumber"
                      class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    />
                  </div>

                  <div>
                    <label for="expiryDate" class="block text-sm font-medium text-gray-700">
                      Expiry date <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      id="expiryDate"
                      v-model="form.expiryDate"
                      placeholder="MM/YY"
                      maxlength="5"
                      @input="formatExpiryDate"
                      class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    />
                  </div>

                  <div>
                    <label for="cvv" class="block text-sm font-medium text-gray-700">
                      CVV <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      id="cvv"
                      v-model="form.cvv"
                      placeholder="123"
                      maxlength="4"
                      class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    />
                  </div>

                  <div class="sm:col-span-2">
                    <label for="cardName" class="block text-sm font-medium text-gray-700">
                      Name on card <span class="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      id="cardName"
                      v-model="form.cardName"
                      placeholder="John Doe"
                      class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    />
                  </div>
                </div>

                <!-- Alternative Payment Methods -->
                <div>
                  <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer opacity-50">
                    <input
                      type="radio"
                      value="paypal"
                      v-model="form.paymentMethod"
                      disabled
                      class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                    />
                    <div class="ml-3 flex-1">
                      <span class="block text-sm font-medium text-gray-900">PayPal</span>
                      <span class="block text-xs text-gray-500">Coming soon</span>
                    </div>
                  </label>
                </div>
              </div>
            </div>

            <!-- Step Navigation -->
            <div class="flex justify-between pt-6 border-t border-gray-200">
              <button
                v-if="currentStep > 0"
                type="button"
                @click="previousStep"
                class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <ChevronLeftIcon class="w-4 h-4 mr-1" />
                Previous
              </button>
              <div v-else></div>

              <button
                v-if="currentStep < steps.length - 1"
                type="button"
                @click="nextStep"
                :disabled="!canProceed"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Next
                <ChevronRightIcon class="w-4 h-4 ml-1" />
              </button>

              <button
                v-else
                type="submit"
                :disabled="submitting || !canProceed"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="submitting" class="flex items-center">
                  <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                  Processing...
                </span>
                <span v-else class="flex items-center">
                  <LockClosedIcon class="w-5 h-5 mr-2" />
                  Place Order
                </span>
              </button>
            </div>
          </div>
        </div>

        <!-- Right Column - Order Summary -->
        <div class="mt-10 lg:mt-0 lg:col-span-1">
          <div class="bg-gray-50 rounded-lg px-4 py-6 sm:p-6 lg:p-8 sticky top-8">
            <h2 class="text-lg font-medium text-gray-900 mb-6">Order Summary</h2>

            <!-- Cart Items -->
            <div class="flow-root">
              <ul class="divide-y divide-gray-200 mb-6">
                <li
                  v-for="item in cartItems"
                  :key="item.id"
                  class="py-4 flex"
                >
                  <div class="flex-shrink-0">
                    <img
                      :src="getProductImage(item.product)"
                      :alt="item.product.name"
                      class="w-16 h-16 rounded-md object-cover object-center"
                    />
                  </div>
                  <div class="ml-4 flex-1">
                    <div class="flex justify-between">
                      <div>
                        <h3 class="text-sm font-medium text-gray-900">{{ item.product.name }}</h3>
                        <p class="text-sm text-gray-500">Qty {{ item.quantity }}</p>
                      </div>
                      <p class="text-sm font-medium text-gray-900">
                        ${{ (parseFloat(item.product.price) * item.quantity).toFixed(2) }}
                      </p>
                    </div>
                  </div>
                </li>
              </ul>
            </div>

            <!-- Order Totals -->
            <dl class="space-y-4">
              <div class="flex items-center justify-between">
                <dt class="text-sm text-gray-600">Subtotal</dt>
                <dd class="text-sm font-medium text-gray-900">${{ cartTotal.toFixed(2) }}</dd>
              </div>
              
              <div class="flex items-center justify-between">
                <dt class="text-sm text-gray-600">Shipping</dt>
                <dd class="text-sm font-medium text-gray-900">
                  {{ selectedShippingMethod?.price === 0 ? 'Free' : `${selectedShippingMethod?.price?.toFixed(2) || '0.00'}` }}
                </dd>
              </div>
              
              <div class="flex items-center justify-between">
                <dt class="text-sm text-gray-600">Tax</dt>
                <dd class="text-sm font-medium text-gray-900">${{ taxAmount.toFixed(2) }}</dd>
              </div>
              
              <div v-if="discount > 0" class="flex items-center justify-between text-green-600">
                <dt class="text-sm">Discount</dt>
                <dd class="text-sm font-medium">-${{ discount.toFixed(2) }}</dd>
              </div>
              
              <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                <dt class="text-base font-medium text-gray-900">Total</dt>
                <dd class="text-base font-medium text-gray-900">${{ orderTotal.toFixed(2) }}</dd>
              </div>
            </dl>

            <!-- Promo Code -->
            <div class="mt-6 border-t border-gray-200 pt-6">
              <div class="flex space-x-2">
                <input
                  v-model="promoCode"
                  type="text"
                  placeholder="Promo code"
                  class="flex-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                />
                <button
                  @click="applyPromoCode"
                  :disabled="!promoCode || applyingPromo"
                  class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                >
                  {{ applyingPromo ? 'Applying...' : 'Apply' }}
                </button>
              </div>
              <p v-if="promoMessage" :class="[
                'mt-2 text-sm',
                promoMessage.type === 'success' ? 'text-green-600' : 'text-red-600'
              ]">
                {{ promoMessage.text }}
              </p>
            </div>

            <!-- Security Notice -->
            <div class="mt-6 flex items-center justify-center text-sm text-gray-500 border-t border-gray-200 pt-6">
              <ShieldCheckIcon class="w-4 h-4 mr-1" />
              <span>Secure checkout with SSL encryption</span>
            </div>

            <!-- Trust Badges -->
            <div class="mt-4">
              <p class="text-xs text-gray-500 text-center mb-2">Protected by</p>
              <div class="flex justify-center space-x-4">
                <div class="text-xs bg-gray-200 px-2 py-1 rounded">256-bit SSL</div>
                <div class="text-xs bg-gray-200 px-2 py-1 rounded">McAfee Secure</div>
                <div class="text-xs bg-gray-200 px-2 py-1 rounded">Norton Secured</div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Loading State -->
    <div v-else class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
    </div>

    <!-- Success/Error Messages -->
    <Transition
      enter-active-class="transition ease-out duration-300"
      enter-from-class="opacity-0 translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-2"
    >
      <div
        v-if="showMessage"
        :class="[
          'fixed bottom-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 max-w-sm',
          messageType === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        ]"
      >
        <div class="flex items-center">
          <CheckIcon v-if="messageType === 'success'" class="w-5 h-5 mr-2" />
          <XCircleIcon v-else class="w-5 h-5 mr-2" />
          <span>{{ message }}</span>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import { 
  ArrowLeftIcon,
  ShoppingCartIcon,
  ShoppingBagIcon,
  CheckIcon,
  ChevronLeftIcon,
  ChevronRightIcon,
  InformationCircleIcon,
  LockClosedIcon,
  ShieldCheckIcon,
  XCircleIcon
} from '@heroicons/vue/24/outline';
import { useCartStore } from '../../stores/cart';
import { useAuthStore } from '../../stores/auth';
import axios from 'axios';

export default {
  name: 'Checkout',
  components: {
    ArrowLeftIcon,
    ShoppingCartIcon,
    ShoppingBagIcon,
    CheckIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    InformationCircleIcon,
    LockClosedIcon,
    ShieldCheckIcon,
    XCircleIcon,
  },
  setup() {
    const router = useRouter();
    const cartStore = useCartStore();
    const authStore = useAuthStore();

    const loading = ref(true);
    const submitting = ref(false);
    const currentStep = ref(0);
    const sameAsShipping = ref(true);
    const showMessage = ref(false);
    const message = ref('');
    const messageType = ref('success');
    const promoCode = ref('');
    const applyingPromo = ref(false);
    const promoMessage = ref(null);
    const errors = ref({});

    const steps = ref([
      { name: 'Contact', status: 'current' },
      { name: 'Shipping', status: 'upcoming' },
      { name: 'Billing', status: 'upcoming' },
      { name: 'Payment', status: 'upcoming' },
    ]);

    const form = ref({
      email: authStore.user?.email || '',
      firstName: '',
      lastName: '',
      phone: '',
      shippingAddress: {
        street: '',
        apartment: '',
        city: '',
        state: '',
        zip: '',
        country: '',
      },
      billingAddress: {
        street: '',
        apartment: '',
        city: '',
        state: '',
        zip: '',
        country: '',
      },
      shippingMethod: 'standard',
      paymentMethod: 'card',
      cardNumber: '',
      expiryDate: '',
      cvv: '',
      cardName: '',
    });

    const shippingMethods = ref([
      {
        id: 'standard',
        name: 'Standard Shipping',
        description: '5-7 business days',
        price: 5.00,
      },
      {
        id: 'express',
        name: 'Express Shipping',
        description: '2-3 business days',
        price: 15.00,
      },
      {
        id: 'overnight',
        name: 'Overnight Shipping',
        description: 'Next business day',
        price: 25.00,
      },
      {
        id: 'free',
        name: 'Free Shipping',
        description: '7-10 business days (orders over $50)',
        price: 0.00,
      },
    ]);

    const countries = ref([
      { code: 'US', name: 'United States' },
      { code: 'CA', name: 'Canada' },
      { code: 'MX', name: 'Mexico' },
      { code: 'ID', name: 'Indonesia' },
      { code: 'GB', name: 'United Kingdom' },
      { code: 'FR', name: 'France' },
      { code: 'DE', name: 'Germany' },
      { code: 'IT', name: 'Italy' },
      { code: 'ES', name: 'Spain' },
      { code: 'AU', name: 'Australia' },
      { code: 'JP', name: 'Japan' },
      { code: 'SG', name: 'Singapore' },
    ]);

    const states = ref([
      { code: 'AL', name: 'Alabama' },
      { code: 'AK', name: 'Alaska' },
      { code: 'AZ', name: 'Arizona' },
      { code: 'AR', name: 'Arkansas' },
      { code: 'CA', name: 'California' },
      { code: 'CO', name: 'Colorado' },
      { code: 'CT', name: 'Connecticut' },
      { code: 'DE', name: 'Delaware' },
      { code: 'FL', name: 'Florida' },
      { code: 'GA', name: 'Georgia' },
      { code: 'HI', name: 'Hawaii' },
      { code: 'ID', name: 'Idaho' },
      { code: 'IL', name: 'Illinois' },
      { code: 'IN', name: 'Indiana' },
      { code: 'IA', name: 'Iowa' },
      { code: 'KS', name: 'Kansas' },
      { code: 'KY', name: 'Kentucky' },
      { code: 'LA', name: 'Louisiana' },
      { code: 'ME', name: 'Maine' },
      { code: 'MD', name: 'Maryland' },
      { code: 'MA', name: 'Massachusetts' },
      { code: 'MI', name: 'Michigan' },
      { code: 'MN', name: 'Minnesota' },
      { code: 'MS', name: 'Mississippi' },
      { code: 'MO', name: 'Missouri' },
      { code: 'MT', name: 'Montana' },
      { code: 'NE', name: 'Nebraska' },
      { code: 'NV', name: 'Nevada' },
      { code: 'NH', name: 'New Hampshire' },
      { code: 'NJ', name: 'New Jersey' },
      { code: 'NM', name: 'New Mexico' },
      { code: 'NY', name: 'New York' },
      { code: 'NC', name: 'North Carolina' },
      { code: 'ND', name: 'North Dakota' },
      { code: 'OH', name: 'Ohio' },
      { code: 'OK', name: 'Oklahoma' },
      { code: 'OR', name: 'Oregon' },
      { code: 'PA', name: 'Pennsylvania' },
      { code: 'RI', name: 'Rhode Island' },
      { code: 'SC', name: 'South Carolina' },
      { code: 'SD', name: 'South Dakota' },
      { code: 'TN', name: 'Tennessee' },
      { code: 'TX', name: 'Texas' },
      { code: 'UT', name: 'Utah' },
      { code: 'VT', name: 'Vermont' },
      { code: 'VA', name: 'Virginia' },
      { code: 'WA', name: 'Washington' },
      { code: 'WV', name: 'West Virginia' },
      { code: 'WI', name: 'Wisconsin' },
      { code: 'WY', name: 'Wyoming' },
    ]);

    // Tax rate (8%)
    const TAX_RATE = 0.08;
    const discount = ref(0);

    const cartItems = computed(() => cartStore.items);
    const cartTotal = computed(() => cartStore.total);

    const selectedShippingMethod = computed(() => {
      return shippingMethods.value.find(method => method.id === form.value.shippingMethod);
    });

    const shippingCost = computed(() => {
      if (form.value.shippingMethod === 'free' && cartTotal.value >= 50) {
        return 0;
      }
      return selectedShippingMethod.value?.price || 0;
    });

    const taxAmount = computed(() => {
      return cartTotal.value * TAX_RATE;
    });

    const orderTotal = computed(() => {
      return cartTotal.value + shippingCost.value + taxAmount.value - discount.value;
    });

    const canProceed = computed(() => {
      switch (currentStep.value) {
        case 0: // Contact
          return form.value.email && form.value.firstName && form.value.lastName;
        case 1: // Shipping
          return form.value.shippingAddress.street && 
                 form.value.shippingAddress.city && 
                 form.value.shippingAddress.state && 
                 form.value.shippingAddress.zip && 
                 form.value.shippingAddress.country &&
                 form.value.shippingMethod;
        case 2: // Billing
          return sameAsShipping.value || 
                 (form.value.billingAddress.street && 
                  form.value.billingAddress.city && 
                  form.value.billingAddress.state && 
                  form.value.billingAddress.zip && 
                  form.value.billingAddress.country);
        case 3: // Payment
          return form.value.paymentMethod === 'card' ? 
                 (form.value.cardNumber && form.value.expiryDate && form.value.cvv && form.value.cardName) :
                 true;
        default:
          return false;
      }
    });

    const getProductImage = (product) => {
      if (product.images && product.images.length > 0) {
        return product.images[0];
      }
      return '/images/placeholder-product.jpg';
    };

    const updateSteps = () => {
      steps.value.forEach((step, index) => {
        if (index < currentStep.value) {
          step.status = 'complete';
        } else if (index === currentStep.value) {
          step.status = 'current';
        } else {
          step.status = 'upcoming';
        }
      });
    };

    const goToStep = (stepIndex) => {
      if (stepIndex <= currentStep.value || canProceed.value) {
        currentStep.value = stepIndex;
        updateSteps();
      }
    };

    const nextStep = () => {
      if (canProceed.value && currentStep.value < steps.value.length - 1) {
        currentStep.value++;
        updateSteps();
        clearErrors();
      } else {
        validateCurrentStep();
      }
    };

    const previousStep = () => {
      if (currentStep.value > 0) {
        currentStep.value--;
        updateSteps();
        clearErrors();
      }
    };

    const validateCurrentStep = () => {
      errors.value = {};
      let hasErrors = false;

      switch (currentStep.value) {
        case 0: // Contact
          if (!form.value.email) {
            errors.value.email = 'Email is required';
            hasErrors = true;
          } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
            errors.value.email = 'Please enter a valid email';
            hasErrors = true;
          }
          if (!form.value.firstName) {
            errors.value.firstName = 'First name is required';
            hasErrors = true;
          }
          if (!form.value.lastName) {
            errors.value.lastName = 'Last name is required';
            hasErrors = true;
          }
          break;
        case 1: // Shipping
          if (!form.value.shippingAddress.street) {
            errors.value['shippingAddress.street'] = 'Street address is required';
            hasErrors = true;
          }
          if (!form.value.shippingAddress.city) {
            errors.value['shippingAddress.city'] = 'City is required';
            hasErrors = true;
          }
          if (!form.value.shippingAddress.state) {
            errors.value['shippingAddress.state'] = 'State is required';
            hasErrors = true;
          }
          if (!form.value.shippingAddress.zip) {
            errors.value['shippingAddress.zip'] = 'ZIP code is required';
            hasErrors = true;
          }
          if (!form.value.shippingAddress.country) {
            errors.value['shippingAddress.country'] = 'Country is required';
            hasErrors = true;
          }
          break;
      }

      return !hasErrors;
    };

    const clearErrors = () => {
      errors.value = {};
    };

    const toggleBillingSameAsShipping = () => {
      if (sameAsShipping.value) {
        form.value.billingAddress = { ...form.value.shippingAddress };
      }
    };

    const formatCardNumber = (event) => {
      let value = event.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
      const matches = value.match(/\d{4,16}/g);
      const match = matches && matches[0] || '';
      const parts = [];

      for (let i = 0, len = match.length; i < len; i += 4) {
        parts.push(match.substring(i, i + 4));
      }

      if (parts.length) {
        form.value.cardNumber = parts.join(' ');
      } else {
        form.value.cardNumber = value;
      }
    };

    const formatExpiryDate = (event) => {
      let value = event.target.value.replace(/\D/g, '');
      if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
      }
      form.value.expiryDate = value;
    };

    const applyPromoCode = async () => {
      if (!promoCode.value.trim()) return;

      applyingPromo.value = true;
      promoMessage.value = null;

      try {
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1000));

        // Demo promo codes
        const promoCodes = {
          'SAVE10': { discount: 0.10, type: 'percentage' },
          'WELCOME20': { discount: 0.20, type: 'percentage' },
          'SAVE5': { discount: 5, type: 'fixed' },
        };

        const promo = promoCodes[promoCode.value.toUpperCase()];
        
        if (promo) {
          if (promo.type === 'percentage') {
            discount.value = cartTotal.value * promo.discount;
          } else {
            discount.value = promo.discount;
          }
          
          promoMessage.value = {
            type: 'success',
            text: `Promo code applied! You saved ${discount.value.toFixed(2)}`
          };
        } else {
          promoMessage.value = {
            type: 'error',
            text: 'Invalid promo code'
          };
        }
      } catch (error) {
        promoMessage.value = {
          type: 'error',
          text: 'Failed to apply promo code'
        };
      } finally {
        applyingPromo.value = false;
      }
    };

    const showNotification = (msg, type = 'success') => {
      message.value = msg;
      messageType.value = type;
      showMessage.value = true;
      
      setTimeout(() => {
        showMessage.value = false;
      }, 5000);
    };

    const handleSubmit = async () => {
      if (!validateCurrentStep() || !canProceed.value) {
        showNotification('Please complete all required fields', 'error');
        return;
      }

      submitting.value = true;

      try {
        const orderData = {
          shipping_address: form.value.shippingAddress,
          billing_address: sameAsShipping.value ? form.value.shippingAddress : form.value.billingAddress,
          shipping_method: form.value.shippingMethod,
          payment_method: form.value.paymentMethod,
          promo_code: promoCode.value || null,
          contact_info: {
            email: form.value.email,
            firstName: form.value.firstName,
            lastName: form.value.lastName,
            phone: form.value.phone,
          },
        };

        const response = await axios.post('/api/orders', orderData);
        
        // Clear cart after successful order
        await cartStore.clearCart();
        
        // Redirect to order confirmation
        router.push(`/orders/${response.data.id}`);
        
        showNotification('Order placed successfully!');
      } catch (error) {
        console.error('Error placing order:', error);
        showNotification(
          error.response?.data?.message || 'Failed to place order. Please try again.',
          'error'
        );
      } finally {
        submitting.value = false;
      }
    };

    // Watch for shipping method changes to update free shipping eligibility
    watch(() => form.value.shippingMethod, (newMethod) => {
      if (newMethod === 'free' && cartTotal.value < 50) {
        form.value.shippingMethod = 'standard';
        showNotification('Free shipping requires a minimum order of $50', 'error');
      }
    });

    // Watch for cart total changes to enable/disable free shipping
    watch(() => cartTotal.value, (newTotal) => {
      const freeShippingMethod = shippingMethods.value.find(m => m.id === 'free');
      if (freeShippingMethod) {
        freeShippingMethod.description = newTotal >= 50 
          ? '7-10 business days (orders over $50)' 
          : '7-10 business days (requires $50 minimum)';
      }
    });

    onMounted(async () => {
      loading.value = true;
      try {
        await cartStore.fetchCart();
        updateSteps();
      } catch (error) {
        console.error('Error loading checkout:', error);
        showNotification('Failed to load checkout', 'error');
      } finally {
        loading.value = false;
      }
    });

    return {
      loading,
      submitting,
      currentStep,
      sameAsShipping,
      showMessage,
      message,
      messageType,
      promoCode,
      applyingPromo,
      promoMessage,
      errors,
      steps,
      form,
      shippingMethods,
      countries,
      states,
      cartItems,
      cartTotal,
      selectedShippingMethod,
      shippingCost,
      taxAmount,
      discount,
      orderTotal,
      canProceed,
      getProductImage,
      goToStep,
      nextStep,
      previousStep,
      toggleBillingSameAsShipping,
      formatCardNumber,
      formatExpiryDate,
      applyPromoCode,
      handleSubmit,
    };
  },
};
</script>

<style scoped>
/* Custom focus styles */
input:focus,
select:focus {
  outline: none;
}

/* Progress step animations */
.relative button {
  transition: all 0.2s ease-in-out;
}

/* Card input formatting */
input[type="text"]::placeholder {
  color: #9CA3AF;
}

/* Smooth transitions for step changes */
.space-y-8 > div {
  transition: opacity 0.3s ease-in-out;
}

/* Loading spinner animation */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>