<!-- resources/js/components/pages/Orders.vue -->

<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
        <p class="mt-2 text-sm text-gray-600">
          Track and manage your order history
        </p>
      </div>
      
      <!-- Quick Actions -->
      <div class="mt-4 md:mt-0 flex flex-col sm:flex-row gap-3">
        <router-link
          to="/products"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          <ShoppingBagIcon class="w-4 h-4 mr-2" />
          Continue Shopping
        </router-link>
        
        <button
          @click="refreshOrders"
          :disabled="refreshing"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
        >
          <ArrowPathIcon :class="['w-4 h-4 mr-2', { 'animate-spin': refreshing }]" />
          {{ refreshing ? 'Refreshing...' : 'Refresh' }}
        </button>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
      <div class="flex-1">
        <div class="relative">
          <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search orders by order number or product..."
            class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            @input="debouncedSearch"
          />
        </div>
      </div>
      
      <div class="flex gap-2">
        <select
          v-model="statusFilter"
          @change="fetchOrders"
          class="px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
        >
          <option value="">All Status</option>
          <option value="pending">Pending</option>
          <option value="processing">Processing</option>
          <option value="shipped">Shipped</option>
          <option value="delivered">Delivered</option>
          <option value="cancelled">Cancelled</option>
        </select>
        
        <select
          v-model="dateFilter"
          @change="fetchOrders"
          class="px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
        >
          <option value="">All Time</option>
          <option value="7">Last 7 days</option>
          <option value="30">Last 30 days</option>
          <option value="90">Last 3 months</option>
          <option value="365">Last year</option>
        </select>
        
        <button
          v-if="hasActiveFilters"
          @click="clearFilters"
          class="px-4 py-2 text-sm text-red-600 hover:text-red-500 border border-red-300 rounded-md hover:bg-red-50"
        >
          <XMarkIcon class="w-4 h-4" />
        </button>
      </div>
    </div>

    <!-- Active Filters Display -->
    <div v-if="hasActiveFilters" class="mb-6 flex flex-wrap items-center gap-2">
      <span class="text-sm text-gray-500">Filters:</span>
      
      <span
        v-if="searchQuery"
        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
      >
        Search: "{{ searchQuery }}"
        <button @click="searchQuery = ''; fetchOrders()" class="ml-2 hover:text-blue-600">
          <XMarkIcon class="h-3 w-3" />
        </button>
      </span>
      
      <span
        v-if="statusFilter"
        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"
      >
        Status: {{ formatStatus(statusFilter) }}
        <button @click="statusFilter = ''; fetchOrders()" class="ml-2 hover:text-green-600">
          <XMarkIcon class="h-3 w-3" />
        </button>
      </span>
      
      <span
        v-if="dateFilter"
        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
      >
        {{ getDateFilterLabel(dateFilter) }}
        <button @click="dateFilter = ''; fetchOrders()" class="ml-2 hover:text-purple-600">
          <XMarkIcon class="h-3 w-3" />
        </button>
      </span>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
    </div>

    <!-- Empty State -->
    <div v-else-if="orders.length === 0 && !loading" class="text-center py-12">
      <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
        <ShoppingBagIcon class="w-12 h-12 text-gray-400" />
      </div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">
        {{ hasActiveFilters ? 'No orders found' : 'No orders yet' }}
      </h3>
      <p class="text-sm text-gray-500 mb-6">
        {{ 
          hasActiveFilters 
            ? 'Try adjusting your search or filter criteria.' 
            : 'Start shopping to place your first order.' 
        }}
      </p>
      <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <router-link
          v-if="!hasActiveFilters"
          to="/products"
          class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700"
        >
          <ShoppingBagIcon class="w-5 h-5 mr-2" />
          Start Shopping
        </router-link>
        <button
          v-else
          @click="clearFilters"
          class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
        >
          <XMarkIcon class="w-4 h-4 mr-2" />
          Clear Filters
        </button>
      </div>
    </div>

    <!-- Orders List -->
    <div v-else class="space-y-6">
      <div
        v-for="order in orders"
        :key="order.id"
        class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow duration-200"
      >
        <!-- Order Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-6">
              <div>
                <h3 class="text-sm font-medium text-gray-900">
                  Order #{{ order.order_number }}
                </h3>
                <p class="text-sm text-gray-500">
                  Placed on {{ formatDate(order.created_at) }}
                </p>
              </div>
              
              <div class="flex items-center space-x-4">
                <span :class="getStatusClasses(order.status)">
                  {{ formatStatus(order.status) }}
                </span>
                <span class="text-sm font-medium text-gray-900">
                  ${{ parseFloat(order.total_amount).toFixed(2) }}
                </span>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-3 sm:mt-0 flex items-center space-x-2">
              <button
                @click="toggleOrderDetails(order.id)"
                class="inline-flex items-center px-3 py-1 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                {{ expandedOrders.includes(order.id) ? 'Hide' : 'View' }} Details
                <ChevronDownIcon 
                  :class="[
                    'ml-1 w-4 h-4 transition-transform duration-200',
                    expandedOrders.includes(order.id) ? 'rotate-180' : ''
                  ]" 
                />
              </button>
              
              <div class="relative" v-if="getOrderActions(order).length > 0">
                <button
                  @click="toggleActionMenu(order.id)"
                  class="inline-flex items-center px-3 py-1 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                >
                  Actions
                  <ChevronDownIcon class="ml-1 w-4 h-4" />
                </button>
                
                <!-- Action Menu -->
                <div
                  v-if="activeActionMenu === order.id"
                  class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-10"
                >
                  <div class="py-1">
                    <button
                      v-for="action in getOrderActions(order)"
                      :key="action.key"
                      @click="handleOrderAction(action.key, order)"
                      :class="[
                        'block w-full text-left px-4 py-2 text-sm hover:bg-gray-100 transition-colors duration-200',
                        action.danger ? 'text-red-700 hover:bg-red-50' : 'text-gray-700'
                      ]"
                    >
                      <component :is="action.icon" class="inline w-4 h-4 mr-2" />
                      {{ action.label }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Items (Collapsed View) -->
        <div v-if="!expandedOrders.includes(order.id)" class="px-6 py-4">
          <div class="flex items-center space-x-4">
            <div class="flex -space-x-2">
              <img
                v-for="(item, index) in order.order_items.slice(0, 3)"
                :key="item.id"
                :src="getProductImage(item.product)"
                :alt="item.product.name"
                class="w-10 h-10 rounded-full border-2 border-white object-cover cursor-pointer hover:scale-110 transition-transform duration-200"
                @click="goToProduct(item.product.id)"
              />
              <div
                v-if="order.order_items.length > 3"
                class="w-10 h-10 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs font-medium text-gray-500"
              >
                +{{ order.order_items.length - 3 }}
              </div>
            </div>
            <div class="flex-1">
              <p class="text-sm text-gray-900">
                {{ order.order_items.length }} {{ order.order_items.length === 1 ? 'item' : 'items' }}
              </p>
              <p class="text-xs text-gray-500">
                {{ order.order_items.slice(0, 2).map(item => item.product.name).join(', ') }}
                {{ order.order_items.length > 2 ? '...' : '' }}
              </p>
            </div>
            
            <!-- Track Order Button -->
            <div v-if="order.status === 'shipped'">
              <button
                @click="trackOrder(order)"
                class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200"
              >
                <TruckIcon class="w-4 h-4 mr-1" />
                Track
              </button>
            </div>
          </div>
        </div>

        <!-- Order Details (Expanded View) -->
        <Transition
          enter-active-class="transition duration-300 ease-out"
          enter-from-class="opacity-0 transform -translate-y-2"
          enter-to-class="opacity-100 transform translate-y-0"
          leave-active-class="transition duration-200 ease-in"
          leave-from-class="opacity-100 transform translate-y-0"
          leave-to-class="opacity-0 transform -translate-y-2"
        >
          <div v-if="expandedOrders.includes(order.id)" class="border-t border-gray-200">
            <!-- Items List -->
            <div class="px-6 py-4">
              <h4 class="text-sm font-medium text-gray-900 mb-4">Order Items</h4>
              <div class="space-y-4">
                <div
                  v-for="item in order.order_items"
                  :key="item.id"
                  class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200"
                >
                  <div class="flex-shrink-0">
                    <img
                      :src="getProductImage(item.product)"
                      :alt="item.product.name"
                      class="w-16 h-16 rounded-lg object-cover object-center cursor-pointer hover:scale-105 transition-transform duration-200"
                      @click="goToProduct(item.product.id)"
                    />
                  </div>
                  <div class="flex-1 min-w-0">
                    <h5 class="text-sm font-medium text-gray-900 truncate">
                      <router-link
                        :to="`/products/${item.product.id}`"
                        class="hover:text-blue-600 transition-colors duration-200"
                      >
                        {{ item.product.name }}
                      </router-link>
                    </h5>
                    <p class="text-sm text-gray-500">
                      SKU: {{ item.product.sku }}
                    </p>
                    <div class="flex items-center mt-1 space-x-4 text-sm">
                      <span class="text-gray-500">Qty: {{ item.quantity }}</span>
                      <span class="text-gray-500">Price: ${{ parseFloat(item.unit_price).toFixed(2) }}</span>
                    </div>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-medium text-gray-900">
                      ${{ parseFloat(item.total_price).toFixed(2) }}
                    </p>
                    
                    <!-- Item Actions -->
                    <div class="mt-2 flex flex-col space-y-1">
                      <button
                        v-if="canReorderItem(order, item)"
                        @click="reorderItem(item)"
                        :disabled="reorderingItems.includes(item.id)"
                        class="text-xs text-blue-600 hover:text-blue-500 disabled:opacity-50 transition-colors duration-200"
                      >
                        {{ reorderingItems.includes(item.id) ? 'Adding...' : 'Reorder' }}
                      </button>
                      <button
                        v-if="canReviewItem(order, item)"
                        @click="reviewItem(item)"
                        class="text-xs text-gray-600 hover:text-gray-500 transition-colors duration-200"
                      >
                        {{ item.reviewed ? 'View Review' : 'Write Review' }}
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Shipping & Billing Info -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Shipping Address -->
                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-2 flex items-center">
                    <TruckIcon class="w-4 h-4 mr-1" />
                    Shipping Address
                  </h4>
                  <div class="text-sm text-gray-600 bg-white p-3 rounded-md">
                    <p class="font-medium">{{ order.shipping_address.name || `${order.user?.name || 'Customer'}` }}</p>
                    <p>{{ order.shipping_address.street }}</p>
                    <p v-if="order.shipping_address.apartment">{{ order.shipping_address.apartment }}</p>
                    <p>
                      {{ order.shipping_address.city }}, {{ order.shipping_address.state }} {{ order.shipping_address.zip }}
                    </p>
                    <p>{{ order.shipping_address.country }}</p>
                  </div>
                </div>

                <!-- Order Summary -->
                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-2 flex items-center">
                    <DocumentTextIcon class="w-4 h-4 mr-1" />
                    Order Summary
                  </h4>
                  <div class="bg-white p-3 rounded-md">
                    <dl class="text-sm space-y-1">
                      <div class="flex justify-between">
                        <dt class="text-gray-600">Subtotal:</dt>
                        <dd class="text-gray-900">${{ calculateSubtotal(order).toFixed(2) }}</dd>
                      </div>
                      <div class="flex justify-between">
                        <dt class="text-gray-600">Shipping:</dt>
                        <dd class="text-gray-900">${{ calculateShipping(order).toFixed(2) }}</dd>
                      </div>
                      <div class="flex justify-between">
                        <dt class="text-gray-600">Tax:</dt>
                        <dd class="text-gray-900">${{ calculateTax(order).toFixed(2) }}</dd>
                      </div>
                      <div v-if="order.discount_amount" class="flex justify-between text-green-600">
                        <dt>Discount:</dt>
                        <dd>-${{ parseFloat(order.discount_amount).toFixed(2) }}</dd>
                      </div>
                      <div class="flex justify-between font-medium border-t border-gray-200 pt-1">
                        <dt class="text-gray-900">Total:</dt>
                        <dd class="text-gray-900">${{ parseFloat(order.total_amount).toFixed(2) }}</dd>
                      </div>
                    </dl>
                  </div>
                </div>
              </div>
            </div>

            <!-- Order Timeline -->
            <div class="px-6 py-4 border-t border-gray-200">
              <h4 class="text-sm font-medium text-gray-900 mb-4 flex items-center">
                <ClockIcon class="w-4 h-4 mr-1" />
                Order Timeline
              </h4>
              <div class="flow-root">
                <ul class="-mb-8">
                  <li
                    v-for="(event, eventIdx) in getOrderTimeline(order)"
                    :key="event.id"
                    class="relative pb-8"
                  >
                    <div v-if="eventIdx !== getOrderTimeline(order).length - 1" class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></div>
                    <div class="relative flex space-x-3">
                      <div>
                        <span :class="[
                          'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white transition-all duration-200',
                          event.completed 
                            ? event.type === 'error' 
                              ? 'bg-red-500' 
                              : 'bg-green-500' 
                            : 'bg-gray-400'
                        ]">
                          <component :is="event.icon" class="w-4 h-4 text-white" />
                        </span>
                      </div>
                      <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                        <div>
                          <p :class="[
                            'text-sm',
                            event.completed ? 'text-gray-900 font-medium' : 'text-gray-500'
                          ]">{{ event.title }}</p>
                          <p v-if="event.description" class="text-sm text-gray-500 mt-1">{{ event.description }}</p>
                          <p v-if="event.tracking" class="text-xs text-blue-600 mt-1 font-mono">
                            Tracking: {{ event.tracking }}
                          </p>
                        </div>
                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                          <time v-if="event.completed && event.date" :datetime="event.date">
                            {{ formatShortDate(event.date) }}
                          </time>
                          <span v-else class="text-gray-400">Pending</span>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>

            <!-- Additional Actions Bar -->
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex flex-wrap gap-2 justify-between items-center">
              <div class="flex flex-wrap gap-2">
                <button
                  v-if="order.status !== 'cancelled'"
                  @click="downloadInvoice(order)"
                  :disabled="downloadingInvoice.includes(order.id)"
                  class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-md text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 disabled:opacity-50"
                >
                  <DocumentArrowDownIcon class="w-4 h-4 mr-1" />
                  {{ downloadingInvoice.includes(order.id) ? 'Downloading...' : 'Invoice' }}
                </button>
                
                <button
                  v-if="order.status === 'delivered'"
                  @click="contactSupport(order)"
                  class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-md text-gray-700 bg-white border border-gray-300 hover:bg-gray-50"
                >
                  <ChatBubbleLeftIcon class="w-4 h-4 mr-1" />
                  Support
                </button>
              </div>
              
              <div class="flex gap-2">
                <button
                  v-if="canReorderAll(order)"
                  @click="reorderAllItems(order)"
                  :disabled="reorderingAll.includes(order.id)"
                  class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50"
                >
                  <ArrowPathIcon class="w-4 h-4 mr-1" />
                  {{ reorderingAll.includes(order.id) ? 'Adding...' : 'Reorder All' }}
                </button>
              </div>
            </div>
          </div>
        </Transition>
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
                {{ pagination.total }} orders
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                <button
                  @click="goToPage(pagination.current_page - 1)"
                  :disabled="pagination.current_page <= 1"
                  class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <ChevronLeftIcon class="h-5 w-5" />
                </button>
                
                <button
                  v-for="page in visiblePages"
                  :key="page"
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
                
                <button
                  @click="goToPage(pagination.current_page + 1)"
                  :disabled="pagination.current_page >= pagination.last_page"
                  class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <ChevronRightIcon class="h-5 w-5" />
                </button>
              </nav>
            </div>
          </div>
        </nav>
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
      v-if="showCancelConfirm"
      title="Cancel Order"
      :message="`Are you sure you want to cancel order #${orderToCancel?.order_number}? This action cannot be undone.`"
      confirm-text="Cancel Order"
      cancel-text="Keep Order"
      type="danger"
      :loading="cancellingOrder"
      loading-text="Cancelling..."
      @confirm="confirmCancelOrder"
      @cancel="orderToCancel = null; showCancelConfirm = false"
    />

    <!-- Order Details Modal -->
    <OrderDetailsModal
      v-if="selectedOrderModal"
      :order="selectedOrderModal"
      @close="selectedOrderModal = null"
    />

    <!-- Tracking Modal -->
    <TrackingModal
      v-if="trackingOrder"
      :order="trackingOrder"
      @close="trackingOrder = null"
    />
  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { debounce } from 'lodash';
