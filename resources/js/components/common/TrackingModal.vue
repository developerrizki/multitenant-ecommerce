<!-- resources/js/components/common/TrackingModal.vue -->

<template>
  <TransitionRoot as="template" :show="true">
    <Dialog as="div" class="relative z-50" @close="$emit('close')">
      <!-- Backdrop -->
      <TransitionChild
        as="template"
        enter="ease-out duration-300"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="ease-in duration-200"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
      </TransitionChild>

      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <TransitionChild
            as="template"
            enter="ease-out duration-300"
            enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            enter-to="opacity-100 translate-y-0 sm:scale-100"
            leave="ease-in duration-200"
            leave-from="opacity-100 translate-y-0 sm:scale-100"
            leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          >
            <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl sm:p-6">
              <!-- Close Button -->
              <div class="absolute top-0 right-0 pt-4 pr-4">
                <button
                  type="button"
                  class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                  @click="$emit('close')"
                >
                  <span class="sr-only">Close</span>
                  <XMarkIcon class="h-6 w-6" />
                </button>
              </div>

              <!-- Header -->
              <div class="sm:flex sm:items-start">
                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                  <TruckIcon class="h-6 w-6 text-blue-600" />
                </div>
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                  <DialogTitle as="h3" class="text-lg font-medium leading-6 text-gray-900">
                    Track Your Order
                  </DialogTitle>
                  <div class="mt-2">
                    <p class="text-sm text-gray-500">
                      Order #{{ order.order_number }} • Placed {{ formatDate(order.created_at) }}
                    </p>
                  </div>
                </div>
              </div>

              <!-- Tracking Information -->
              <div class="mt-6">
                <!-- Tracking Number -->
                <div v-if="trackingNumber" class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                  <div class="flex items-center">
                    <DocumentTextIcon class="h-5 w-5 text-blue-600 mr-2" />
                    <div>
                      <p class="text-sm font-medium text-blue-900">Tracking Number</p>
                      <p class="text-sm text-blue-700 font-mono">{{ trackingNumber }}</p>
                    </div>
                    <button
                      @click="copyTrackingNumber"
                      class="ml-auto p-1 text-blue-600 hover:text-blue-800"
                      title="Copy tracking number"
                    >
                      <ClipboardIcon class="h-4 w-4" />
                    </button>
                  </div>
                </div>

                <!-- Estimated Delivery -->
                <div class="mb-6 flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-lg">
                  <div class="flex items-center">
                    <CalendarIcon class="h-5 w-5 text-green-600 mr-2" />
                    <div>
                      <p class="text-sm font-medium text-green-900">Estimated Delivery</p>
                      <p class="text-sm text-green-700">{{ estimatedDeliveryDate }}</p>
                    </div>
                  </div>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    {{ deliveryStatus }}
                  </span>
                </div>

                <!-- Tracking Timeline -->
                <div class="space-y-6">
                  <h4 class="text-sm font-medium text-gray-900">Tracking Timeline</h4>
                  
                  <div class="flow-root">
                    <ul class="-mb-8">
                      <li
                        v-for="(event, eventIdx) in trackingEvents"
                        :key="event.id"
                        class="relative pb-8"
                      >
                        <div v-if="eventIdx !== trackingEvents.length - 1" class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></div>
                        <div class="relative flex space-x-3">
                          <div>
                            <span :class="[
                              'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white',
                              event.completed ? 'bg-green-500' : event.current ? 'bg-blue-500' : 'bg-gray-300'
                            ]">
                              <component :is="event.icon" class="w-4 h-4 text-white" />
                            </span>
                          </div>
                          <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                            <div>
                              <p :class="[
                                'text-sm',
                                event.completed || event.current ? 'text-gray-900 font-medium' : 'text-gray-500'
                              ]">{{ event.title }}</p>
                              <p class="text-sm text-gray-500 mt-1">{{ event.description }}</p>
                              <p v-if="event.location" class="text-xs text-gray-400 mt-1">
                                <MapPinIcon class="inline w-3 h-3 mr-1" />
                                {{ event.location }}
                              </p>
                            </div>
                            <div class="text-right text-sm whitespace-nowrap text-gray-500">
                              <time v-if="event.completed" :datetime="event.date">
                                {{ formatDateTime(event.date) }}
                              </time>
                              <span v-else-if="event.current" class="text-blue-600 font-medium">In Progress</span>
                              <span v-else class="text-gray-400">Pending</span>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>

                <!-- Carrier Information -->
                <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                  <h4 class="text-sm font-medium text-gray-900 mb-3">Shipping Details</h4>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                      <p class="text-gray-500">Carrier</p>
                      <p class="font-medium text-gray-900">{{ carrierInfo.name }}</p>
                    </div>
                    <div>
                      <p class="text-gray-500">Service</p>
                      <p class="font-medium text-gray-900">{{ carrierInfo.service }}</p>
                    </div>
                    <div>
                      <p class="text-gray-500">Weight</p>
                      <p class="font-medium text-gray-900">{{ packageInfo.weight }}</p>
                    </div>
                    <div>
                      <p class="text-gray-500">Dimensions</p>
                      <p class="font-medium text-gray-900">{{ packageInfo.dimensions }}</p>
                    </div>
                  </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                  <button
                    v-if="trackingNumber"
                    @click="openCarrierTracking"
                    class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    Track on {{ carrierInfo.name }}
                  </button>
                  
                  <button
                    @click="refreshTracking"
                    :disabled="refreshing"
                    class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                  >
                    <ArrowPathIcon :class="['w-4 h-4 mr-2', { 'animate-spin': refreshing }]" />
                    {{ refreshing ? 'Refreshing...' : 'Refresh' }}
                  </button>
                </div>

                <!-- Help Section -->
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                  <div class="flex">
                    <InformationCircleIcon class="h-5 w-5 text-yellow-400 mr-2" />
                    <div class="text-sm">
                      <h5 class="font-medium text-yellow-800">Need Help?</h5>
                      <p class="text-yellow-700 mt-1">
                        If you have questions about your delivery, contact our support team or the carrier directly.
                      </p>
                      <div class="mt-2 flex space-x-4">
                        <button
                          @click="contactSupport"
                          class="text-yellow-800 hover:text-yellow-900 font-medium"
                        >
                          Contact Support
                        </button>
                        <button
                          @click="reportIssue"
                          class="text-yellow-800 hover:text-yellow-900 font-medium"
                        >
                          Report Issue
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { 
  XMarkIcon,
  TruckIcon,
  DocumentTextIcon,
  ClipboardIcon,
  CalendarIcon,
  MapPinIcon,
  ArrowPathIcon,
  InformationCircleIcon,
  CheckCircleIcon,
  ClockIcon,
  HomeIcon
} from '@heroicons/vue/24/outline';

