<!-- resources/js/components/pages/Cart.vue -->

<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
      <router-link
        to="/products"
        class="inline-flex items-center text-sm text-blue-600 hover:text-blue-500"
      >
        <ArrowLeftIcon class="w-4 h-4 mr-1" />
        Continue Shopping
      </router-link>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
    </div>

    <!-- Empty Cart -->
    <div v-else-if="cartItems.length === 0" class="text-center py-12">
      <ShoppingCartIcon class="mx-auto h-16 w-16 text-gray-400" />
      <h3 class="mt-4 text-lg font-medium text-gray-900">Your cart is empty</h3>
      <p class="mt-2 text-sm text-gray-500">
        Start shopping to add items to your cart.
      </p>
      <div class="mt-6">
        <router-link
          to="/products"
          class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-200"
        >
          <ShoppingBagIcon class="w-5 h-5 mr-2" />
          Start Shopping
        </router-link>
      </div>
    </div>

    <!-- Cart Content -->
    <div v-else class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
      <!-- Cart Items -->
      <div class="lg:col-span-7">
        <!-- Cart Header -->
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">
            Cart Items ({{ totalItems }})
          </h2>
          <button
            @click="clearCart"
            class="text-sm text-red-600 hover:text-red-500 font-medium"
          >
            Clear All
          </button>
        </div>

        <!-- Cart Items List -->
        <ul class="divide-y divide-gray-200 border border-gray-200 rounded-lg">
          <li
            v-for="item in cartItems"
            :key="item.id"
            class="p-4 sm:p-6 flex flex-col sm:flex-row"
          >
            <div class="flex-shrink-0 w-full sm:w-auto mb-4 sm:mb-0">
              <img
                :src="getProductImage(item.product)"
                :alt="item.product.name"
                class="w-full sm:w-24 h-48 sm:h-24 rounded-md object-cover object-center"
                @error="handleImageError"
              />
            </div>

            <div class="flex-1 sm:ml-6 flex flex-col">
              <div class="flex justify-between">
                <div class="flex-1 pr-4">
                  <h3 class="text-sm sm:text-base font-medium text-gray-900">
                    <router-link
                      :to="`/products/${item.product.id}`"
                      class="hover:text-gray-700 transition-colors duration-200"
                    >
                      {{ item.product.name }}
                    </router-link>
                  </h3>
                  
                  <div class="mt-1 flex flex-wrap items-center text-sm text-gray-500 space-x-4">
                    <span v-if="item.product.category">
                      {{ item.product.category.name }}
                    </span>
                    <span class="flex items-center">
                      SKU: <span class="font-mono ml-1">{{ item.product.sku }}</span>
                    </span>
                  </div>

                  <div class="mt-2 flex items-center">
                    <span class="text-lg font-medium text-gray-900">
                      ${{ parseFloat(item.product.price).toFixed(2) }}
                    </span>
                    <span class="ml-2 text-sm text-gray-500">each</span>
                  </div>

                  <!-- Stock Status -->
                  <div class="mt-2 flex items-center text-sm">
                    <CheckIcon v-if="item.product.stock_quantity >= item.quantity" class="flex-shrink-0 h-4 w-4 text-green-500 mr-1" />
                    <ExclamationTriangleIcon v-else class="flex-shrink-0 h-4 w-4 text-red-500 mr-1" />
                    <span :class="item.product.stock_quantity >= item.quantity ? 'text-green-600' : 'text-red-600'">
                      {{ getStockStatus(item) }}
                    </span>
                  </div>
                </div>

                <!-- Remove Button (Desktop) -->
                <div class="hidden sm:block">
                  <button
                    @click="removeItem(item.id)"
                    class="p-2 text-gray-400 hover:text-red-500 transition-colors duration-200"
                    title="Remove item"
                  >
                    <XMarkIcon class="h-5 w-5" />
                  </button>
                </div>
              </div>

              <!-- Quantity and Total -->
              <div class="mt-4 flex items-center justify-between">
                <div class="flex items-center">
                  <label class="block text-sm font-medium text-gray-700 mr-3">
                    Quantity:
                  </label>
                  <div class="flex items-center border border-gray-300 rounded-md">
                    <button
                      @click="updateQuantity(item.id, item.quantity - 1)"
                      :disabled="item.quantity <= 1 || updating.includes(item.id)"
                      class="p-2 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200"
                    >
                      <MinusIcon class="w-4 h-4" />
                    </button>
                    
                    <select
                      :value="item.quantity"
                      @change="updateQuantity(item.id, parseInt($event.target.value))"
                      :disabled="updating.includes(item.id)"
                      class="border-0 text-center w-16 focus:ring-0 disabled:bg-gray-100"
                    >
                      <option
                        v-for="n in Math.min(10, item.product.stock_quantity)"
                        :key="n"
                        :value="n"
                      >
                        {{ n }}
                      </option>
                    </select>
                    
                    <button
                      @click="updateQuantity(item.id, item.quantity + 1)"
                      :disabled="item.quantity >= Math.min(10, item.product.stock_quantity) || updating.includes(item.id)"
                      class="p-2 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200"
                    >
                      <PlusIcon class="w-4 h-4" />
                    </button>
                  </div>
                  
                  <!-- Loading indicator for this item -->
                  <div v-if="updating.includes(item.id)" class="ml-3">
                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                  </div>
                </div>

                <div class="flex items-center space-x-4">
                  <div class="text-right">
                    <p class="text-lg font-medium text-gray-900">
                      ${{ (parseFloat(item.product.price) * item.quantity).toFixed(2) }}
                    </p>
                    <p class="text-sm text-gray-500">
                      ({{ item.quantity }} × ${{ parseFloat(item.product.price).toFixed(2) }})
                    </p>
                  </div>

                  <!-- Remove Button (Mobile) -->
                  <button
                    @click="removeItem(item.id)"
                    class="sm:hidden p-2 text-gray-400 hover:text-red-500 transition-colors duration-200"
                    title="Remove item"
                  >
                    <XMarkIcon class="h-5 w-5" />
                  </button>
                </div>
              </div>

              <!-- Low Stock Warning -->
              <div
                v-if="item.product.stock_quantity < item.quantity"
                class="mt-3 p-3 bg-red-50 border border-red-200 rounded-md"
              >
                <div class="flex">
                  <ExclamationTriangleIcon class="h-5 w-5 text-red-400 mr-2" />
                  <div class="text-sm">
                    <p class="text-red-800 font-medium">Insufficient Stock</p>
                    <p class="text-red-700">
                      Only {{ item.product.stock_quantity }} available. 
                      <button
                        @click="updateQuantity(item.id, item.product.stock_quantity)"
                        class="underline hover:no-underline"
                      >
                        Update to available quantity
                      </button>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </li>
        </ul>

        <!-- Cart Actions -->
        <div class="mt-6 flex flex-col sm:flex-row sm:justify-between space-y-3 sm:space-y-0">
          <button
            @click="clearCart"
            class="inline-flex items-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 transition-colors duration-200"
          >
            <TrashIcon class="w-4 h-4 mr-2" />
            Clear Cart
          </button>
          
          <button
            @click="refreshCart"
            :disabled="refreshing"
            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 transition-colors duration-200"
          >
            <ArrowPathIcon :class="['w-4 h-4 mr-2', { 'animate-spin': refreshing }]" />
            {{ refreshing ? 'Refreshing...' : 'Refresh Cart' }}
          </button>
        </div>
      </div>

      <!-- Order Summary -->
      <div class="mt-16 bg-gray-50 rounded-lg px-4 py-6 sm:p-6 lg:p-8 lg:mt-0 lg:col-span-5 sticky top-8">
        <h2 class="text-lg font-medium text-gray-900 mb-6">Order Summary</h2>

        <!-- Summary Details -->
        <dl class="space-y-4">
          <div class="flex items-center justify-between">
            <dt class="text-sm text-gray-600">Subtotal ({{ totalItems }} items)</dt>
            <dd class="text-sm font-medium text-gray-900">
              ${{ cartTotal.toFixed(2) }}
            </dd>
          </div>
          
          <div class="flex items-center justify-between">
            <dt class="flex items-center text-sm text-gray-600">
              <span>Shipping</span>
              <InformationCircleIcon class="ml-1 h-4 w-4 text-gray-400" title="Free shipping on orders over $50" />
            </dt>
            <dd class="text-sm font-medium text-gray-900">
              {{ cartTotal >= 50 ? 'Free' : '$5.00' }}
            </dd>
          </div>
          
          <div class="flex items-center justify-between">
            <dt class="flex items-center text-sm text-gray-600">
              <span>Tax estimate</span>
              <InformationCircleIcon class="ml-1 h-4 w-4 text-gray-400" title="Tax calculated at checkout" />
            </dt>
            <dd class="text-sm font-medium text-gray-900">
              ${{ taxAmount.toFixed(2) }}
            </dd>
          </div>
          
          <!-- Discount if applicable -->
          <div v-if="discount > 0" class="flex items-center justify-between text-green-600">
            <dt class="text-sm">Discount</dt>
            <dd class="text-sm font-medium">-${{ discount.toFixed(2) }}</dd>
          </div>
          
          <div class="flex items-center justify-between border-t border-gray-200 pt-4">
            <dt class="text-base font-medium text-gray-900">Order total</dt>
            <dd class="text-base font-medium text-gray-900">
              ${{ orderTotal.toFixed(2) }}
            </dd>
          </div>
        </dl>

        <!-- Savings Notice -->
        <div v-if="cartTotal < 50" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
          <div class="flex">
            <InformationCircleIcon class="h-5 w-5 text-blue-400 mr-2" />
            <div class="text-sm text-blue-700">
              <p class="font-medium">Free shipping available!</p>
              <p>Add ${{ (50 - cartTotal).toFixed(2) }} more to qualify for free shipping.</p>
            </div>
          </div>
        </div>

        <!-- Checkout Button -->
        <div class="mt-6">
          <router-link
            to="/checkout"
            :class="[
              'w-full flex justify-center items-center px-4 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white transition-colors duration-200',
              hasStockIssues 
                ? 'bg-gray-400 cursor-not-allowed' 
                : 'bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500'
            ]"
            :disabled="hasStockIssues"
            @click="hasStockIssues && $event.preventDefault()"
          >
            <LockClosedIcon class="w-5 h-5 mr-2" />
            {{ hasStockIssues ? 'Resolve Stock Issues' : 'Proceed to Checkout' }}
          </router-link>
        </div>

        <!-- Security Notice -->
        <div class="mt-4 flex items-center justify-center text-sm text-gray-500">
          <ShieldCheckIcon class="w-4 h-4 mr-1" />
          <span>Secure checkout powered by SSL</span>
        </div>

        <!-- Payment Methods -->
        <div class="mt-6 text-center">
          <p class="text-xs text-gray-500 mb-2">We accept</p>
          <div class="flex justify-center space-x-2">
            <div class="w-8 h-5 bg-gray-200 rounded flex items-center justify-center text-xs font-bold">
              VISA
            </div>
            <div class="w-8 h-5 bg-gray-200 rounded flex items-center justify-center text-xs font-bold">
              MC
            </div>
            <div class="w-8 h-5 bg-gray-200 rounded flex items-center justify-center text-xs font-bold">
              AMEX
            </div>
            <div class="w-8 h-5 bg-gray-200 rounded flex items-center justify-center text-xs font-bold">
              PP
            </div>
          </div>
        </div>
      </div>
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

    <!-- Confirmation Modals -->
    <ConfirmationModal
      v-if="showClearConfirm"
      title="Clear Cart"
      message="Are you sure you want to remove all items from your cart? This action cannot be undone."
      confirm-text="Clear Cart"
      cancel-text="Cancel"
      type="danger"
      @confirm="confirmClearCart"
      @cancel="showClearConfirm = false"
    />

    <ConfirmationModal
      v-if="showRemoveConfirm"
      title="Remove Item"
      :message="`Are you sure you want to remove &quot;${itemToRemove?.product?.name}&quot; from your cart?`"
      confirm-text="Remove"
      cancel-text="Cancel"
      type="danger"
      @confirm="confirmRemoveItem"
      @cancel="cancelRemoveItem"
    />
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { 
  ShoppingCartIcon, 
  ShoppingBagIcon,
  XMarkIcon, 
  CheckIcon, 
  ExclamationTriangleIcon,
  MinusIcon,
  PlusIcon,
  TrashIcon,
  ArrowPathIcon,
  ArrowLeftIcon,
  InformationCircleIcon,
  LockClosedIcon,
  ShieldCheckIcon,
  XCircleIcon
} from '@heroicons/vue/24/outline';
import { useCartStore } from '../../stores/cart';
import ConfirmationModal from '../common/ConfirmationModal.vue';

