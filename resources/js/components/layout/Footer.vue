<template>
  <footer class="bg-gray-800">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
          <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Company</h3>
          <ul class="mt-4 space-y-4">
            <li>
              <a href="#" class="text-base text-gray-300 hover:text-white">About</a>
            </li>
            <li>
              <a href="#" class="text-base text-gray-300 hover:text-white">Contact</a>
            </li>
          </ul>
        </div>
        
        <div>
          <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Support</h3>
          <ul class="mt-4 space-y-4">
            <li>
              <a href="#" class="text-base text-gray-300 hover:text-white">Help Center</a>
            </li>
            <li>
              <a href="#" class="text-base text-gray-300 hover:text-white">Returns</a>
            </li>
          </ul>
        </div>
        
        <div>
          <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Legal</h3>
          <ul class="mt-4 space-y-4">
            <li>
              <a href="#" class="text-base text-gray-300 hover:text-white">Privacy Policy</a>
            </li>
            <li>
              <a href="#" class="text-base text-gray-300 hover:text-white">Terms of Service</a>
            </li>
          </ul>
        </div>
      </div>
      
      <div class="mt-8 border-t border-gray-700 pt-8">
        <p class="text-base text-gray-400 text-center">
          &copy; {{ currentYear }} {{ storeName }}. All rights reserved.
        </p>
      </div>
    </div>
  </footer>
</template>

<script>
import { computed } from 'vue';

export default {
  name: 'Footer',
  setup() {
    const currentYear = new Date().getFullYear();
    
    const storeName = computed(() => {
      return "Rizki's Store";
    });

    return {
      currentYear,
      storeName,
    };
  },
};
</script>