import { 
  ShoppingBagIcon,
  MagnifyingGlassIcon,
  XMarkIcon,
  ChevronDownIcon,
  ChevronLeftIcon,
  ChevronRightIcon,
  CheckIcon,
  XCircleIcon,
  TruckIcon,
  ClockIcon,
  CheckCircleIcon,
  ExclamationTriangleIcon,
  ArrowPathIcon,
  EyeIcon,
  DocumentDuplicateIcon,
  DocumentArrowDownIcon,
  DocumentTextIcon,
  ChatBubbleLeftIcon
} from '@heroicons/vue/24/outline';
import { useCartStore } from '../../stores/cart';
import ConfirmationModal from '../common/ConfirmationModal.vue';
import OrderDetailsModal from '../common/OrderDetailsModal.vue';
import TrackingModal from '../common/TrackingModal.vue';
import axios from 'axios';

export default {
  name: 'Orders',
  components: {
    ShoppingBagIcon,
    MagnifyingGlassIcon,
    XMarkIcon,
    ChevronDownIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    CheckIcon,
    XCircleIcon,
    TruckIcon,
    ClockIcon,
    CheckCircleIcon,
    ExclamationTriangleIcon,
    ArrowPathIcon,
    EyeIcon,
    DocumentDuplicateIcon,
    DocumentArrowDownIcon,
    DocumentTextIcon,
    ChatBubbleLeftIcon,
    ConfirmationModal,
    OrderDetailsModal,
    TrackingModal,
  },
  setup() {
    const router = useRouter();
    const cartStore = useCartStore();

    const loading = ref(true);
    const refreshing = ref(false);
    const orders = ref([]);
    const pagination = ref(null);
    const searchQuery = ref('');
    const statusFilter = ref('');
    const dateFilter = ref('');
    const expandedOrders = ref([]);
    const activeActionMenu = ref(null);
    const showMessage = ref(false);
    const message = ref('');
    const messageType = ref('success');
    const showCancelConfirm = ref(false);
    const orderToCancel = ref(null);
    const cancellingOrder = ref(false);
    const selectedOrderModal = ref(null);
    const trackingOrder = ref(null);
    const reorderingItems = ref([]);
    const reorderingAll = ref([]);
    const downloadingInvoice = ref([]);

    const hasActiveFilters = computed(() => {
      return searchQuery.value || statusFilter.value || dateFilter.value;
    });

    const visiblePages = computed(() => {
      if (!pagination.value) return [];
      
      const current = pagination.value.current_page;
      const total = pagination.value.last_page;
      const delta = 2;
      
      const range = [];
      for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
        range.push(i);
      }
      
      const rangeWithDots = [];
      if (current - delta > 2) {
        rangeWithDots.push(1, '...');
      } else {
        rangeWithDots.push(1);
      }
      
      rangeWithDots.push(...range);
      
      if (current + delta < total - 1) {
        rangeWithDots.push('...', total);
      } else if (total > 1) {
        rangeWithDots.push(total);
      }
      
      return rangeWithDots.filter(page => page !== '...');
    });

    const fetchOrders = async (page = 1) => {
      if (page === 1) {
        loading.value = true;
      }
      
      try {
        const params = {
          page,
          search: searchQuery.value || undefined,
          status: statusFilter.value || undefined,
          date_filter: dateFilter.value || undefined,
        };
        
        Object.keys(params).forEach(key => {
          if (params[key] === undefined) delete params[key];
        });

        const response = await axios.get('/api/orders', { params });
        
        orders.value = response.data.data;
        pagination.value = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total,
        };
      } catch (error) {
        console.error('Error fetching orders:', error);
        showNotification('Failed to load orders', 'error');
      } finally {
        loading.value = false;
      }
    };

    const refreshOrders = async () => {
      refreshing.value = true;
      try {
        await fetchOrders(pagination.value?.current_page || 1);
        showNotification('Orders refreshed successfully');
      } catch (error) {
        showNotification('Failed to refresh orders', 'error');
      } finally {
        refreshing.value = false;
      }
    };

    const debouncedSearch = debounce(() => {
      fetchOrders();
    }, 300);

    const goToPage = (page) => {
      if (page >= 1 && page <= pagination.value.last_page) {
        fetchOrders(page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    };

    const clearFilters = () => {
      searchQuery.value = '';
      statusFilter.value = '';
      dateFilter.value = '';
      fetchOrders();
    };

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    };

    const formatShortDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    };

    const formatStatus = (status) => {
      const statusMap = {
        pending: 'Pending',
        processing: 'Processing',
        shipped: 'Shipped',
        delivered: 'Delivered',
        cancelled: 'Cancelled',
      };
      return statusMap[status] || status;
    };

    const getDateFilterLabel = (days) => {
      const labels = {
        7: 'Last 7 days',
        30: 'Last 30 days',
        90: 'Last 3 months',
        365: 'Last year',
      };
      return labels[days] || `Last ${days} days`;
    };

    const getStatusClasses = (status) => {
      const baseClasses = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium';
      const statusClasses = {
        pending: 'bg-yellow-100 text-yellow-800',
        processing: 'bg-blue-100 text-blue-800',
        shipped: 'bg-purple-100 text-purple-800',
        delivered: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800',
      };
      return `${baseClasses} ${statusClasses[status] || 'bg-gray-100 text-gray-800'}`;
    };

    const getProductImage = (product) => {
      if (product.images && product.images.length > 0) {
        return product.images[0];
      }
      return '/images/placeholder-product.jpg';
    };

    const goToProduct = (productId) => {
      router.push(`/products/${productId}`);
    };

    const toggleOrderDetails = (orderId) => {
      const index = expandedOrders.value.indexOf(orderId);
      if (index > -1) {
        expandedOrders.value.splice(index, 1);
      } else {
        expandedOrders.value.push(orderId);
      }
      activeActionMenu.value = null; // Close action menu
    };

    const toggleActionMenu = (orderId) => {
      activeActionMenu.value = activeActionMenu.value === orderId ? null : orderId;
    };

    const getOrderActions = (order) => {
      const actions = [];

      if (order.status === 'pending') {
        actions.push({
          key: 'cancel',
          label: 'Cancel Order',
          icon: XCircleIcon,
          danger: true,
        });
      }

      if (order.status === 'delivered') {
        actions.push({
          key: 'reorder',
          label: 'Reorder Items',
          icon: ArrowPathIcon,
        });
      }

      if (order.status === 'shipped') {
        actions.push({
          key: 'track',
          label: 'Track Package',
          icon: TruckIcon,
        });
      }

      actions.push({
        key: 'view',
        label: 'View Details',
        icon: EyeIcon,
      });

      if (order.status !== 'cancelled') {
        actions.push({
          key: 'invoice',
          label: 'Download Invoice',
          icon: DocumentDuplicateIcon,
        });
      }

      if (order.status === 'delivered') {
        actions.push({
          key: 'support',
          label: 'Contact Support',
          icon: ChatBubbleLeftIcon,
        });
      }

      return actions;
    };

    const handleOrderAction = async (actionKey, order) => {
      activeActionMenu.value = null;
      
      switch (actionKey) {
        case 'cancel':
          orderToCancel.value = order;
          showCancelConfirm.value = true;
          break;
        case 'reorder':
          await reorderAllItems(order);
          break;
        case 'track':
          trackOrder(order);
          break;
        case 'view':
          selectedOrderModal.value = order;
          break;
        case 'invoice':
          await downloadInvoice(order);
          break;
        case 'support':
          contactSupport(order);
          break;
      }
    };

    const trackOrder = (order) => {
      trackingOrder.value = order;
    };

    const reorderAllItems = async (order) => {
      if (reorderingAll.value.includes(order.id)) return;
      
      reorderingAll.value.push(order.id);
      
      try {
        let addedCount = 0;
        for (const item of order.order_items) {
          try {
            await cartStore.addToCart(item.product.id, item.quantity);
            addedCount++;
          } catch (error) {
            console.warn(`Failed to add ${item.product.name} to cart:`, error);
          }
        }
        
        if (addedCount === order.order_items.length) {
          showNotification(`All ${addedCount} items added to cart!`);
        } else {
          showNotification(`${addedCount} of ${order.order_items.length} items added to cart`, 'error');
        }
        
        router.push('/cart');
      } catch (error) {
        console.error('Error reordering items:', error);
        showNotification('Failed to reorder items', 'error');
      } finally {
        reorderingAll.value = reorderingAll.value.filter(id => id !== order.id);
      }
    };

    const reorderItem = async (item) => {
      if (reorderingItems.value.includes(item.id)) return;
      
      reorderingItems.value.push(item.id);
      
      try {
        await cartStore.addToCart(item.product.id, item.quantity);
        showNotification(`${item.product.name} added to cart!`);
      } catch (error) {
        console.error('Error adding item to cart:', error);
        showNotification(error.response?.data?.message || 'Failed to add item to cart', 'error');
      } finally {
        reorderingItems.value = reorderingItems.value.filter(id => id !== item.id);
      }
    };

    const confirmCancelOrder = async () => {
      if (!orderToCancel.value) return;
      
      cancellingOrder.value = true;
      
      try {
        await axios.put(`/api/orders/${orderToCancel.value.id}/cancel`);
        
        // Update order status in local state
        const orderIndex = orders.value.findIndex(o => o.id === orderToCancel.value.id);
        if (orderIndex > -1) {
          orders.value[orderIndex].status = 'cancelled';
        }
        
        showNotification('Order cancelled successfully');
      } catch (error) {
        console.error('Error cancelling order:', error);
        showNotification(error.response?.data?.message || 'Failed to cancel order', 'error');
      } finally {
        cancellingOrder.value = false;
        orderToCancel.value = null;
        showCancelConfirm.value = false;
      }
    };

    const downloadInvoice = async (order) => {
      if (downloadingInvoice.value.includes(order.id)) return;
      
      downloadingInvoice.value.push(order.id);
      
      try {
        const response = await axios.get(`/api/orders/${order.id}/invoice`, {
          responseType: 'blob',
        });
        
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.download = `invoice-${order.order_number}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
        
        showNotification('Invoice downloaded successfully');
      } catch (error) {
        console.error('Error downloading invoice:', error);
        showNotification('Failed to download invoice', 'error');
      } finally {
        downloadingInvoice.value = downloadingInvoice.value.filter(id => id !== order.id);
      }
    };

    const contactSupport = (order) => {
      const subject = `Support for Order #${order.order_number}`;
      const body = `Hi, I need help with my order #${order.order_number} placed on ${formatDate(order.created_at)}.`;
      
      window.location.href = `mailto:support@example.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    };

    const canReorderItem = (order, item) => {
      return order.status === 'delivered' && item.product.is_active && item.product.stock_quantity > 0;
    };

    const canReorderAll = (order) => {
      return order.status === 'delivered' && order.order_items.some(item => 
        item.product.is_active && item.product.stock_quantity > 0
      );
    };

    const canReviewItem = (order, item) => {
      return order.status === 'delivered';
    };

    const reviewItem = (item) => {
      router.push(`/products/${item.product.id}?review=true`);
    };

    const calculateSubtotal = (order) => {
      return order.order_items.reduce((sum, item) => sum + parseFloat(item.total_price), 0);
    };

    const calculateShipping = (order) => {
      const subtotal = calculateSubtotal(order);
      return subtotal >= 50 ? 0 : 5;
    };

    const calculateTax = (order) => {
      const subtotal = calculateSubtotal(order);
      return subtotal * 0.08; // 8% tax
    };

    const getOrderTimeline = (order) => {
      const timeline = [
        {
          id: 1,
          title: 'Order Placed',
          description: 'Your order has been placed successfully',
          icon: CheckCircleIcon,
          completed: true,
          date: order.created_at,
          type: 'success',
        },
        {
          id: 2,
          title: 'Payment Confirmed',
          description: 'Payment has been processed',
          icon: CheckCircleIcon,
          completed: true,
          date: order.created_at,
          type: 'success',
        },
        {
          id: 3,
          title: 'Processing',
          description: 'Your order is being prepared',
          icon: ClockIcon,
          completed: ['processing', 'shipped', 'delivered'].includes(order.status),
          date: order.status === 'processing' || order.status === 'shipped' || order.status === 'delivered' ? order.updated_at : null,
          type: 'success',
        },
        {
          id: 4,
          title: 'Shipped',
          description: 'Your order has been shipped',
          icon: TruckIcon,
          completed: ['shipped', 'delivered'].includes(order.status),
          date: order.status === 'shipped' || order.status === 'delivered' ? order.updated_at : null,
          tracking: order.tracking_number || null,
          type: 'success',
        },
        {
          id: 5,
          title: 'Delivered',
          description: 'Your order has been delivered',
          icon: CheckCircleIcon,
          completed: order.status === 'delivered',
          date: order.status === 'delivered' ? order.updated_at : null,
          type: 'success',
        },
      ];

      // Handle cancelled orders
      if (order.status === 'cancelled') {
        timeline.splice(2, timeline.length - 2, {
          id: 3,
          title: 'Cancelled',
          description: 'Your order has been cancelled',
          icon: ExclamationTriangleIcon,
          completed: true,
          date: order.updated_at,
          type: 'error',
        });
      }

      return timeline;
    };

    const showNotification = (msg, type = 'success') => {
      message.value = msg;
      messageType.value = type;
      showMessage.value = true;
      
      setTimeout(() => {
        showMessage.value = false;
      }, 3000);
    };

    // Close action menu when clicking outside
    const handleClickOutside = (event) => {
      if (!event.target.closest('.relative')) {
        activeActionMenu.value = null;
      }
    };

    onMounted(() => {
      fetchOrders();
      document.addEventListener('click', handleClickOutside);
    });

    onUnmounted(() => {
      document.removeEventListener('click', handleClickOutside);
    });

    return {
      loading,
      refreshing,
      orders,
      pagination,
      searchQuery,
      statusFilter,
      dateFilter,
      expandedOrders,
      activeActionMenu,
      showMessage,
      message,
      messageType,
      showCancelConfirm,
      orderToCancel,
      cancellingOrder,
      selectedOrderModal,
      trackingOrder,
      reorderingItems,
      reorderingAll,
      downloadingInvoice,
      hasActiveFilters,
      visiblePages,
      fetchOrders,
      refreshOrders,
      debouncedSearch,
      goToPage,
      clearFilters,
      formatDate,
      formatShortDate,
      formatStatus,
      getDateFilterLabel,
      getStatusClasses,
      getProductImage,
      goToProduct,
      toggleOrderDetails,
      toggleActionMenu,
      getOrderActions,
      handleOrderAction,
      trackOrder,
      reorderAllItems,
      reorderItem,
      confirmCancelOrder,
      canReorderItem,
      canReorderAll,
      canReviewItem,
      reviewItem,
      calculateSubtotal,
      calculateShipping,
      calculateTax,
      getOrderTimeline,
      downloadInvoice,
      contactSupport,
    };
  },
};
</script>

<style scoped>
/* Custom transitions */
.transition-shadow {
  transition: box-shadow 0.2s ease-in-out;
}

/* Action menu positioning */
.relative .absolute {
  z-index: 10;
}

/* Timeline styles */
.flow-root ul li:last-child .absolute {
  display: none;
}

/* Expandable sections */
.space-y-6 > div {
  transition: all 0.3s ease-in-out;
}

/* Loading spinner */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

/* Hover effects */
.hover\:shadow-md:hover {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Order status badge styles */
.inline-flex.items-center.px-2\.5 {
  font-weight: 500;
}

/* Product image hover effects */
.rounded-full {
  transition: transform 0.2s ease-in-out;
}

.rounded-full:hover {
  transform: scale(1.05);
}

/* Action button styles */
button:focus {
  outline: none;
}

.text-xs.text-blue-600:hover,
.text-xs.text-gray-600:hover {
  text-decoration: underline;
}

/* Responsive improvements */
@media (max-width: 640px) {
  .space-x-4 {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .space-x-4 > * + * {
    margin-left: 0;
    margin-top: 0.5rem;
  }
}

/* Custom scrollbar for action menus */
.absolute.bg-white::-webkit-scrollbar {
  width: 4px;
}

.absolute.bg-white::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.absolute.bg-white::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 2px;
}

.absolute.bg-white::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Enhanced focus styles for accessibility */
button:focus-visible,
select:focus-visible,
input:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Print styles for invoices */
@media print {
  .no-print {
    display: none;
  }
}

/* Smooth expansion animation */
.transition.duration-300 {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Filter badge animations */
.inline-flex.items-center.px-3 {
  animation: fadeIn 0.2s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Status badge pulse animation for pending orders */
.bg-yellow-100.text-yellow-800 {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.7;
  }
}

/* Track button special styling */
.text-blue-700.bg-blue-100 {
  position: relative;
  overflow: hidden;
}

.text-blue-700.bg-blue-100::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  transition: left 0.5s;
}

.text-blue-700.bg-blue-100:hover::before {
  left: 100%;
}
</style>