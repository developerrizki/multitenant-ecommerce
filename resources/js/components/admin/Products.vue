<template>
  <div class="product-management">
    <div class="header-section">
      <h1 class="page-title">Product Management</h1>
      <button @click="openCreateModal" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Add Product
      </button>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
      <div class="search-bar">
        <i class="fas fa-search"></i>
        <input
          v-model="filters.search"
          type="text"
          placeholder="Search products..."
          @input="debouncedSearch"
          class="search-input"
        />
      </div>
      
      <div class="filter-controls">
        <select v-model="filters.category" @change="fetchProducts" class="filter-select">
          <option value="">All Categories</option>
          <option v-for="category in categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
        
        <select v-model="filters.sortBy" @change="fetchProducts" class="filter-select">
          <option value="created_at">Newest First</option>
          <option value="name">Name A-Z</option>
          <option value="price">Price Low-High</option>
          <option value="-price">Price High-Low</option>
        </select>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Loading products...</p>
    </div>

    <!-- Products Grid -->
    <div v-else-if="products.data && products.data.length > 0" class="products-grid">
      <div
        v-for="product in products.data"
        :key="product.id"
        class="product-card"
        :class="{ 'inactive': !product.is_active }"
      >
        <div class="product-image">
          <img
            :src="product.images && product.images.length > 0 ? product.images[0] : '/placeholder-image.jpg'"
            :alt="product.name"
            @error="handleImageError"
          />
          <div class="product-status" :class="product.is_active ? 'active' : 'inactive'">
            {{ product.is_active ? 'Active' : 'Inactive' }}
          </div>
        </div>
        
        <div class="product-info">
          <h3 class="product-name">{{ product.name }}</h3>
          <p class="product-category">{{ product.category?.name }}</p>
          <p class="product-sku">SKU: {{ product.sku }}</p>
          <div class="product-price">${{ formatPrice(product.price) }}</div>
          <div class="product-stock" :class="{ 'low-stock': product.stock_quantity < 10 }">
            Stock: {{ product.stock_quantity }}
          </div>
        </div>
        
        <div class="product-actions">
          <button @click="viewProduct(product)" class="btn btn-sm btn-info">
            View
          </button>
          <button @click="editProduct(product)" class="btn btn-sm btn-warning">
            Edit
          </button>
          <button @click="deleteProduct(product)" class="btn btn-sm btn-danger">
            Delete
          </button>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="empty-state">
      <i class="fas fa-box-open"></i>
      <h3>No Products Found</h3>
      <p>{{ filters.search ? 'No products match your search criteria.' : 'Start by adding your first product.' }}</p>
      <button @click="openCreateModal" class="btn btn-primary">Add Product</button>
    </div>

    <!-- Pagination -->
    <div v-if="products.last_page > 1" class="pagination">
      <button
        @click="changePage(products.current_page - 1)"
        :disabled="products.current_page === 1"
        class="btn btn-secondary"
      >
        Previous
      </button>
      
      <span class="pagination-info">
        Page {{ products.current_page }} of {{ products.last_page }}
        ({{ products.total }} total products)
      </span>
      
      <button
        @click="changePage(products.current_page + 1)"
        :disabled="products.current_page === products.last_page"
        class="btn btn-secondary"
      >
        Next
      </button>
    </div>

    <!-- Product Modal -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal">
        <div class="modal-header">
          <h2>{{ modalMode === 'create' ? 'Add New Product' : modalMode === 'edit' ? 'Edit Product' : 'Product Details' }}</h2>
          <button @click="closeModal" class="btn-close">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
        <div class="modal-body">
          <form v-if="modalMode !== 'view'" @submit.prevent="saveProduct">
            <div class="form-grid">
              <div class="form-group">
                <label for="name">Product Name *</label>
                <input
                  v-model="form.name"
                  type="text"
                  id="name"
                  required
                  class="form-input"
                  :class="{ 'error': errors.name }"
                />
                <span v-if="errors.name" class="error-message">{{ errors.name[0] }}</span>
              </div>
              
              <div class="form-group">
                <label for="sku">SKU *</label>
                <input
                  v-model="form.sku"
                  type="text"
                  id="sku"
                  required
                  class="form-input"
                  :class="{ 'error': errors.sku }"
                />
                <span v-if="errors.sku" class="error-message">{{ errors.sku[0] }}</span>
              </div>
              
              <div class="form-group">
                <label for="price">Price *</label>
                <input
                  v-model="form.price"
                  type="number"
                  step="0.01"
                  min="0"
                  id="price"
                  required
                  class="form-input"
                  :class="{ 'error': errors.price }"
                />
                <span v-if="errors.price" class="error-message">{{ errors.price[0] }}</span>
              </div>
              
              <div class="form-group">
                <label for="stock_quantity">Stock Quantity *</label>
                <input
                  v-model="form.stock_quantity"
                  type="number"
                  min="0"
                  id="stock_quantity"
                  required
                  class="form-input"
                  :class="{ 'error': errors.stock_quantity }"
                />
                <span v-if="errors.stock_quantity" class="error-message">{{ errors.stock_quantity[0] }}</span>
              </div>
              
              <div class="form-group">
                <label for="category_id">Category *</label>
                <select
                  v-model="form.category_id"
                  id="category_id"
                  required
                  class="form-input"
                  :class="{ 'error': errors.category_id }"
                >
                  <option value="">Select Category</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <span v-if="errors.category_id" class="error-message">{{ errors.category_id[0] }}</span>
              </div>
              
              <div class="form-group checkbox-group">
                <label class="checkbox-label">
                  <input
                    v-model="form.is_active"
                    type="checkbox"
                    class="checkbox-input"
                  />
                  <span class="checkbox-custom"></span>
                  Active Product
                </label>
              </div>
            </div>
            
            <div class="form-group">
              <label for="description">Description</label>
              <textarea
                v-model="form.description"
                id="description"
                rows="3"
                class="form-textarea"
                :class="{ 'error': errors.description }"
              ></textarea>
              <span v-if="errors.description" class="error-message">{{ errors.description[0] }}</span>
            </div>
            
            <div class="form-group">
              <label>Product Images</label>
              <div class="image-upload">
                <input
                  ref="imageInput"
                  type="file"
                  multiple
                  accept="image/*"
                  @change="handleImageUpload"
                  class="image-input"
                />
                <button type="button" @click="$refs.imageInput.click()" class="btn btn-secondary">
                  <i class="fas fa-upload"></i>
                  Upload Images
                </button>
              </div>
              
              <div v-if="form.images && form.images.length > 0" class="image-preview">
                <div v-for="(image, index) in form.images" :key="index" class="image-item">
                  <img :src="image" :alt="`Product image ${index + 1}`" />
                  <button type="button" @click="removeImage(index)" class="remove-image">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </div>
            
            <div class="modal-actions">
              <button type="button" @click="closeModal" class="btn btn-secondary">Cancel</button>
              <button type="submit" :disabled="submitting" class="btn btn-primary">
                <span v-if="submitting">
                  <i class="fas fa-spinner fa-spin"></i>
                  {{ modalMode === 'create' ? 'Creating...' : 'Updating...' }}
                </span>
                <span v-else>
                  {{ modalMode === 'create' ? 'Create Product' : 'Update Product' }}
                </span>
              </button>
            </div>
          </form>
          
          <!-- View Mode -->
          <div v-else class="product-details">
            <div class="detail-grid">
              <div class="detail-item">
                <label>Name:</label>
                <span>{{ selectedProduct.name }}</span>
              </div>
              <div class="detail-item">
                <label>SKU:</label>
                <span>{{ selectedProduct.sku }}</span>
              </div>
              <div class="detail-item">
                <label>Price:</label>
                <span>${{ formatPrice(selectedProduct.price) }}</span>
              </div>
              <div class="detail-item">
                <label>Stock:</label>
                <span>{{ selectedProduct.stock_quantity }}</span>
              </div>
              <div class="detail-item">
                <label>Category:</label>
                <span>{{ selectedProduct.category?.name }}</span>
              </div>
              <div class="detail-item">
                <label>Status:</label>
                <span :class="selectedProduct.is_active ? 'status-active' : 'status-inactive'">
                  {{ selectedProduct.is_active ? 'Active' : 'Inactive' }}
                </span>
              </div>
            </div>
            
            <div v-if="selectedProduct.description" class="detail-item full-width">
              <label>Description:</label>
              <p>{{ selectedProduct.description }}</p>
            </div>
            
            <div v-if="selectedProduct.images && selectedProduct.images.length > 0" class="product-images">
              <label>Images:</label>
              <div class="image-gallery">
                <img
                  v-for="(image, index) in selectedProduct.images"
                  :key="index"
                  :src="image"
                  :alt="`Product image ${index + 1}`"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toast Notifications -->
    <div v-if="toast.show" class="toast" :class="toast.type">
      <i :class="toastIcon"></i>
      <span>{{ toast.message }}</span>
      <button @click="hideToast" class="toast-close">
        <i class="fas fa-times"></i>
      </button>
    </div>
  </div>
