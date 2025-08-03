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
                  Privacy Policy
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
                
                <h4>1. Information We Collect</h4>
                <p>We collect information you provide directly to us, such as when you create an account, make a purchase, or contact us for support.</p>
                
                <h5>Personal Information:</h5>
                <ul>
                  <li>Name and contact information (email, phone, address)</li>
                  <li>Payment information (processed securely by third-party providers)</li>
                  <li>Account credentials and preferences</li>
                  <li>Communication history with our support team</li>
                </ul>

                <h5>Automatically Collected Information:</h5>
                <ul>
                  <li>Device information (IP address, browser type, operating system)</li>
                  <li>Usage data (pages visited, time spent, interactions)</li>
                  <li>Cookies and similar tracking technologies</li>
                  <li>Location data (if you enable location services)</li>
                </ul>

                <h4>2. How We Use Your Information</h4>
                <p>We use the information we collect to:</p>
                <ul>
                  <li>Provide, maintain, and improve our services</li>
                  <li>Process transactions and send related information</li>
                  <li>Send you technical notices and support messages</li>
                  <li>Communicate about products, services, and promotional offers</li>
                  <li>Monitor and analyze trends and usage</li>
                  <li>Detect, investigate, and prevent fraudulent activities</li>
                  <li>Comply with legal obligations</li>
                </ul>

                <h4>3. Information Sharing and Disclosure</h4>
                <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy:</p>
                <ul>
                  <li><strong>Service Providers:</strong> We share information with trusted third-party service providers</li>
                  <li><strong>Business Transfers:</strong> Information may be transferred in connection with business transactions</li>
                  <li><strong>Legal Requirements:</strong> We may disclose information to comply with legal obligations</li>
                  <li><strong>Consent:</strong> We may share information with your explicit consent</li>
                </ul>

                <h4>4. Data Security</h4>
                <p>We implement appropriate technical and organizational security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>

                <h4>5. Data Retention</h4>
                <p>We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, unless a longer retention period is required by law.</p>

                <h4>6. Your Rights and Choices</h4>
                <p>Depending on your location, you may have certain rights regarding your personal information:</p>
                <ul>
                  <li><strong>Access:</strong> Request access to your personal information</li>
                  <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                  <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                  <li><strong>Portability:</strong> Request a copy of your information in a portable format</li>
                  <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
                </ul>

                <h4>7. Cookies and Tracking Technologies</h4>
                <p>We use cookies and similar technologies to enhance your experience, analyze usage, and deliver personalized content. You can control cookies through your browser settings.</p>

                <h4>8. Third-Party Links</h4>
                <p>Our service may contain links to third-party websites. We are not responsible for the privacy practices of these external sites.</p>

                <h4>9. Children's Privacy</h4>
                <p>Our service is not intended for children under 13. We do not knowingly collect personal information from children under 13.</p>

                <h4>10. International Data Transfers</h4>
                <p>Your information may be transferred to and processed in countries other than your own. We ensure appropriate safeguards are in place for such transfers.</p>

                <h4>11. Changes to This Policy</h4>
                <p>We may update this Privacy Policy from time to time. We will notify you of any material changes by posting the new policy on this page.</p>

                <h4>12. Contact Us</h4>
                <p>If you have any questions about this Privacy Policy, please contact us at:</p>
                <ul>
                  <li>Email: privacy@example.com</li>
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
  name: 'PrivacyModal',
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

.prose h5 {
  @apply font-medium text-gray-800 mt-4 mb-2;
}

.prose ul {
  @apply list-disc pl-5 space-y-1;
}

.prose p {
  @apply mb-4;
}
</style>