export default {
  name: 'TrackingModal',
  components: {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
    XMarkIcon,
    TruckIcon,
    DocumentTextIcon,
    ClipboardIcon,
    CalendarIcon,
    MapPinIcon,
    ArrowPathIcon,
    InformationCircleIcon,
    CheckCircleIcon,
    ClockIcon,
    HomeIcon,
  },
  props: {
    order: {
      type: Object,
      required: true,
    },
  },
  emits: ['close'],
  setup(props) {
    const refreshing = ref(false);

    // Mock tracking data - in real app, this would come from API
    const trackingNumber = computed(() => {
      return props.order.tracking_number || `TRK${props.order.id}${Date.now().toString().slice(-6)}`;
    });

    const estimatedDeliveryDate = computed(() => {
      const orderDate = new Date(props.order.created_at);
      const deliveryDate = new Date(orderDate);
      deliveryDate.setDate(orderDate.getDate() + (props.order.status === 'delivered' ? 0 : 3));
      
      return deliveryDate.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });
    });

    const deliveryStatus = computed(() => {
      switch (props.order.status) {
        case 'delivered':
          return 'Delivered';
        case 'shipped':
          return 'In Transit';
        default:
          return 'On Time';
      }
    });

    const carrierInfo = ref({
      name: 'FedEx',
      service: 'FedEx Ground',
      trackingUrl: 'https://www.fedex.com/fedextrack/',
    });

    const packageInfo = ref({
      weight: '2.5 lbs',
      dimensions: '12" × 8" × 4"',
    });

    const trackingEvents = computed(() => {
      const baseEvents = [
        {
          id: 1,
          title: 'Order Processed',
          description: 'Your order has been processed and is ready for shipment',
          icon: CheckCircleIcon,
          completed: true,
          current: false,
          date: props.order.created_at,
          location: 'Fulfillment Center, Los Angeles, CA',
        },
        {
          id: 2,
          title: 'Package Picked Up',
          description: 'Package has been picked up by the carrier',
          icon: TruckIcon,
          completed: ['shipped', 'delivered'].includes(props.order.status),
          current: false,
          date: props.order.status === 'shipped' || props.order.status === 'delivered' ? props.order.updated_at : null,
          location: 'Los Angeles, CA',
        },
        {
          id: 3,
          title: 'In Transit',
          description: 'Package is on its way to the destination',
          icon: ClockIcon,
          completed: props.order.status === 'delivered',
          current: props.order.status === 'shipped',
          date: props.order.status === 'delivered' ? props.order.updated_at : null,
          location: props.order.status === 'shipped' ? 'Distribution Center, Phoenix, AZ' : null,
        },
        {
          id: 4,
          title: 'Out for Delivery',
          description: 'Package is out for delivery',
          icon: TruckIcon,
          completed: props.order.status === 'delivered',
          current: false,
          date: props.order.status === 'delivered' ? props.order.updated_at : null,
          location: props.order.status === 'delivered' ? 'Local Facility' : null,
        },
        {
          id: 5,
          title: 'Delivered',
          description: 'Package has been delivered',
          icon: HomeIcon,
          completed: props.order.status === 'delivered',
          current: false,
          date: props.order.status === 'delivered' ? props.order.updated_at : null,
          location: props.order.status === 'delivered' ? 'Front Door' : null,
        },
      ];

      return baseEvents;
    });

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });
    };

    const formatDateTime = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    };

    const copyTrackingNumber = async () => {
      try {
        await navigator.clipboard.writeText(trackingNumber.value);
        // You could show a toast notification here
        console.log('Tracking number copied to clipboard');
      } catch (error) {
        console.error('Failed to copy tracking number:', error);
      }
    };

    const openCarrierTracking = () => {
      const url = `${carrierInfo.value.trackingUrl}?trknbr=${trackingNumber.value}`;
      window.open(url, '_blank');
    };

    const refreshTracking = async () => {
      refreshing.value = true;
      
      try {
        // Simulate API call to refresh tracking information
        await new Promise(resolve => setTimeout(resolve, 1000));
        
        // In a real app, you would make an API call here to get updated tracking info
        console.log('Tracking information refreshed');
      } catch (error) {
        console.error('Error refreshing tracking:', error);
      } finally {
        refreshing.value = false;
      }
    };

    const contactSupport = () => {
      const subject = `Delivery Question for Order #${props.order.order_number}`;
      const body = `Hi, I have a question about the delivery of my order #${props.order.order_number} (Tracking: ${trackingNumber.value}).`;
      
      window.location.href = `mailto:support@example.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    };

    const reportIssue = () => {
      const subject = `Delivery Issue for Order #${props.order.order_number}`;
      const body = `Hi, I'm experiencing an issue with the delivery of my order #${props.order.order_number} (Tracking: ${trackingNumber.value}).`;
      
      window.location.href = `mailto:support@example.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    };

    onMounted(() => {
      // Load initial tracking data
      // In a real app, you might make an API call here
    });

    return {
      refreshing,
      trackingNumber,
      estimatedDeliveryDate,
      deliveryStatus,
      carrierInfo,
      packageInfo,
      trackingEvents,
      formatDate,
      formatDateTime,
      copyTrackingNumber,
      openCarrierTracking,
      refreshTracking,
      contactSupport,
      reportIssue,
    };
  },
};
</script>

<style scoped>
/* Timeline animations */
.flow-root ul li {
  animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Status indicators */
.bg-green-500,
.bg-blue-500 {
  position: relative;
}

.bg-green-500::after,
.bg-blue-500::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 100%;
  height: 100%;
  border-radius: 50%;
  transform: translate(-50%, -50%);
  animation: pulse 2s infinite;
  opacity: 0.3;
}

.bg-green-500::after {
  background-color: #10b981;
}

.bg-blue-500::after {
  background-color: #3b82f6;
}

@keyframes pulse {
  0% {
    transform: translate(-50%, -50%) scale(1);
    opacity: 0.3;
  }
  70% {
    transform: translate(-50%, -50%) scale(1.5);
    opacity: 0;
  }
  100% {
    transform: translate(-50%, -50%) scale(1);
    opacity: 0.3;
  }
}

/* Button hover effects */
button:hover {
  transform: translateY(-1px);
  transition: all 0.2s ease-in-out;
}

/* Copy button special effect */
.p-1.text-blue-600:hover {
  background-color: rgba(59, 130, 246, 0.1);
  border-radius: 4px;
}

/* Timeline line animation */
.absolute.w-0\.5 {
  background: linear-gradient(to bottom, #10b981 0%, #10b981 60%, #d1d5db 60%, #d1d5db 100%);
  animation: timelineFill 2s ease-in-out;
}

@keyframes timelineFill {
  from {
    background: linear-gradient(to bottom, #d1d5db 0%, #d1d5db 100%);
  }
  to {
    background: linear-gradient(to bottom, #10b981 0%, #10b981 60%, #d1d5db 60%, #d1d5db 100%);
  }
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .sm\:grid-cols-2 {
    grid-template-columns: 1fr;
  }
  
  .sm\:flex-row {
    flex-direction: column;
  }
}

/* Focus styles for accessibility */
button:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Loading spinner */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
</style>