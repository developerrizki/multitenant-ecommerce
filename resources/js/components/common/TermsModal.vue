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
            <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl sm:p-6">
              <!-- Header -->
              <div class="flex items-center justify-between mb-6">
                <DialogTitle as="h3" class="text-lg font-medium leading-6 text-gray-900">
                  Terms of Service
                </DialogTitle>
                <button
                  type="button"
                  class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                  @click="$emit('close')"
                >
                  <span class="sr-only">Close</span>
                  <XMarkIcon class="h-6 w-6" />
                </button>
              </div>

              <!-- Content -->
              <div class="max-h-96 overflow-y-auto prose prose-sm text-gray-600">
                <p><strong>Last updated:</strong> {{ lastUpdated }}</p>
                
                <h4>1. Acceptance of Terms</h4>
                <p>By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement.</p>

                <h4>2. Use License</h4>
                <p>Permission is granted to temporarily download one copy of the materials on our website for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:</p>
                <ul>
                  <li>modify or copy the materials;</li>
                  <li>use the materials for any commercial purpose or for any public display (commercial or non-commercial);</li>
                  <li>attempt to decompile or reverse engineer any software contained on the website;</li>
                  <li>remove any copyright or other proprietary notations from the materials.</li>
                </ul>

                <h4>3. Account Registration</h4>
                <p>When you create an account with us, you must provide information that is accurate, complete, and current at all times. You are responsible for safeguarding the password and for maintaining the confidentiality of your account.</p>

                <h4>4. Purchases and Payments</h4>
                <p>All purchases are subject to product availability. We reserve the right to discontinue any product at any time. Prices are subject to change without notice.</p>

                <h4>5. Returns and Refunds</h4>
                <p>We offer a 30-day return policy for most products. Items must be in original condition and packaging. Digital products are generally non-refundable.</p>

                <h4>6. Privacy Policy</h4>
                <p>Your privacy is important to us. Our Privacy Policy explains how we collect, use, and protect your information when you use our service.</p>

                <h4>7. Prohibited Uses</h4>
                <p>You may not use our service:</p>
                <ul>
                  <li>for any unlawful purpose or to solicit others to perform unlawful acts;</li>
                  <li>to violate any international, federal, provincial, or state regulations, rules, laws, or local ordinances;</li>
                  <li>to infringe upon or violate our intellectual property rights or the intellectual property rights of others;</li>
                  <li>to harass, abuse, insult, harm, defame, slander, disparage, intimidate, or discriminate;</li>
                  <li>to submit false or misleading information.</li>
                </ul>

                <h4>8. Disclaimer</h4>
                <p>The information on this website is provided on an 'as is' basis. To the fullest extent permitted by law, this Company excludes all representations, warranties, conditions and terms.</p>

                <h4>9. Limitations</h4>
                <p>In no event shall our company or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on our website.</p>

                <h4>10. Contact Information</h4>
                <p>If you have any questions about these Terms of Service, please contact us at:</p>
                <ul>
                  <li>Email: legal@example.com</li>
                  <li>Phone: (555) 123-4567</li>
                  <li>Address: 123 Main St, City, State 12345</li>
                </ul>
              </div>

              <!-- Footer -->
              <div class="mt-6 flex justify-end">
                <button
                  type="button"
                  class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                  @click="$emit('close')"
                >
                  I Understand
                </button>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script>
import { computed } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';

export default {
  name: 'TermsModal',
  components: {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
    XMarkIcon,
  },
  emits: ['close'],
  setup() {
    const lastUpdated = computed(() => {
      return new Date().toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
    });

    return {
      lastUpdated,
    };
  },
};
</script>

<style scoped>
/* Custom scrollbar */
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

/* Prose styling */
.prose h4 {
  @apply font-semibold text-gray-900 mt-6 mb-2;
}

.prose ul {
  @apply list-disc pl-5 space-y-1;
}

.prose p {
  @apply mb-4;
}
</style>