<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-200">
    <div class="aspect-w-1 aspect-h-1">
      <img
        :src="productImage"
        :alt="product.name"
        class="w-full h-48 object-cover"
      />
    </div>
    
    <div class="p-4">
      <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ product.name }}</h3>
      <p class="text-gray-600 text-sm mb-2 line-clamp-2">{{ product.description }}</p>
      <p class="text-sm text-gray-500 mb-3">{{ product.category?.name }}</p>
      
      <div class="flex items-center justify-between">
        <span class="text-xl font-bold text-gray-900">${{ product.price }}</span>
        <span
          v-if="product.stock_quantity <= 5"
          class="text-sm text-red-600"
        >
          Only {{ product.stock_quantity }} left
        </span>
      </div>
      
      <div class="mt-4 flex space-x-2">
        <router-link
          :to="{ name: 'product-detail', params: { id: product.id } }"
          class="flex-1 bg-gray-100 text-gray-800 hover:bg-gray-200 px-4 py-2 rounded-md text-center text-sm font-medium transition-colors duration-200"
        >
          View Details
        </router-link>
        
        <button
          v-if="authStore.isAuthenticated"
          @click="addToCart"
          :disabled="product.stock_quantity === 0"
          class="flex-1 bg-blue-600 text-white hover:bg-blue-700 disabled:bg-gray-400 px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200"
        >
          {{ product.stock_quantity === 0 ? 'Out of Stock' : 'Add to Cart' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue';
import { useAuthStore } from '../../stores/auth';
import { useCartStore } from '../../stores/cart';

export default {
  name: 'ProductCard',
  props: {
    product: {
      type: Object,
      required: true,
    },
  },
  setup(props) {
    const authStore = useAuthStore();
    const cartStore = useCartStore();

    const productImage = computed(() => {
      if (props.product.images && props.product.images.length > 0) {
        return props.product.images[0];
      }
      return '/images/placeholder-product.jpg';
    });

    const addToCart = async () => {
      try {
        await cartStore.addToCart(props.product.id, 1);
        // You could add a toast notification here
      } catch (error) {
        console.error('Error adding to cart:', error);
        // Handle error (show toast, etc.)
      }
    };

    return {
      authStore,
      productImage,
      addToCart,
    };
  },
};
</script>