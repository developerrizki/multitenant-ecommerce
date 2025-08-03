<template>
  <div class="customer-management">
    <div class="header-section">
      <h1 class="page-title">Customer Management</h1>
      <button @click="openCreateModal" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Add Customer
      </button>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
      <div class="search-bar">
        <i class="fas fa-search"></i>
        <input
          v-model="filters.search"
          type="text"
          placeholder="Search customers..."
          @input="debouncedSearch"
          class="search-input"
        />
      </div>
      
      <div class="filter-controls">
        <select v-model="filters.status" @change="fetchCustomers" class="filter-select">
          <option value="">All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Loading customers...</p>
    </div>

    <!-- Customers List -->
    <div v-else-if="customers.data && customers.data.length > 0" class="customer-list">
      <table class="table-auto w-full">
        <thead>
          <tr>
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Email</th>
            <th class="px-4 py-2">Status</th>
            <th class="px-4 py-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="customer in customers.data" :key="customer.id">
            <td class="border px-4 py-2">{{ customer.name }}</td>
            <td class="border px-4 py-2">{{ customer.email }}</td>
            <td class="border px-4 py-2">
              <span :class="customer.email_verified_at ? 'text-green-600' : 'text-red-600'">
                {{ customer.email_verified_at ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td class="border px-4 py-2">
              <button @click="viewCustomer(customer)" class="btn btn-sm btn-info">
                View
              </button>
              <button @click="editCustomer(customer)" class="btn btn-sm btn-warning">
                Edit
              </button>
              <button @click="deleteCustomer(customer)" class="btn btn-sm btn-danger">
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <div v-else class="empty-state">
      <i class="fas fa-users"></i>
      <h3>No Customers Found</h3>
      <p>{{ filters.search ? 'No customers match your search criteria.' : 'Start by adding your first customer.' }}</p>
      <button @click="openCreateModal" class="btn btn-primary">Add Customer</button>
    </div>

    <!-- Pagination -->
    <div v-if="customers.last_page > 1" class="pagination">
      <button
        @click="changePage(customers.current_page - 1)"
        :disabled="customers.current_page === 1"
        class="btn btn-secondary"
      >
        Previous
      </button>
      
      <span class="pagination-info">
        Page {{ customers.current_page }} of {{ customers.last_page }}
        ({{ customers.total }} total customers)
      </span>
      
      <button
        @click="changePage(customers.current_page + 1)"
        :disabled="customers.current_page === customers.last_page"
        class="btn btn-secondary"
      >
        Next
      </button>
    </div>

    <!-- Customer Modal -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal">
        <div class="modal-header">
          <h2>{{ modalMode === 'create' ? 'Add New Customer' : modalMode === 'edit' ? 'Edit Customer' : 'Customer Details' }}</h2>
          <button @click="closeModal" class="btn-close">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
        <div class="modal-body">
          <form v-if="modalMode !== 'view'" @submit.prevent="saveCustomer">
            <div class="form-grid">
              <div class="form-group">
                <label for="name">Customer Name *</label>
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
                <label for="email">Email *</label>
                <input
                  v-model="form.email"
                  type="email"
                  id="email"
                  required
                  class="form-input"
                  :class="{ 'error': errors.email }"
                />
                <span v-if="errors.email" class="error-message">{{ errors.email[0] }}</span>
              </div>
              
              <div v-if="modalMode === 'create'" class="form-group">
                <label for="password">Password *</label>
                <input
                  v-model="form.password"
                  type="password"
                  id="password"
                  required
                  class="form-input"
                  :class="{ 'error': errors.password }"
                />
                <span v-if="errors.password" class="error-message">{{ errors.password[0] }}</span>
              </div>
              
              <div v-if="modalMode === 'create'" class="form-group">
                <label for="password_confirmation">Confirm Password *</label>
                <input
                  v-model="form.password_confirmation"
                  type="password"
                  id="password_confirmation"
                  required
                  class="form-input"
                  :class="{ 'error': errors.password_confirmation }"
                />
                <span v-if="errors.password_confirmation" class="error-message">{{ errors.password_confirmation[0] }}</span>
              </div>
              
              <div v-if="modalMode !== 'create'" class="form-group">
                <label for="password">New Password (optional)</label>
                <input
                  v-model="form.password"
                  type="password"
                  id="password"
                  class="form-input"
                  :class="{ 'error': errors.password }"
                />
                <span v-if="errors.password" class="error-message">{{ errors.password[0] }}</span>
              </div>

              <div class="form-group checkbox-group">
                <label class="checkbox-label">
                  <input
                    v-model="form.email_verified"
                    type="checkbox"
                    class="checkbox-input"
                  />
                  <span class="checkbox-custom"></span>
                  Email Verified
                </label>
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
                  {{ modalMode === 'create' ? 'Create Customer' : 'Update Customer' }}
                </span>
              </button>
            </div>
          </form>
          
          <!-- View Mode -->
          <div v-else class="customer-details">
            <div class="detail-grid">
              <div class="detail-item">
                <label>Name:</label>
                <span>{{ selectedCustomer.name }}</span>
              </div>
              <div class="detail-item">
                <label>Email:</label>
                <span>{{ selectedCustomer.email }}</span>
              </div>
              <div class="detail-item">
                <label>Status:</label>
                <span :class="selectedCustomer.email_verified_at ? 'status-active' : 'status-inactive'">
                  {{ selectedCustomer.email_verified_at ? 'Active' : 'Inactive' }}
                </span>
              </div>
            </div>
            
            <div v-if="selectedCustomer.orders && selectedCustomer.orders.data.length > 0" class="customer-orders">
              <label>Recent Orders:</label>
              <ul>
                <li v-for="order in selectedCustomer.orders.data" :key="order.id">
                  Order ID: {{ order.id }}, Total: ${{ order.total_amount }}, Date: {{ formatDate(order.created_at) }}
                </li>
              </ul>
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
import { ref, reactive, computed, onMounted, watch } from 'vue';
import axios from 'axios';

export default {
  name: 'CustomerManagement',
  setup() {
    // Reactive data
    const customers = ref({});
    const loading = ref(false);
    const submitting = ref(false);
    const showModal = ref(false);
    const modalMode = ref('create'); // 'create', 'edit', 'view'
    const selectedCustomer = ref({});
    const errors = ref({});
    
    const filters = reactive({
      search: '',
      status: '',
      page: 1
    });
    
    const form = reactive({
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
      email_verified: false
    });
    
    const toast = reactive({
      show: false,
      message: '',
      type: 'success' // 'success', 'error', 'warning'
    });

    // Computed properties
    const toastIcon = computed(() => {
      const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle'
      };
      return icons[toast.type] || icons.success;
    });

    // Methods
    const fetchCustomers = async () => {
      loading.value = true;
      try {
        const params = new URLSearchParams();
        if (filters.search) params.append('search', filters.search);
        if (filters.status) params.append('status', filters.status);
        params.append('page', filters.page);

        const response = await axios.get(`/api/admin/customers?${params}`);
        customers.value = response.data;
      } catch (error) {
        showToast('Failed to fetch customers', 'error');
        console.error('Error fetching customers:', error);
      } finally {
        loading.value = false;
      }
    };

    const openCreateModal = () => {
      modalMode.value = 'create';
      resetForm();
      showModal.value = true;
    };

    const editCustomer = (customer) => {
      modalMode.value = 'edit';
      selectedCustomer.value = customer;
      Object.assign(form, {
        name: customer.name,
        email: customer.email,
        password: '',
        email_verified: !!customer.email_verified_at
      });
      showModal.value = true;
    };

    const viewCustomer = (customer) => {
      modalMode.value = 'view';
      selectedCustomer.value = customer;
      showModal.value = true;
    };

    const closeModal = () => {
      showModal.value = false;
      resetForm();
      errors.value = {};
    };

    const resetForm = () => {
      Object.assign(form, {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        email_verified: false
      });
    };

    const saveCustomer = async () => {
      submitting.value = true;
      errors.value = {};
      
      try {
        const url = modalMode.value === 'create' 
          ? '/api/admin/customers' 
          : `/api/admin/customers/${selectedCustomer.value.id}`;
        
        const method = modalMode.value === 'create' ? 'post' : 'put';
        
        await axios[method](url, form);
        
        showToast(
          modalMode.value === 'create' 
            ? 'Customer created successfully' 
            : 'Customer updated successfully',
          'success'
        );
        
        closeModal();
        fetchCustomers();
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors;
        } else {
          showToast('Failed to save customer', 'error');
        }
        console.error('Error saving customer:', error);
      } finally {
        submitting.value = false;
      }
    };

    const deleteCustomer = async (customer) => {
      if (!confirm(`Are you sure you want to delete "${customer.name}"?`)) {
        return;
      }
      
      try {
        await axios.delete(`/api/admin/customers/${customer.id}`);
        showToast('Customer deleted successfully', 'success');
        fetchCustomers();
      } catch (error) {
        showToast('Failed to delete customer', 'error');
        console.error('Error deleting customer:', error);
      }
    };

    const changePage = (page) => {
      filters.page = page;
      fetchCustomers();
    };

    const formatDate = (dateString) => {
      if (!dateString) return '';
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    };

    const showToast = (message, type = 'success') => {
      toast.message = message;
      toast.type = type;
      toast.show = true;
      setTimeout(() => {
        toast.show = false;
      }, 5000);
    };

    const hideToast = () => {
      toast.show = false;
    };

    // Debounced search
    let searchTimeout;
    const debouncedSearch = () => {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        filters.page = 1;
        fetchCustomers();
      }, 500);
    };

    // Watchers
    watch(() => filters.status, () => {
      filters.page = 1;
      fetchCustomers();
    });

    // Lifecycle
    onMounted(() => {
      fetchCustomers();
    });

    return {
      // Data
      customers,
      loading,
      submitting,
      showModal,
      modalMode,
      selectedCustomer,
      filters,
      form,
      errors,
      toast,
      
      // Computed
      toastIcon,
      
      // Methods
      fetchCustomers,
      openCreateModal,
      editCustomer,
      viewCustomer,
      closeModal,
      saveCustomer,
      deleteCustomer,
      changePage,
      formatDate,
      showToast,
      hideToast,
      debouncedSearch
    };
  }
};
</script>

<style scoped>
.customer-management {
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

.table-auto {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 2rem;
}

th,
td {
  border: 1px solid #e5e7eb;
  padding: 0.75rem 1.5rem;
  text-align: left;
  vertical-align: middle;
  white-space: nowrap;
}

th {
  background-color: #f3f4f6;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.875rem;
  color: #374151;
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

.checkbox-group {
  grid-column: span 2;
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

.form-input {
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  font-size: 1rem;
}

.form-input.error {
  border-color: #ef4444;
}

.error-message {
  color: #ef4444;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  margin-top: 2rem;
}

.customer-details {
  max-width: 100%;
}

.detail-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.detail-item label {
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
}

.detail-item span {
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

.customer-orders {
  margin-top: 1.5rem;
}

.customer-orders label {
  display: block;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
}

.customer-orders ul {
  padding-left: 1rem;
}

.customer-orders li {
  color: #1f2937;
  margin-bottom: 0.5rem;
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
  .customer-management {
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
  
  .form-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 480px) {
  .page-title {
    font-size: 1.5rem;
  }
  
  .pagination {
    flex-direction: column;
    gap: 0.5rem;
  }
}
</style>