export default {
  name: 'Cart',
  components: {
    ShoppingCartIcon,
    ShoppingBagIcon,
    XMarkIcon,
    CheckIcon,
    ExclamationTriangleIcon,
    MinusIcon,
    PlusIcon,
    TrashIcon,
    ArrowPathIcon,
    ArrowLeftIcon,
    InformationCircleIcon,
    LockClosedIcon,
    ShieldCheckIcon,
    XCircleIcon,
    ConfirmationModal,
  },
  setup() {
    const router = useRouter();
    const cartStore = useCartStore();

    const loading = ref(true);
    const updating = ref([]);
    const refreshing = ref(false);
    const showMessage = ref(false);
    const message = ref('');
    const messageType = ref('success');
    const showClearConfirm = ref(false);
    const showRemoveConfirm = ref(false);
    const itemToRemove = ref(null);

    // Tax rate (8%)
    const TAX_RATE = 0.08;
    const FREE_SHIPPING_THRESHOLD = 50;
    const SHIPPING_COST = 5;

    const cartItems = computed(() => cartStore.items);
    const cartTotal = computed(() => cartStore.total);
    
    const totalItems = computed(() => {
      return cartItems.value.reduce((total, item) => total + item.quantity, 0);
    });

    const shippingCost = computed(() => {
      return cartTotal.value >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST;
    });

    const taxAmount = computed(() => {
      return cartTotal.value * TAX_RATE;
    });

    const discount = computed(() => {
      // Example: 10% discount for orders over $100
      return cartTotal.value > 100 ? cartTotal.value * 0.1 : 0;
    });

    const orderTotal = computed(() => {
      return cartTotal.value + shippingCost.value + taxAmount.value - discount.value;
    });

    const hasStockIssues = computed(() => {
      return cartItems.value.some(item => item.product.stock_quantity < item.quantity);
    });

    const getProductImage = (product) => {
      if (product.images && product.images.length > 0) {
        return product.images[0];
      }
      return '/images/placeholder-product.jpg';
    };

    const handleImageError = (event) => {
      event.target.src = '/images/placeholder-product.jpg';
    };

    const getStockStatus = (item) => {
      if (item.product.stock_quantity >= item.quantity) {
        return item.product.stock_quantity > 10 ? 'In stock' : `${item.product.stock_quantity} available`;
      } else {
        return `Only ${item.product.stock_quantity} available`;
      }
    };

    const showNotification = (msg, type = 'success') => {
      message.value = msg;
      messageType.value = type;
      showMessage.value = true;
      
      setTimeout(() => {
        showMessage.value = false;
      }, 3000);
    };

    const updateQuantity = async (itemId, quantity) => {
      if (quantity < 1) return;
      
      updating.value.push(itemId);
      
      try {
        await cartStore.updateCartItem(itemId, quantity);
        showNotification('Cart updated successfully!');
      } catch (error) {
        console.error('Error updating cart:', error);
        showNotification(error.response?.data?.message || 'Failed to update cart', 'error');
      } finally {
        updating.value = updating.value.filter(id => id !== itemId);
      }
    };

    const removeItem = (itemId) => {
      const item = cartItems.value.find(item => item.id === itemId);
      itemToRemove.value = item;
      showRemoveConfirm.value = true;
    };

    const confirmRemoveItem = async () => {
      if (!itemToRemove.value) return;
      
      try {
        await cartStore.removeFromCart(itemToRemove.value.id);
        showNotification(`${itemToRemove.value.product.name} removed from cart`);
      } catch (error) {
        console.error('Error removing item:', error);
        showNotification('Failed to remove item', 'error');
      } finally {
        showRemoveConfirm.value = false;
        itemToRemove.value = null;
      }
    };

    const cancelRemoveItem = () => {
      showRemoveConfirm.value = false;
      itemToRemove.value = null;
    };

    const clearCart = () => {
      showClearConfirm.value = true;
    };

    const confirmClearCart = async () => {
      try {
        await cartStore.clearCart();
        showNotification('Cart cleared successfully!');
      } catch (error) {
        console.error('Error clearing cart:', error);
        showNotification('Failed to clear cart', 'error');
      } finally {
        showClearConfirm.value = false;
      }
    };

    const refreshCart = async () => {
      refreshing.value = true;
      try {
        await cartStore.fetchCart();
        showNotification('Cart refreshed!');
      } catch (error) {
        console.error('Error refreshing cart:', error);
        showNotification('Failed to refresh cart', 'error');
      } finally {
        refreshing.value = false;
      }
    };

    onMounted(async () => {
      loading.value = true;
      try {
        await cartStore.fetchCart();
      } catch (error) {
        console.error('Error fetching cart:', error);
        showNotification('Failed to load cart', 'error');
      } finally {
        loading.value = false;
      }
    });

    return {
      loading,
      updating,
      refreshing,
      showMessage,
      message,
      messageType,
      showClearConfirm,
      showRemoveConfirm,
      itemToRemove,
      cartItems,
      cartTotal,
      totalItems,
      shippingCost,
      taxAmount,
      discount,
      orderTotal,
      hasStockIssues,
      getProductImage,
      handleImageError,
      getStockStatus,
      updateQuantity,
      removeItem,
      confirmRemoveItem,
      cancelRemoveItem,
      clearCart,
      confirmClearCart,
      refreshCart,
    };
  },
};
</script>

<style scoped>
/* Custom scrollbar for better UX */
.lg\:col-span-7 {
  max-height: calc(100vh - 2rem);
  overflow-y: auto;
}

.lg\:col-span-7::-webkit-scrollbar {
  width: 6px;
}

.lg\:col-span-7::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.lg\:col-span-7::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.lg\:col-span-7::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Remove number input spinners */
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type="number"] {
  -moz-appearance: textfield;
}
</style>