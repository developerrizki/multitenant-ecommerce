<template>
  <div v-if="loading" class="flex justify-center py-12">
    <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
  </div>

  <div v-else-if="product" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <router-link 
            to="/" 
            class="text-gray-700 hover:text-gray-900 inline-flex items-center"
          >
            <HomeIcon class="w-4 h-4 mr-2" />
            Home
          </router-link>
        </li>
        <li>
          <div class="flex items-center">
            <ChevronRightIcon class="w-4 h-4 text-gray-400" />
            <router-link 
              to="/products" 
              class="ml-1 text-gray-700 hover:text-gray-900 md:ml-2"
            >
              Products
            </router-link>
          </div>
        </li>
        <li v-if="product.category">
          <div class="flex items-center">
            <ChevronRightIcon class="w-4 h-4 text-gray-400" />
            <router-link 
              :to="`/products?category=${product.category.id}`"
              class="ml-1 text-gray-700 hover:text-gray-900 md:ml-2"
            >
              {{ product.category.name }}
            </router-link>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <ChevronRightIcon class="w-4 h-4 text-gray-400" />
            <span class="ml-1 text-gray-500 md:ml-2 truncate max-w-xs">
              {{ product.name }}
            </span>
          </div>
        </li>
      </ol>
    </nav>

    <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
      <!-- Image Gallery -->
      <div class="flex flex-col-reverse">
        <!-- Image Thumbnails -->
        <div 
          v-if="productImages.length > 1" 
          class="hidden mt-6 w-full max-w-2xl mx-auto sm:block lg:max-w-none"
        >
          <div class="grid grid-cols-4 gap-6">
            <button
              v-for="(image, index) in productImages"
              :key="index"
              @click="selectedImageIndex = index"
              :class="[
                'relative h-24 bg-white rounded-md flex items-center justify-center text-sm font-medium uppercase text-gray-900 cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring focus:ring-offset-4 focus:ring-blue-500 transition-all duration-200',
                selectedImageIndex === index 
                  ? 'ring-2 ring-blue-500 shadow-md' 
                  : 'ring-1 ring-gray-300'
              ]"
            >
              <img
                :src="image"
                :alt="`Product image ${index + 1}`"
                class="w-full h-full object-cover rounded-md"
                @error="handleImageError"
              />
            </button>
          </div>
        </div>

        <!-- Main Image -->
        <div class="w-full aspect-w-1 aspect-h-1 relative">
          <img
            :src="selectedImage"
            :alt="product.name"
            class="w-full h-96 object-cover object-center sm:rounded-lg cursor-zoom-in"
            @click="openImageModal"
            @error="handleImageError"
          />
          
          <!-- Image Navigation Arrows -->
          <div v-if="productImages.length > 1" class="absolute inset-0 flex items-center justify-between p-4">
            <button
              @click="previousImage"
              class="p-2 rounded-full bg-white bg-opacity-80 hover:bg-opacity-100 transition-all duration-200 shadow-md"
            >
              <ChevronLeftIcon class="w-5 h-5 text-gray-600" />
            </button>
            <button
              @click="nextImage"
              class="p-2 rounded-full bg-white bg-opacity-80 hover:bg-opacity-100 transition-all duration-200 shadow-md"
            >
              <ChevronRightIcon class="w-5 h-5 text-gray-600" />
            </button>
          </div>

          <!-- Image Counter -->
          <div 
            v-if="productImages.length > 1"
            class="absolute bottom-4 right-4 px-3 py-1 bg-black bg-opacity-70 text-white text-sm rounded-full"
          >
            {{ selectedImageIndex + 1 }} / {{ productImages.length }}
          </div>
        </div>
      </div>

      <!-- Product Info -->
      <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">
          {{ product.name }}
        </h1>

        <!-- Price -->
        <div class="mt-3">
          <h2 class="sr-only">Product information</h2>
          <p class="text-3xl text-gray-900 font-bold">
            ${{ parseFloat(product.price).toFixed(2) }}
          </p>
        </div>

        <!-- Rating (Mock) -->
        <div class="mt-3 flex items-center">
          <div class="flex items-center">
            <StarIcon
              v-for="rating in [0, 1, 2, 3, 4]"
              :key="rating"
              :class="[
                mockRating > rating ? 'text-yellow-400' : 'text-gray-200',
                'h-5 w-5 flex-shrink-0'
              ]"
              :aria-hidden="true"
            />
          </div>
          <p class="sr-only">{{ mockRating }} out of 5 stars</p>
          <span class="ml-2 text-sm text-gray-600">({{ mockReviewCount }} reviews)</span>
        </div>

        <!-- Category -->
        <div v-if="product.category" class="mt-4">
          <router-link 
            :to="`/products?category=${product.category.id}`"
            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors duration-200"
          >
            <TagIcon class="w-4 h-4 mr-1" />
            {{ product.category.name }}
          </router-link>
        </div>

        <!-- Stock Status -->
        <div class="mt-6">
          <div v-if="product.stock_quantity > 0" class="flex items-center">
            <CheckCircleIcon class="flex-shrink-0 w-5 h-5 text-green-500" />
            <span class="ml-2 text-sm text-gray-600">
              {{ getStockMessage(product.stock_quantity) }}
            </span>
          </div>
          <div v-else class="flex items-center">
            <XCircleIcon class="flex-shrink-0 w-5 h-5 text-red-500" />
            <span class="ml-2 text-sm text-gray-600">Out of stock</span>
          </div>
        </div>

        <!-- Description -->
        <div class="mt-6">
          <h3 class="text-sm font-medium text-gray-900">Description</h3>
          <div class="mt-2 prose prose-sm text-gray-600">
            <p>{{ product.description || 'No description available.' }}</p>
          </div>
        </div>

        <!-- Product Details -->
        <div class="mt-6 space-y-2">
          <div class="flex items-center text-sm">
            <span class="font-medium text-gray-900 w-16">SKU:</span>
            <span class="text-gray-600 font-mono">{{ product.sku }}</span>
          </div>
          <div class="flex items-center text-sm">
            <span class="font-medium text-gray-900 w-16">Stock:</span>
            <span class="text-gray-600">{{ product.stock_quantity }} units</span>
          </div>
        </div>

        <!-- Add to Cart Section -->
        <div class="mt-8 border-t border-gray-200 pt-8">
          <div class="flex flex-col sm:flex-row sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
            <!-- Quantity Selector -->
            <div class="flex items-center">
              <label for="quantity" class="block text-sm font-medium text-gray-700 mr-3">
                Quantity
              </label>
              <div class="flex items-center border border-gray-300 rounded-md">
                <button
                  @click="decrementQuantity"
                  :disabled="selectedQuantity <= 1"
                  class="p-2 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <MinusIcon class="w-4 h-4" />
                </button>
                <input
                  id="quantity"
                  v-model.number="selectedQuantity"
                  type="number"
                  min="1"
                  :max="Math.min(10, product.stock_quantity)"
                  :disabled="product.stock_quantity === 0"
                  class="w-16 text-center border-0 focus:ring-0 disabled:bg-gray-100"
                  @input="validateQuantity"
                />
                <button
                  @click="incrementQuantity"
                  :disabled="selectedQuantity >= Math.min(10, product.stock_quantity)"
                  class="p-2 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <PlusIcon class="w-4 h-4" />
                </button>
              </div>
            </div>

            <!-- Add to Cart Button -->
            <div class="flex-1">
              <button
                v-if="authStore.isAuthenticated"
                @click="addToCart"
                :disabled="product.stock_quantity === 0 || addingToCart"
                class="w-full bg-blue-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors duration-200"
              >
                <span v-if="addingToCart" class="flex items-center">
                  <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                  Adding to Cart...
                </span>
                <span v-else class="flex items-center">
                  <ShoppingCartIcon class="w-5 h-5 mr-2" />
                  {{ product.stock_quantity === 0 ? 'Out of Stock' : 'Add to Cart' }}
                </span>
              </button>
              
              <router-link
                v-else
                to="/login"
                class="w-full bg-blue-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
              >
                <UserIcon class="w-5 h-5 mr-2" />
                Login to Purchase
              </router-link>
            </div>
          </div>
        </div>

        <!-- Product Features -->
        <div class="mt-8 border-t border-gray-200 pt-8">
          <h3 class="text-sm font-medium text-gray-900 mb-4">Why Choose This Product?</h3>
          <div class="space-y-3">
            <div class="flex items-start">
              <TruckIcon class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5" />
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-900">Fast Shipping</p>
                <p class="text-sm text-gray-600">Free shipping on orders over $50</p>
              </div>
            </div>
            <div class="flex items-start">
              <ShieldCheckIcon class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5" />
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-900">Quality Guarantee</p>
                <p class="text-sm text-gray-600">30-day money back guarantee</p>
              </div>
            </div>
            <div class="flex items-start">
              <ChatBubbleLeftIcon class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5" />
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-900">Customer Support</p>
                <p class="text-sm text-gray-600">24/7 customer service support</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Share Product -->
        <div class="mt-8 border-t border-gray-200 pt-8">
          <h3 class="text-sm font-medium text-gray-900 mb-4">Share this product</h3>
          <div class="flex space-x-3">
            <button
              @click="shareProduct('facebook')"
              class="p-2 rounded-full bg-blue-600 text-white hover:bg-blue-700 transition-colors duration-200"
            >
              <span class="sr-only">Share on Facebook</span>
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M20 10C20 4.477 15.523 0 10 0S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd" />
              </svg>
            </button>
            <button
              @click="shareProduct('twitter')"
              class="p-2 rounded-full bg-blue-400 text-white hover:bg-blue-500 transition-colors duration-200"
            >
              <span class="sr-only">Share on Twitter</span>
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84" />
              </svg>
            </button>
            <button
              @click="copyProductLink"
              class="p-2 rounded-full bg-gray-600 text-white hover:bg-gray-700 transition-colors duration-200"
            >
              <span class="sr-only">Copy link</span>
              <LinkIcon class="w-5 h-5" />
            </button>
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
          <CheckCircleIcon v-if="messageType === 'success'" class="w-5 h-5 mr-2" />
          <XCircleIcon v-else class="w-5 h-5 mr-2" />
          <span>{{ message }}</span>
        </div>
      </div>
    </Transition>

    <!-- Image Modal -->
    <ImageModal
      v-if="showImageModal"
      :images="productImages"
      :current-index="selectedImageIndex"
      @close="showImageModal = false"
      @change-image="selectedImageIndex = $event"
    />
  </div>

  <!-- Product Not Found -->
  <div v-else class="text-center py-12">
    <ShoppingBagIcon class="mx-auto h-12 w-12 text-gray-400" />
    <h3 class="mt-2 text-sm font-medium text-gray-900">Product not found</h3>
    <p class="mt-1 text-sm text-gray-500">
      The product you're looking for doesn't exist or may have been removed.
    </p>
    <div class="mt-6">
      <router-link
        to="/products"
        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700"
      >
        <ArrowLeftIcon class="w-4 h-4 mr-2" />
        Browse Products
      </router-link>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { 
  CheckCircleIcon, 
  XCircleIcon, 
  ChevronRightIcon, 
  ChevronLeftIcon,
  ShoppingBagIcon,
  ShoppingCartIcon,
  UserIcon,
  HomeIcon,
  TagIcon,
  StarIcon,
  TruckIcon,
  ShieldCheckIcon,
  ChatBubbleLeftIcon,
  LinkIcon,
  MinusIcon,
  PlusIcon,
  ArrowLeftIcon
} from '@heroicons/vue/24/outline';
import { useProductsStore } from '../../stores/products';
import { useAuthStore } from '../../stores/auth';
import { useCartStore } from '../../stores/cart';
import ImageModal from '../common/ImageModal.vue';

