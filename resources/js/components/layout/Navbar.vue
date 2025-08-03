<template>
  <nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <router-link to="/" class="flex-shrink-0 flex items-center">
            <span class="text-xl font-bold text-gray-800">{{ storeName }}</span>
          </router-link>
          
          <div class="hidden md:ml-6 md:flex md:space-x-8">
            <router-link
              to="/"
              class="text-gray-500 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
              :class="{ 'text-gray-900': $route.name === 'home' }"
            >
              Home
            </router-link>
            <router-link
              to="/products"
              class="text-gray-500 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
              :class="{ 'text-gray-900': $route.name === 'products' }"
            >
              Products
            </router-link>
          </div>
        </div>

        <div class="flex items-center space-x-4">
          <!-- Cart Icon -->
          <router-link
            v-if="authStore.isAuthenticated"
            to="/cart"
            class="relative text-gray-500 hover:text-gray-900"
          >
            <ShoppingCartIcon class="h-6 w-6" />
            <span
              v-if="cartStore.itemCount > 0"
              class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"
            >
              {{ cartStore.itemCount }}
            </span>
          </router-link>

          <!-- User Menu -->
          <div v-if="authStore.isAuthenticated" class="relative">
            <Menu as="div" class="relative inline-block text-left">
              <div>
                <MenuButton class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                  <span class="sr-only">Open user menu</span>
                  <UserIcon class="h-6 w-6 text-gray-500" />
                </MenuButton>
              </div>

              <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
              >
                <MenuItems class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                  <MenuItem v-slot="{ active }">
                    <router-link
                      to="/orders"
                      :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700']"
                    >
                      My Orders
                    </router-link>
                  </MenuItem>
                  <MenuItem v-if="authStore.isAdmin" v-slot="{ active }">
                    <router-link
                      to="/admin"
                      :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700']"
                    >
                      Admin Panel
                    </router-link>
                  </MenuItem>
                  <MenuItem v-slot="{ active }">
                    <button
                      @click="logout"
                      :class="[active ? 'bg-gray-100' : '', 'block w-full text-left px-4 py-2 text-sm text-gray-700']"
                    >
                      Sign out
                    </button>
                  </MenuItem>
                </MenuItems>
              </transition>
            </Menu>
          </div>

          <!-- Auth Links -->
          <div v-else class="flex space-x-4">
            <router-link
              to="/login"
              class="text-gray-500 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium"
            >
              Login
            </router-link>
            <router-link
              to="/register"
              class="bg-blue-600 text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium"
            >
              Register
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue';
import { ShoppingCartIcon, UserIcon } from '@heroicons/vue/24/outline';
import { useAuthStore } from '../../stores/auth';
import { useCartStore } from '../../stores/cart';

export default {
  name: 'Navbar',
  components: {
    Menu,
    MenuButton,
    MenuItems,
    MenuItem,
    ShoppingCartIcon,
    UserIcon,
  },
  setup() {
    const router = useRouter();
    const authStore = useAuthStore();
    const cartStore = useCartStore();

    const storeName = computed(() => {
      return "Rizki's Store";
    });

    const logout = async () => {
      await authStore.logout();
      router.push('/');
    };

    return {
      authStore,
      cartStore,
      storeName,
      logout,
    };
  },
};
</script>