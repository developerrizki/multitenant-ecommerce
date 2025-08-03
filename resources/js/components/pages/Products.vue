<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Products</h1>
        <p class="mt-2 text-gray-600">
          Discover our amazing collection of products
        </p>
      </div>
      
      <!-- Search and Filters -->
      <div class="mt-4 md:mt-0 flex flex-col sm:flex-row gap-4">
        <div class="relative">
          <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search products..."
            class="pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64"
            @input="debouncedSearch"
          />
        </div>
        
        <select
          v-model="filters.category"
          @change="fetchProducts"
          class="px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 w-full sm:w-auto"
        >
          <option value="">All Categories</option>
          <option
            v-for="category in categories"
            :key="category.id"
            :value="category.id"
          >
            {{ category.name }}
          </option>
        </select>
        
        <select
          v-model="filters.sort"
          @change="fetchProducts"
          class="px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 w-full sm:w-auto"
        >
          <option value="">Sort by</option>
          <option value="name_asc">Name (A-Z)</option>
          <option value="name_desc">Name (Z-A)</option>
          <option value="price_asc">Price (Low to High)</option>
          <option value="price_desc">Price (High to Low)</option>
          <option value="created_desc">Newest First</option>
          <option value="created_asc">Oldest First</option>
        </select>
      </div>
    </div>

    <!-- Filter Summary -->
    <div v-if="hasActiveFilters" class="mb-6 flex flex-wrap items-center gap-2">
      <span class="text-sm text-gray-500">Active filters:</span>
      
      <span
        v-if="filters.search"
        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
      >
        Search: "{{ filters.search }}"
        <button
          @click="clearFilter('search')"
          class="ml-2 hover:text-blue-600"
        >
          <XMarkIcon class="h-3 w-3" />
        </button>
      </span>
      
      <span
        v-if="filters.category"
        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"
      >
        Category: {{ getCategoryName(filters.category) }}
        <button
          @click="clearFilter('category')"
          class="ml-2 hover:text-green-600"
        >
          <XMarkIcon class="h-3 w-3" />
        </button>
      </span>
      
      <span
        v-if="filters.sort"
        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
      >
        Sort: {{ getSortLabel(filters.sort) }}
        <button
          @click="clearFilter('sort')"
          class="ml-2 hover:text-purple-600"
        >
          <XMarkIcon class="h-3 w-3" />
        </button>
      </span>
      
      <button
        @click="clearAllFilters"
        class="text-sm text-red-600 hover:text-red-800 font-medium"
      >
        Clear all
      </button>
    </div>

    <!-- Results Count -->
    <div v-if="!loading && pagination" class="mb-4">
      <p class="text-sm text-gray-700">
        Showing {{ (pagination.current_page - 1) * pagination.per_page + 1 }} to 
        {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of 
        {{ pagination.total }} results
      </p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
    </div>

    <!-- Products Grid -->
    <div v-else-if="products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
      <ProductCard
        v-for="product in products"
        :key="product.id"
        :product="product"
        @product-updated="fetchProducts"
      />
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <ShoppingBagIcon class="mx-auto h-12 w-12 text-gray-400" />
      <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
      <p class="mt-1 text-sm text-gray-500">
        {{ hasActiveFilters ? 'Try adjusting your search or filter criteria.' : 'No products available at the moment.' }}
      </p>
      <div v-if="hasActiveFilters" class="mt-6">
        <button
          @click="clearAllFilters"
          class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-600 bg-blue-100 hover:bg-blue-200"
        >
          Clear filters
        </button>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.last_page > 1" class="mt-8">
      <nav class="flex items-center justify-between">
        <!-- Mobile Pagination -->
        <div class="flex-1 flex justify-between sm:hidden">
          <button
            @click="goToPage(pagination.current_page - 1)"
            :disabled="pagination.current_page <= 1"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Previous
          </button>
          <span class="text-sm text-gray-700 self-center">
            Page {{ pagination.current_page }} of {{ pagination.last_page }}
          </span>
          <button
            @click="goToPage(pagination.current_page + 1)"
            :disabled="pagination.current_page >= pagination.last_page"
            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Next
          </button>
        </div>
        
        <!-- Desktop Pagination -->
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-700">
              Showing {{ (pagination.current_page - 1) * pagination.per_page + 1 }} to 
              {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of 
              {{ pagination.total }} results
            </p>
          </div>
          <div>
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
              <!-- Previous Page -->
              <button
                @click="goToPage(pagination.current_page - 1)"
                :disabled="pagination.current_page <= 1"
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span class="sr-only">Previous</span>
                <ChevronLeftIcon class="h-5 w-5" />
              </button>
              
              <!-- Page Numbers -->
              <template v-for="page in visiblePages" :key="page">
                <button
                  v-if="typeof page === 'number'"
                  @click="goToPage(page)"
                  :class="[
                    'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                    page === pagination.current_page
                      ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                      : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                  ]"
                >
                  {{ page }}
                </button>
                <span
                  v-else
                  class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700"
                >
                  ...
                </span>
              </template>
              
              <!-- Next Page -->
              <button
                @click="goToPage(pagination.current_page + 1)"
                :disabled="pagination.current_page >= pagination.last_page"
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span class="sr-only">Next</span>
                <ChevronRightIcon class="h-5 w-5" />
              </button>
            </nav>
          </div>
        </div>
      </nav>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { debounce } from 'lodash';
import { 
  MagnifyingGlassIcon, 
  ShoppingBagIcon, 
  ChevronLeftIcon, 
  ChevronRightIcon,
  XMarkIcon 
} from '@heroicons/vue/24/outline';
import { useProductsStore } from '../../stores/products';
import ProductCard from '../common/ProductCard.vue';

export default {
  name: 'Products',
  components: {
    ProductCard,
    MagnifyingGlassIcon,
    ShoppingBagIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    XMarkIcon,
  },
  setup() {
    const route = useRoute();
    const router = useRouter();
    const productsStore = useProductsStore();

    const loading = ref(false);
    const filters = ref({
      search: route.query.search || '',
      category: route.query.category || '',
      sort: route.query.sort || '',
    });

    const products = computed(() => productsStore.products);
    const categories = computed(() => productsStore.categories);
    const pagination = computed(() => productsStore.pagination);

    const hasActiveFilters = computed(() => {
      return filters.value.search || filters.value.category || filters.value.sort;
    });

    const visiblePages = computed(() => {
      if (!pagination.value) return [];
      
      const current = pagination.value.current_page;
      const total = pagination.value.last_page;
      const delta = 2;
      
      const range = [];
      const rangeWithDots = [];
      
      // Calculate the range of pages to show around current page
      for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
        range.push(i);
      }
      
      // Add first page
      if (current - delta > 2) {
        rangeWithDots.push(1, '...');
      } else {
        rangeWithDots.push(1);
      }
      
      // Add middle pages
      rangeWithDots.push(...range);
      
      // Add last page
      if (current + delta < total - 1) {
        rangeWithDots.push('...', total);
      } else if (total > 1) {
        rangeWithDots.push(total);
      }
      
      // Remove duplicates and return
      const uniquePages = [];
      let lastPage = null;
      for (const page of rangeWithDots) {
        if (page !== lastPage) {
          uniquePages.push(page);
          lastPage = page;
        }
      }
      
      return uniquePages;
    });

    const fetchProducts = async (page = 1) => {
      loading.value = true;
      
      const params = {
        page,
        search: filters.value.search || undefined,
        category: filters.value.category || undefined,
        sort: filters.value.sort || undefined,
      };
      
      // Remove undefined params
      Object.keys(params).forEach(key => {
        if (params[key] === undefined) delete params[key];
      });
      
      try {
        await productsStore.fetchProducts(params);
        
        // Update URL with filters
        const query = { ...params };
        if (query.page === 1) delete query.page; // Don't show page=1 in URL
        
        router.replace({ query });
      } catch (error) {
        console.error('Error fetching products:', error);
      } finally {
        loading.value = false;
      }
    };

    const debouncedSearch = debounce(() => {
      fetchProducts();
    }, 300);

    const goToPage = (page) => {
      if (page >= 1 && page <= pagination.value.last_page) {
        fetchProducts(page);
        // Scroll to top when changing pages
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    };

    const getCategoryName = (categoryId) => {
      const category = categories.value.find(cat => cat.id == categoryId);
      return category ? category.name : 'Unknown';
    };

    const getSortLabel = (sortValue) => {
      const sortLabels = {
        name_asc: 'Name (A-Z)',
        name_desc: 'Name (Z-A)',
        price_asc: 'Price (Low to High)',
        price_desc: 'Price (High to Low)',
        created_desc: 'Newest First',
        created_asc: 'Oldest First',
      };
      return sortLabels[sortValue] || sortValue;
    };

    const clearFilter = (filterType) => {
      filters.value[filterType] = '';
      fetchProducts();
    };

    const clearAllFilters = () => {
      filters.value = {
        search: '',
        category: '',
        sort: '',
      };
      fetchProducts();
    };

    // Watch for route query changes (browser back/forward)
    watch(() => route.query, (newQuery) => {
      filters.value = {
        search: newQuery.search || '',
        category: newQuery.category || '',
        sort: newQuery.sort || '',
      };
    });

    onMounted(async () => {
      // Fetch categories first
      await productsStore.fetchCategories();
      
      // Then fetch products with current filters
      await fetchProducts(parseInt(route.query.page) || 1);
    });

    return {
      loading,
      filters,
      products,
      categories,
      pagination,
      hasActiveFilters,
      visiblePages,
      fetchProducts,
      debouncedSearch,
      goToPage,
      getCategoryName,
      getSortLabel,
      clearFilter,
      clearAllFilters,
    };
  },
};
</script>

<style scoped>
/* Add any custom styles if needed */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>