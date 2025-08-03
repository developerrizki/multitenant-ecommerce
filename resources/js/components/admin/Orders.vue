<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Orders Management</h1>
        <p class="text-gray-600 mt-1">Manage and track customer orders</p>
      </div>
      <div class="flex space-x-3">
        <!-- Status Filter -->
        <select
          v-model="selectedStatus"
          @change="filterOrders"
          class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">All Status</option>
          <option value="pending">Pending</option>
          <option value="processing">Processing</option>
          <option value="shipped">Shipped</option>
          <option value="delivered">Delivered</option>
          <option value="cancelled">Cancelled</option>
        </select>
        
        <!-- Refresh Button -->
        <button
          @click="fetchOrders"
          class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center gap-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
          Refresh
        </button>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Orders Table -->
    <div v-else class="bg-white shadow-sm rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Order
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Customer
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Items
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Total
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Date
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">#{{ order.order_number || order.id }}</div>
                <div class="text-sm text-gray-500">ID: {{ order.id }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ order.user?.name || 'Guest' }}</div>
                <div class="text-sm text-gray-500">{{ order.user?.email || '' }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900">
                  {{ order.order_items?.length || 0 }} item(s)
                </div>
                <div v-if="order.order_items && order.order_items.length > 0" class="text-xs text-gray-500">
                  {{ order.order_items.slice(0, 2).map(item => item.product?.name).join(', ') }}
                  <span v-if="order.order_items.length > 2">...</span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ formatCurrency(order.total_amount) }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <select
                  :value="order.status"
                  @change="updateOrderStatus(order, $event.target.value)"
                  :class="getStatusSelectClass(order.status)"
                  class="text-xs font-medium rounded-full px-2 py-1 border-0 focus:ring-2 focus:ring-blue-500"
                >
                  <option value="pending">Pending</option>
                  <option value="processing">Processing</option>
                  <option value="shipped">Shipped</option>
                  <option value="delivered">Delivered</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(order.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="viewOrderDetails(order)"
                  class="text-blue-600 hover:text-blue-900 mr-3"
                >
                  View
                </button>
                <button
                  @click="deleteOrder(order)"
                  class="text-red-600 hover:text-red-900"
                  :disabled="order.status === 'delivered'"
                >
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="orders.data && orders.data.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No orders found</h3>
          <p class="mt-1 text-sm text-gray-500">
            {{ selectedStatus ? 'No orders with this status.' : 'Orders will appear here when customers place them.' }}
          </p>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="orders.data && orders.data.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        <div class="flex items-center justify-between">
          <div class="flex-1 flex justify-between sm:hidden">
            <button
              @click="changePage(orders.current_page - 1)"
              :disabled="!orders.prev_page_url"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
            >
              Previous
            </button>
            <button
              @click="changePage(orders.current_page + 1)"
              :disabled="!orders.next_page_url"
              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
            >
              Next
            </button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Showing {{ orders.from }} to {{ orders.to }} of {{ orders.total }} results
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                <button
                  @click="changePage(orders.current_page - 1)"
                  :disabled="!orders.prev_page_url"
                  class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                >
                  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                  </svg>
                </button>
                
                <button
                  v-for="page in visiblePages"
                  :key="page"
                  @click="changePage(page)"
                  :class="[
                    'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                    page === orders.current_page
                      ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                      : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                  ]"
                >
                  {{ page }}
                </button>

                <button
                  @click="changePage(orders.current_page + 1)"
                  :disabled="!orders.next_page_url"
                  class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                >
                  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                  </svg>
                </button>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Order Details Modal -->
    <div v-if="showDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <!-- Modal Header -->
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-medium text-gray-900">
              Order Details - #{{ selectedOrder?.order_number || selectedOrder?.id }}
            </h3>
            <button
              @click="closeDetailsModal"
              class="text-gray-400 hover:text-gray-600"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <div v-if="selectedOrder" class="space-y-6">
            <!-- Order Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">Customer Information</h4>
                <p class="text-sm text-gray-600">{{ selectedOrder.user?.name || 'Guest' }}</p>
                <p class="text-sm text-gray-600">{{ selectedOrder.user?.email || '' }}</p>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">Order Status</h4>
                <span :class="getStatusClass(selectedOrder.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                  {{ formatStatus(selectedOrder.status) }}
                </span>
              </div>
              <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-medium text-gray-900 mb-2">Total Amount</h4>
                <p class="text-lg font-bold text-gray-900">{{ formatCurrency(selectedOrder.total_amount) }}</p>
              </div>
            </div>

            <!-- Addresses -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <h4 class="font-medium text-gray-900 mb-3">Shipping Address</h4>
                <div class="bg-gray-50 p-4 rounded-lg text-sm text-gray-600">
                  <p>{{ selectedOrder.shipping_address?.street }}</p>
                  <p>{{ selectedOrder.shipping_address?.city }}, {{ selectedOrder.shipping_address?.state }} {{ selectedOrder.shipping_address?.zip }}</p>
                  <p>{{ selectedOrder.shipping_address?.country }}</p>
                </div>
              </div>
              <div>
                <h4 class="font-medium text-gray-900 mb-3">Billing Address</h4>
                <div class="bg-gray-50 p-4 rounded-lg text-sm text-gray-600">
                  <p>{{ selectedOrder.billing_address?.street }}</p>
                  <p>{{ selectedOrder.billing_address?.city }}, {{ selectedOrder.billing_address?.state }} {{ selectedOrder.billing_address?.zip }}</p>
                  <p>{{ selectedOrder.billing_address?.country }}</p>
                </div>
              </div>
            </div>

            <!-- Order Items -->
            <div>
              <h4 class="font-medium text-gray-900 mb-3">Order Items</h4>
              <div class="bg-gray-50 rounded-lg overflow-hidden">
                <table class="min-w-full">
                  <thead class="bg-gray-100">
                    <tr>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    <tr v-for="item in selectedOrder.order_items" :key="item.id">
                      <td class="px-4 py-2 text-sm text-gray-900">{{ item.product?.name || 'Product not found' }}</td>
                      <td class="px-4 py-2 text-sm text-gray-600">{{ item.quantity }}</td>
                      <td class="px-4 py-2 text-sm text-gray-600">{{ formatCurrency(item.unit_price) }}</td>
                      <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ formatCurrency(item.total_price) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button
              @click="closeDetailsModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md"
            >
              Close
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Success/Error Messages -->
    <div v-if="message" class="fixed top-4 right-4 z-50">
      <div 
        :class="[
          'px-4 py-2 rounded-md shadow-md text-white',
          message.type === 'success' ? 'bg-green-500' : 'bg-red-500'
        ]"
      >
        {{ message.text }}
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Orders',
  data() {
    return {
      orders: {
        data: [],
        current_page: 1,
        last_page: 1,
        total: 0,
        from: 0,
        to: 0,
        prev_page_url: null,
        next_page_url: null
      },
      loading: false,
      selectedStatus: '',
      showDetailsModal: false,
      selectedOrder: null,
      message: null
    }
  },
  computed: {
    visiblePages() {
      const current = this.orders.current_page
      const last = this.orders.last_page
      const delta = 2
      const range = []
      const rangeWithDots = []

      for (let i = Math.max(2, current - delta); i <= Math.min(last - 1, current + delta); i++) {
        range.push(i)
      }

      if (current - delta > 2) {
        rangeWithDots.push(1, '...')
      } else {
        rangeWithDots.push(1)
      }

      rangeWithDots.push(...range)

      if (current + delta < last - 1) {
        rangeWithDots.push('...', last)
      } else if (last > 1) {
        rangeWithDots.push(last)
      }

      return rangeWithDots.filter(item => item !== '...' && typeof item === 'number')
    }
  },
  mounted() {
    this.fetchOrders()
  },
  methods: {
    async fetchOrders(page = 1) {
      this.loading = true
      try {
        let url = `/api/admin/orders?page=${page}`
        if (this.selectedStatus) {
          url += `&status=${this.selectedStatus}`
        }
        
        const response = await this.$http.get(url)
        this.orders = response.data
      } catch (error) {
        this.showMessage('Failed to fetch orders', 'error')
        console.error('Error fetching orders:', error)
      } finally {
        this.loading = false
      }
    },

    async updateOrderStatus(order, newStatus) {
      try {
        const response = await this.$http.put(`/api/orders/${order.id}/status`, {
          status: newStatus
        })
        
        // Update the order in the list
        const index = this.orders.data.findIndex(o => o.id === order.id)
        if (index !== -1) {
          this.orders.data.splice(index, 1, response.data)
        }
        
        this.showMessage('Order status updated successfully', 'success')
      } catch (error) {
        this.showMessage('Failed to update order status', 'error')
        console.error('Error updating order status:', error)
      }
    },

    async deleteOrder(order) {
      if (!confirm(`Are you sure you want to delete order #${order.order_number || order.id}?`)) {
        return
      }

      try {
        await this.$http.delete(`/api/orders/${order.id}`)
        this.orders.data = this.orders.data.filter(o => o.id !== order.id)
        this.showMessage('Order deleted successfully', 'success')
      } catch (error) {
        this.showMessage('Failed to delete order', 'error')
        console.error('Error deleting order:', error)
      }
    },

    async viewOrderDetails(order) {
      try {
        const response = await this.$http.get(`/api/orders/${order.id}`)
        this.selectedOrder = response.data
        this.showDetailsModal = true
      } catch (error) {
        this.showMessage('Failed to load order details', 'error')
        console.error('Error fetching order details:', error)
      }
    },

    closeDetailsModal() {
      this.showDetailsModal = false
      this.selectedOrder = null
    },

    filterOrders() {
      this.fetchOrders(1)
    },

    changePage(page) {
      if (page >= 1 && page <= this.orders.last_page) {
        this.fetchOrders(page)
      }
    },

    formatCurrency(amount) {
      return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
      }).format(amount || 0)
    },

    formatDate(dateString) {
      if (!dateString) return ''
      const date = new Date(dateString)
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    },

    formatStatus(status) {
      return status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ')
    },

    getStatusClass(status) {
      const statusClasses = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'processing': 'bg-blue-100 text-blue-800',
        'shipped': 'bg-indigo-100 text-indigo-800',
        'delivered': 'bg-green-100 text-green-800',
        'cancelled': 'bg-red-100 text-red-800'
      }
      return statusClasses[status] || 'bg-gray-100 text-gray-800'
    },

    getStatusSelectClass(status) {
      const statusClasses = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'processing': 'bg-blue-100 text-blue-800',
        'shipped': 'bg-indigo-100 text-indigo-800',
        'delivered': 'bg-green-100 text-green-800',
        'cancelled': 'bg-red-100 text-red-800'
      }
      return statusClasses[status] || 'bg-gray-100 text-gray-800'
    },

    showMessage(text, type = 'success') {
      this.message = { text, type }
      setTimeout(() => {
        this.message = null
      }, 3000)
    }
  }
}
</script>

<style scoped>
/* Custom styles for select dropdown */
select {
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
  background-position: right 0.5rem center;
  background-repeat: no-repeat;
  background-size: 1.5em 1.5em;
  padding-right: 2.5rem;
}
</style>