</template>

<script>
import { ref, reactive, computed, onMounted, watch } from 'vue'
import axios from 'axios'

export default {
  name: 'ProductManagement',
  setup() {
    // Reactive data
    const products = ref({})
    const categories = ref([])
    const loading = ref(false)
    const submitting = ref(false)
    const showModal = ref(false)
    const modalMode = ref('create') // 'create', 'edit', 'view'
    const selectedProduct = ref({})
    const errors = ref({})
    
    const filters = reactive({
      search: '',
      category: '',
      sortBy: 'created_at',
      page: 1
    })
    
    const form = reactive({
      name: '',
      description: '',
      price: '',
      stock_quantity: '',
      sku: '',
      category_id: '',
      is_active: true,
      images: []
    })
    
    const toast = reactive({
      show: false,
      message: '',
      type: 'success' // 'success', 'error', 'warning'
    })

    // Computed properties
    const toastIcon = computed(() => {
      const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle'
      }
      return icons[toast.type] || icons.success
    })

    // Methods
    const fetchProducts = async () => {
      loading.value = true
      try {
        const params = new URLSearchParams()
        if (filters.search) params.append('search', filters.search)
        if (filters.category) params.append('category', filters.category)
        if (filters.sortBy) {
          const [field, order] = filters.sortBy.startsWith('-') 
            ? [filters.sortBy.slice(1), 'desc'] 
            : [filters.sortBy, 'asc']
          params.append('sort_by', field)
          params.append('sort_order', order)
        }
        params.append('page', filters.page)

        const response = await axios.get(`/api/products?${params}`)
        products.value = response.data
      } catch (error) {
        showToast('Failed to fetch products', 'error')
        console.error('Error fetching products:', error)
      } finally {
        loading.value = false
      }
    }

    const fetchCategories = async () => {
      try {
        const response = await axios.get('/api/categories')
        categories.value = response.data
      } catch (error) {
        console.error('Error fetching categories:', error)
      }
    }

    const openCreateModal = () => {
      modalMode.value = 'create'
      resetForm()
      showModal.value = true
    }

    const editProduct = (product) => {
      modalMode.value = 'edit'
      selectedProduct.value = product
      Object.assign(form, {
        name: product.name,
        description: product.description || '',
        price: product.price,
        stock_quantity: product.stock_quantity,
        sku: product.sku,
        category_id: product.category_id,
        is_active: product.is_active,
        images: product.images || []
      })
      showModal.value = true
    }

    const viewProduct = (product) => {
      modalMode.value = 'view'
      selectedProduct.value = product
      showModal.value = true
    }

    const closeModal = () => {
      showModal.value = false
      resetForm()
      errors.value = {}
    }

    const resetForm = () => {
      Object.assign(form, {
        name: '',
        description: '',
        price: '',
        stock_quantity: '',
        sku: '',
        category_id: '',
        is_active: true,
        images: []
      })
    }

    const saveProduct = async () => {
      submitting.value = true
      errors.value = {}
      
      try {
        const url = modalMode.value === 'create' 
          ? '/api/admin/products' 
          : `/api/admin/products/${selectedProduct.value.id}`
        
        const method = modalMode.value === 'create' ? 'post' : 'put'
        
        await axios[method](url, form)
        
        showToast(
          modalMode.value === 'create' 
            ? 'Product created successfully' 
            : 'Product updated successfully',
          'success'
        )
        
        closeModal()
        fetchProducts()
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors
        } else {
          showToast('Failed to save product', 'error')
        }
        console.error('Error saving product:', error)
      } finally {
        submitting.value = false
      }
    }

    const deleteProduct = async (product) => {
      if (!confirm(`Are you sure you want to delete "${product.name}"?`)) {
        return
      }
      
      try {
        await axios.delete(`/api/admin/products/${product.id}`)
        showToast('Product deleted successfully', 'success')
        fetchProducts()
      } catch (error) {
        showToast('Failed to delete product', 'error')
        console.error('Error deleting product:', error)
      }
    }

    const changePage = (page) => {
      filters.page = page
      fetchProducts()
    }

    const handleImageUpload = (event) => {
      const files = Array.from(event.target.files)
      files.forEach(file => {
        const reader = new FileReader()
        reader.onload = (e) => {
          form.images.push(e.target.result)
        }
        reader.readAsDataURL(file)
      })
    }

    const removeImage = (index) => {
      form.images.splice(index, 1)
    }

    const handleImageError = (event) => {
      event.target.src = '/placeholder-image.jpg'
    }

    const formatPrice = (price) => {
      return parseFloat(price).toFixed(2)
    }

    const showToast = (message, type = 'success') => {
      toast.message = message
      toast.type = type
      toast.show = true
      setTimeout(() => {
        toast.show = false
      }, 5000)
    }

    const hideToast = () => {
      toast.show = false
    }

    // Debounced search
    let searchTimeout
    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        filters.page = 1
        fetchProducts()
      }, 500)
    }

    // Watchers
    watch(() => filters.category, () => {
      filters.page = 1
      fetchProducts()
    })

    watch(() => filters.sortBy, () => {
      filters.page = 1
      fetchProducts()
    })

    // Lifecycle
    onMounted(() => {
      fetchProducts()
      fetchCategories()
    })

    return {
      // Data
      products,
      categories,
      loading,
      submitting,
      showModal,
      modalMode,
      selectedProduct,
      filters,
      form,
      errors,
      toast,
      
      // Computed
      toastIcon,
      
      // Methods
      fetchProducts,
      openCreateModal,
      editProduct,
      viewProduct,
      closeModal,
      saveProduct,
      deleteProduct,
      changePage,
      handleImageUpload,
      removeImage,
      handleImageError,
      formatPrice,
      showToast,
      hideToast,
      debouncedSearch
    }
  }
}
</script>

