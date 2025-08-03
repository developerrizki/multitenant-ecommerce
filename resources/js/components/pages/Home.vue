<!-- resources/js/components/pages/Home.vue -->

<template>
  <div>
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
          <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
            Welcome to {{ storeName }}
          </h1>
          <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
            Discover amazing products at unbeatable prices. Your one-stop shop for everything you need.
          </p>
          <router-link
            to="/products"
            class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold text-lg transition-colors duration-200"
          >
            Shop Now
          </router-link>
        </div>
      </div>
    </div>

    <!-- Featured Products -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Featured Products</h2>
      
      <div v-if="loading" class="flex justify-center">
        <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
      </div>
      
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <ProductCard
          v-for="product in featuredProducts"
          :key="product.id"
          :product="product"
        />
      </div>
    </div>

    <!-- Categories -->
    <div class="bg-gray-50 py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Shop by Category</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <div
            v-for="category in categories"
            :key="category.id"
            class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow duration-200 cursor-pointer"
            @click="shopByCategory(category.id)"
          >
            <h3 class="text-lg font-semibold text-gray-900">{{ category.name }}</h3>
            <p class="text-gray-600 mt-2">{{ category.description }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useProductsStore } from '../../stores/products';
import ProductCard from '../common/ProductCard.vue';

export default {
  name: 'Home',
  components: {
    ProductCard,
  },
  setup() {
    const router = useRouter();
    const productsStore = useProductsStore();
    
    const loading = ref(true);
    
    const storeName = computed(() => {
      return "Rizki's Store";
    });
    
    const featuredProducts = computed(() => {
      return productsStore.products.slice(0, 8);
    });
    
    const categories = computed(() => {
      return productsStore.categories;
    });

    const shopByCategory = (categoryId) => {
      router.push({ name: 'products', query: { category: categoryId } });
    };

    onMounted(async () => {
      loading.value = true;
      await Promise.all([
        productsStore.fetchProducts({ per_page: 8 }),
        productsStore.fetchCategories(),
      ]);
      loading.value = false;
    });

    return {
      loading,
      storeName,
      featuredProducts,
      categories,
      shopByCategory,
    };
  },
};
</script>