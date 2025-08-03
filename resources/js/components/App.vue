<template>
  <div id="app">
    <Navbar />
    <main class="flex-1">
      <router-view />
    </main>
    <Footer />
  </div>
</template>

<script>
import { onMounted } from 'vue';
import { useAuthStore } from '../stores/auth';
import Navbar from './layout/Navbar.vue';
import Footer from './layout/Footer.vue';

export default {
  name: 'App',
  components: {
    Navbar,
    Footer,
  },
  setup() {
    const authStore = useAuthStore();

    onMounted(() => {
      authStore.initializeAuth();
    });

    return {};
  },
};
</script>

<style>
#app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
</style>