<style scoped>
.product-management {
  padding: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.page-title {
  font-size: 2rem;
  font-weight: 600;
  color: #1f2937;
  margin: 0;
}

.filters-section {
  display: flex;
  gap: 1rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.search-bar {
  position: relative;
  flex: 1;
  min-width: 300px;
}

.search-bar i {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  color: #6b7280;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 2.5rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  font-size: 1rem;
}

.filter-controls {
  display: flex;
  gap: 1rem;
}

.filter-select {
  padding: 0.75rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  font-size: 1rem;
  min-width: 150px;
}

.loading-state {
  text-align: center;
  padding: 4rem 2rem;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid #e5e7eb;
  border-top: 4px solid #3b82f6;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.product-card {
  background: white;
  border-radius: 0.75rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  transition: transform 0.2s, box-shadow 0.2s;
}

.product-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.product-card.inactive {
  opacity: 0.7;
}

.product-image {
  position: relative;
  height: 200px;
  overflow: hidden;
}

.product-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.product-status {
  position: absolute;
  top: 0.5rem;
  right: 0.5rem;
  padding: 0.25rem 0.5rem;
  border-radius: 0.25rem;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
}

.product-status.active {
  background-color: #10b981;
  color: white;
}

.product-status.inactive {
  background-color: #ef4444;
  color: white;
}

.product-info {
  padding: 1rem;
}

.product-name {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
  margin: 0 0 0.5rem 0;
}

.product-category {
  color: #6b7280;
  font-size: 0.875rem;
  margin: 0 0 0.25rem 0;
}

.product-sku {
  color: #6b7280;
  font-size: 0.875rem;
  margin: 0 0 0.5rem 0;
}

.product-price {
  font-size: 1.25rem;
  font-weight: 700;
  color: #059669;
  margin-bottom: 0.5rem;
}

.product-stock {
  font-size: 0.875rem;
  color: #6b7280;
}

.product-stock.low-stock {
  color: #dc2626;
  font-weight: 600;
}

.product-actions {
  display: flex;
  gap: 0.5rem;
  padding: 1rem;
  border-top: 1px solid #e5e7eb;
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  color: #6b7280;
}

.empty-state i {
  font-size: 4rem;
  margin-bottom: 1rem;
  color: #d1d5db;
}

.empty-state h3 {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
  color: #1f2937;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 2rem;
}

.pagination-info {
  color: #6b7280;
  font-size: 0.875rem;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal {
  background: white;
  border-radius: 0.75rem;
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.modal-header h2 {
  margin: 0;
  color: #1f2937;
}

.btn-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #6b7280;
  padding: 0.25rem;
}

.modal-body {
  padding: 1.5rem;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group.checkbox-group {
  grid-column: span 2;
}

.form-group label {
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
}

.form-input,
.form-textarea {
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  font-size: 1rem;
}

.form-input:focus,
.form-textarea:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-input.error,
.form-textarea.error {
  border-color: #ef4444;
}

.error-message {
  color: #ef4444;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}

.checkbox-label {
  display: flex;
  align-items: center;
  cursor: pointer;
}

.checkbox-input {
  display: none;
}

.checkbox-custom {
  width: 1.25rem;
  height: 1.25rem;
  border: 2px solid #d1d5db;
  border-radius: 0.25rem;
  margin-right: 0.5rem;
  position: relative;
}

.checkbox-input:checked + .checkbox-custom {
  background-color: #3b82f6;
  border-color: #3b82f6;
}

.checkbox-input:checked + .checkbox-custom::after {
  content: '✓';
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: white;
  font-size: 0.875rem;
}

.image-upload {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1rem;
}

.image-input {
  display: none;
}

.image-preview {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 1rem;
}

.image-item {
  position: relative;
  aspect-ratio: 1;
}

.image-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 0.5rem;
}

.remove-image {
  position: absolute;
  top: -0.5rem;
  right: -0.5rem;
  background: #ef4444;
  color: white;
  border: none;
  border-radius: 50%;
  width: 1.5rem;
  height: 1.5rem;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  margin-top: 2rem;
}

.product-details {
  max-width: 100%;
}

.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.detail-item.full-width {
  grid-column: span 2;
}

.detail-item label {
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
}

.detail-item span,
.detail-item p {
  color: #1f2937;
  margin: 0;
}

.status-active {
  color: #10b981;
  font-weight: 600;
}

.status-inactive {
  color: #ef4444;
  font-weight: 600;
}

.product-images {
  margin-top: 1.5rem;
}

.product-images label {
  display: block;
  font-weight: 600;
  color: #374151;
  margin-bottom: 1rem;
}

.image-gallery {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  gap: 1rem;
}

.image-gallery img {
  width: 100%;
  aspect-ratio: 1;
  object-fit: cover;
  border-radius: 0.5rem;
  border: 1px solid #e5e7eb;
}

.toast {
  position: fixed;
  top: 2rem;
  right: 2rem;
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
  padding: 1rem 1.5rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  z-index: 1100;
  min-width: 300px;
  animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

.toast.success {
  border-left: 4px solid #10b981;
}

.toast.error {
  border-left: 4px solid #ef4444;
}

.toast.warning {
  border-left: 4px solid #f59e0b;
}

.toast.success i {
  color: #10b981;
}

.toast.error i {
  color: #ef4444;
}

.toast.warning i {
  color: #f59e0b;
}

.toast-close {
  background: none;
  border: none;
  cursor: pointer;
  color: #6b7280;
  margin-left: auto;
  padding: 0.25rem;
}

/* Button styles */
.btn {
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  cursor: pointer;
  transition: all 0.2s;
  border: none;
  font-size: 0.875rem;
}

.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-primary {
  background-color: #3b82f6;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background-color: #2563eb;
}

.btn-secondary {
  background-color: #6b7280;
  color: white;
}

.btn-secondary:hover:not(:disabled) {
  background-color: #4b5563;
}

.btn-info {
  background-color: #0ea5e9;
  color: white;
}

.btn-info:hover:not(:disabled) {
  background-color: #0284c7;
}

.btn-warning {
  background-color: #f59e0b;
  color: white;
}

.btn-warning:hover:not(:disabled) {
  background-color: #d97706;
}

.btn-danger {
  background-color: #ef4444;
  color: white;
}

.btn-danger:hover:not(:disabled) {
  background-color: #dc2626;
}

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
}

/* Responsive design */
@media (max-width: 768px) {
  .product-management {
    padding: 1rem;
  }
  
  .header-section {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .filters-section {
    flex-direction: column;
  }
  
  .filter-controls {
    flex-direction: column;
  }
  
  .products-grid {
    grid-template-columns: 1fr;
  }
  
  .form-grid {
    grid-template-columns: 1fr;
  }
  
  .detail-grid {
    grid-template-columns: 1fr;
  }
  
  .modal {
    width: 95%;
    margin: 1rem;
  }
  
  .toast {
    left: 1rem;
    right: 1rem;
    min-width: auto;
  }
}

@media (max-width: 480px) {
  .page-title {
    font-size: 1.5rem;
  }
  
  .product-actions {
    flex-wrap: wrap;
  }
  
  .pagination {
    flex-direction: column;
    gap: 0.5rem;
  }
}
</style>