export default {
  name: 'ProductDetail',
  components: {
    CheckCircleIcon,
    XCircleIcon,
    ChevronRightIcon,
    ChevronLeftIcon,
    ShoppingBagIcon,
    ShoppingCartIcon,
    UserIcon,
    HomeIcon,
    TagIcon,
    StarIcon,
    TruckIcon,
    ShieldCheckIcon,
    ChatBubbleLeftIcon,
    LinkIcon,
    MinusIcon,
    PlusIcon,
    ArrowLeftIcon,
    ImageModal,
  },
  props: {
    id: {
      type: [String, Number],
      required: true,
    },
  },
  setup(props) {
    const route = useRoute();
    const productsStore = useProductsStore();
    const authStore = useAuthStore();
    const cartStore = useCartStore();

    const loading = ref(true);
    const selectedQuantity = ref(1);
    const selectedImageIndex = ref(0);
    const addingToCart = ref(false);
    const showMessage = ref(false);
    const message = ref('');
    const messageType = ref('success');
    const showImageModal = ref(false);

    // Mock data for demonstration
    const mockRating = ref(4.5);
    const mockReviewCount = ref(127);

    const product = computed(() => productsStore.product);
    
    const productImages = computed(() => {
      if (product.value?.images && product.value.images.length > 0) {
        return product.value.images;
      }
      return ['/images/placeholder-product.jpg'];
    });
    
    const selectedImage = computed(() => {
      return productImages.value[selectedImageIndex.value] || productImages.value[0];
    });

    const getStockMessage = (quantity) => {
      if (quantity > 10) {
        return 'In stock';
      } else if (quantity > 0) {
        return `Only ${quantity} left in stock`;
      }
      return 'Out of stock';
    };

    const validateQuantity = () => {
      const max = Math.min(10, product.value.stock_quantity);
      if (selectedQuantity.value < 1) {
        selectedQuantity.value = 1;
      } else if (selectedQuantity.value > max) {
        selectedQuantity.value = max;
      }
    };

    const incrementQuantity = () => {
      const max = Math.min(10, product.value.stock_quantity);
      if (selectedQuantity.value < max) {
        selectedQuantity.value++;
      }
    };

    const decrementQuantity = () => {
      if (selectedQuantity.value > 1) {
        selectedQuantity.value--;
      }
    };

    const nextImage = () => {
      selectedImageIndex.value = (selectedImageIndex.value + 1) % productImages.value.length;
    };

    const previousImage = () => {
      selectedImageIndex.value = selectedImageIndex.value === 0 
        ? productImages.value.length - 1 
        : selectedImageIndex.value - 1;
    };

    const openImageModal = () => {
      showImageModal.value = true;
    };

    const handleImageError = (event) => {
      event.target.src = '/images/placeholder-product.jpg';
    };

    const showNotification = (msg, type = 'success') => {
      message.value = msg;
      messageType.value = type;
      showMessage.value = true;
      
      setTimeout(() => {
        showMessage.value = false;
      }, 3000);
    };

    const addToCart = async () => {
      addingToCart.value = true;
      
      try {
        await cartStore.addToCart(product.value.id, selectedQuantity.value);
        showNotification(`Added ${selectedQuantity.value} item(s) to cart!`);
      } catch (error) {
        console.error('Error adding to cart:', error);
        showNotification(error.response?.data?.message || 'Failed to add item to cart', 'error');
      } finally {
        addingToCart.value = false;
      }
    };

    const shareProduct = (platform) => {
      const url = window.location.href;
      const text = `Check out ${product.value.name}`;
      
      let shareUrl = '';
      
      switch (platform) {
        case 'facebook':
          shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
          break;
        case 'twitter':
          shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`;
          break;
      }
      
      if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
      }
    };

    const copyProductLink = async () => {
      try {
        await navigator.clipboard.writeText(window.location.href);
        showNotification('Product link copied to clipboard!');
      } catch (error) {
        showNotification('Failed to copy link', 'error');
      }
    };

    // Keyboard navigation for images
    const handleKeydown = (event) => {
      if (productImages.value.length > 1) {
        if (event.key === 'ArrowLeft') {
          previousImage();
        } else if (event.key === 'ArrowRight') {
          nextImage();
        }
      }
    };

    onMounted(async () => {
      loading.value = true;
      try {
        await productsStore.fetchProduct(props.id);
        
        // Update page meta for SEO
        if (product.value) {
          document.title = `${product.value.name} - Store`;
          
          // Update meta description
          const metaDescription = document.querySelector('meta[name="description"]');
          if (metaDescription) {
            metaDescription.setAttribute('content', product.value.description || `${product.value.name} - Available now in our store`);
          }
        }
      } catch (error) {
        console.error('Error fetching product:', error);
        showNotification('Failed to load product details', 'error');
      } finally {
        loading.value = false;
      }

      // Add keyboard event listener
      window.addEventListener('keydown', handleKeydown);
    });

    onUnmounted(() => {
      // Remove keyboard event listener
      window.removeEventListener('keydown', handleKeydown);
      
      // Reset page title
      document.title = 'Store';
    });

    return {
      loading,
      product,
      selectedQuantity,
      selectedImageIndex,
      selectedImage,
      productImages,
      addingToCart,
      showMessage,
      message,
      messageType,
      showImageModal,
      mockRating,
      mockReviewCount,
      authStore,
      getStockMessage,
      validateQuantity,
      incrementQuantity,
      decrementQuantity,
      nextImage,
      previousImage,
      openImageModal,
      handleImageError,
      addToCart,
      shareProduct,
      copyProductLink,
    };
  },
};
</script>

<style scoped>
.aspect-w-1 {
  position: relative;
  padding-bottom: 100%;
}

.aspect-w-1 > * {
  position: absolute;
  height: 100%;
  width: 100%;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
}

.cursor-zoom-in {
  cursor: zoom-in;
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