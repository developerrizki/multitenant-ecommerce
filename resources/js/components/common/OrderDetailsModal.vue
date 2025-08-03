<!-- resources/js/components/common/OrderDetailsModal.vue -->

<template>
  <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background overlay -->
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <Transition
        enter-active-class="ease-out duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="$emit('close')"></div>
      </Transition>

      <!-- This element is to trick the browser into centering the modal contents. -->
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

      <!-- Modal panel -->
      <Transition
        enter-active-class="ease-out duration-300"
        enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        enter-to-class="opacity-100 translate-y-0 sm:scale-100"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100 translate-y-0 sm:scale-100"
        leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
      >
        <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
          <!-- Modal Header -->
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center">
                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                  <DocumentTextIcon class="h-6 w-6 text-blue-600" aria-hidden="true" />
                </div>
                <div class="ml-4">
                  <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                    Order #{{ order.order_number }}
                  </h3>
                  <p class="text-sm text-gray-500">
                    Placed on {{ formatDate(order.created_at) }}
                  </p>
                </div>
              </div>
              <button
                @click="$emit('close')"
                class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
              >
                <span class="sr-only">Close</span>
                <XMarkIcon class="h-6 w-6" aria-hidden="true" />
              </button>
            </div>

            <!-- Order Status and Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
              <div class="bg-gray-50 rounded-lg p-4">
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                  <span :class="getStatusClasses(order.status)">
                    {{ formatStatus(order.status) }}
                  </span>
                </dd>
              </div>
              <div class="bg-gray-50 rounded-lg p-4">
                <dt class="text-sm font-medium text-gray-500">Total Amount</dt>
                <dd class="mt-1 text-2xl font-semibold text-gray-900">
                  ${{ parseFloat(order.total_amount).toFixed(2) }}
                </dd>
              </div>
              <div class="bg-gray-50 rounded-lg p-4">
                <dt class="text-sm font-medium text-gray-500">Items</dt>
                <dd class="mt-1 text-2xl font-semibold text-gray-900">
                  {{ order.order_items.length }}
                </dd>
              </div>
            </div>
          </div>

          <!-- Modal Body -->
          <div class="bg-white px-4 pb-4 sm:px-6 sm:pb-6 max-h-96 overflow-y-auto">
            <!-- Order Items -->
            <div class="mb-6">
              <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <ShoppingBagIcon class="w-5 h-5 mr-2" />
                Order Items
              </h4>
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
                      class="w-16 h-16 rounded-lg object-cover object-center"
                    />
                  </div>
                  <div class="flex-1 min-w-0">
                    <h5 class="text-sm font-medium text-gray-900 truncate">
                      {{ item.product.name }}
                    </h5>
                    <p class="text-sm text-gray-500">
                      SKU: {{ item.product.sku }}
                    </p>
                    <div class="flex items-center mt-1 space-x-4 text-sm">
                      <span class="text-gray-500">Qty: {{ item.quantity }}</span>
                      <span class="text-gray-500">Unit Price: ${{ parseFloat(item.unit_price).toFixed(2) }}</span>
                    </div>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-medium text-gray-900">
                      ${{ parseFloat(item.total_price).toFixed(2) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Shipping and Billing Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <!-- Shipping Address -->
              <div>
                <h4 class="text-lg font-medium text-gray-900 mb-3 flex items-center">
                  <TruckIcon class="w-5 h-5 mr-2" />
                  Shipping Address
                </h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                  <div class="text-sm text-gray-600">
                    <p class="font-medium text-gray-900">
                      {{ order.shipping_address.name || `${order.user?.name || 'Customer'}` }}
                    </p>
                    <p>{{ order.shipping_address.street }}</p>
                    <p v-if="order.shipping_address.apartment">{{ order.shipping_address.apartment }}</p>
                    <p>
                      {{ order.shipping_address.city }}, {{ order.shipping_address.state }} {{ order.shipping_address.zip }}
                    </p>
                    <p>{{ order.shipping_address.country }}</p>
                    <p v-if="order.shipping_address.phone" class="mt-2">
                      <span class="font-medium">Phone:</span> {{ order.shipping_address.phone }}
                    </p>
                  </div>
                </div>
              </div>

              <!-- Order Summary -->
              <div>
                <h4 class="text-lg font-medium text-gray-900 mb-3 flex items-center">
                  <CalculatorIcon class="w-5 h-5 mr-2" />
                  Order Summary
                </h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                  <dl class="text-sm space-y-2">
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
                    <div class="flex justify-between font-medium text-base border-t border-gray-200 pt-2">
                      <dt class="text-gray-900">Total:</dt>
                      <dd class="text-gray-900">${{ parseFloat(order.total_amount).toFixed(2) }}</dd>
                    </div>
                  </dl>
                </div>
              </div>
            </div>

            <!-- Payment Information -->
            <div class="mb-6" v-if="order.payment_method">
              <h4 class="text-lg font-medium text-gray-900 mb-3 flex items-center">
                <CreditCardIcon class="w-5 h-5 mr-2" />
                Payment Information
              </h4>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="flex items-center justify-between">
                  <div class="flex items-center">
                    <div class="w-8 h-8 bg-gray-200 rounded flex items-center justify-center mr-3">
                      <CreditCardIcon class="w-4 h-4 text-gray-600" />
                    </div>
                    <div>
                      <p class="text-sm font-medium text-gray-900">
                        {{ formatPaymentMethod(order.payment_method) }}
                      </p>
                      <p class="text-xs text-gray-500">
                        Paid on {{ formatDate(order.created_at) }}
                      </p>
                    </div>
                  </div>
                  <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">
                    Paid
                  </span>
                </div>
              </div>
            </div>

            <!-- Order Timeline -->
            <div class="mb-6">
              <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                <ClockIcon class="w-5 h-5 mr-2" />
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
                          'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white',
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

            <!-- Additional Notes -->
            <div v-if="order.notes" class="mb-6">
              <h4 class="text-lg font-medium text-gray-900 mb-3 flex items-center">
                <ChatBubbleLeftEllipsisIcon class="w-5 h-5 mr-2" />
                Order Notes
              </h4>
              <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-sm text-gray-700">{{ order.notes }}</p>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
              v-if="order.status !== 'cancelled'"
              @click="downloadInvoice"
              :disabled="downloadingInvoice"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              <DocumentArrowDownIcon class="w-4 h-4 mr-2" />
              {{ downloadingInvoice ? 'Downloading...' : 'Download Invoice' }}
            </button>
            <button
              v-if="order.status === 'shipped'"
              @click="trackOrder"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
            >
              <TruckIcon class="w-4 h-4 mr-2" />
              Track Order
            </button>
            <button
              @click="$emit('close')"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm"
            >
              Close
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue';
import {
  XMarkIcon,
  DocumentTextIcon,
  ShoppingBagIcon,
  TruckIcon,
  CalculatorIcon,
  CreditCardIcon,
  ClockIcon,
  ChatBubbleLeftEllipsisIcon,
  DocumentArrowDownIcon,
  CheckCircleIcon,
  ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline';
import axios from 'axios';

export default {
  name: 'OrderDetailsModal',
  components: {
    XMarkIcon,
    DocumentTextIcon,
    ShoppingBagIcon,
    TruckIcon,
    CalculatorIcon,
    CreditCardIcon,
    ClockIcon,
    ChatBubbleLeftEllipsisIcon,
    DocumentArrowDownIcon,
    CheckCircleIcon,
    ExclamationTriangleIcon,
  },
  props: {
    order: {
      type: Object,
      required: true,
    },
  },
  emits: ['close', 'track', 'download-invoice'],
  setup(props, { emit }) {
    const downloadingInvoice = ref(false);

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

    const formatPaymentMethod = (method) => {
      const methodMap = {
        card: 'Credit/Debit Card',
        paypal: 'PayPal',
        stripe: 'Stripe',
        bank_transfer: 'Bank Transfer',
      };
      return methodMap[method] || method;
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

    const downloadInvoice = async () => {
      downloadingInvoice.value = true;
      
      try {
        const response = await axios.get(`/api/orders/${props.order.id}/invoice`, {
          responseType: 'blob',
        });
        
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.download = `invoice-${props.order.order_number}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
        
        emit('download-invoice', props.order);
      } catch (error) {
        console.error('Error downloading invoice:', error);
      } finally {
        downloadingInvoice.value = false;
      }
    };

    const trackOrder = () => {
      emit('track', props.order);
    };

    return {
      downloadingInvoice,
      formatDate,
      formatShortDate,
      formatStatus,
      formatPaymentMethod,
      getStatusClasses,
      getProductImage,
      calculateSubtotal,
      calculateShipping,
      calculateTax,
      getOrderTimeline,
      downloadInvoice,
      trackOrder,
    };
  },
};
</script>

<style scoped>
/* Custom scrollbar for modal body */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Timeline styles */
.flow-root ul li:last-child .absolute {
  display: none;
}

/* Modal backdrop blur effect */
.bg-gray-500 {
  backdrop-filter: blur(4px);
}

/* Enhanced focus styles */
button:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Smooth transitions */
.transition-colors {
  transition: color 0.2s ease-in-out, background-color 0.2s ease-in-out;
}

/* Product image hover effects */
img:hover {
  transform: scale(1.02);
  transition: transform 0.2s ease-in-out;
}

/* Status badge styles */
.inline-flex.items-center.px-2\.5 {
  font-weight: 500;
}

/* Modal shadow enhancement */
.shadow-xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Responsive text scaling */
@media (max-width: 640px) {
  .text-lg {
    font-size: 1rem;
    line-height: 1.5rem;
  }
  
  .text-2xl {
    font-size: 1.25rem;
    line-height: 1.75rem;
  }
}

/* Print styles */
@media print {
  .bg-gray-500 {
    display: none;
  }
  
  .fixed {
    position: relative;
  }
  
  .shadow-xl {
    box-shadow: none;
  }
}
</style>