<!-- resources/js/components/common/ImageModal.vue -->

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
        <div class="fixed inset-0 bg-black bg-opacity-90 transition-opacity" />
      </TransitionChild>

      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
          <TransitionChild
            as="template"
            enter="ease-out duration-300"
            enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            enter-to="opacity-100 translate-y-0 sm:scale-100"
            leave="ease-in duration-200"
            leave-from="opacity-100 translate-y-0 sm:scale-100"
            leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          >
            <DialogPanel class="relative w-full max-w-6xl mx-auto transform transition-all">
              <!-- Close Button -->
              <div class="absolute top-4 right-4 z-20">
                <button
                  @click="$emit('close')"
                  class="rounded-full bg-black bg-opacity-50 p-2 text-white hover:bg-opacity-75 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-black transition-all duration-200"
                >
                  <span class="sr-only">Close</span>
                  <XMarkIcon class="h-6 w-6" />
                </button>
              </div>

              <!-- Navigation Controls -->
              <div v-if="images.length > 1" class="absolute inset-y-0 left-4 flex items-center z-20">
                <button
                  @click="previousImage"
                  :disabled="currentIndex === 0"
                  class="rounded-full bg-black bg-opacity-50 p-3 text-white hover:bg-opacity-75 disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-black transition-all duration-200"
                >
                  <span class="sr-only">Previous image</span>
                  <ChevronLeftIcon class="h-6 w-6" />
                </button>
              </div>

              <div v-if="images.length > 1" class="absolute inset-y-0 right-4 flex items-center z-20">
                <button
                  @click="nextImage"
                  :disabled="currentIndex === images.length - 1"
                  class="rounded-full bg-black bg-opacity-50 p-3 text-white hover:bg-opacity-75 disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-black transition-all duration-200"
                >
                  <span class="sr-only">Next image</span>
                  <ChevronRightIcon class="h-6 w-6" />
                </button>
              </div>

              <!-- Main Image Container -->
              <div class="relative bg-black rounded-lg overflow-hidden">
                <!-- Image -->
                <div class="relative h-[70vh] sm:h-[80vh] flex items-center justify-center">
                  <img
                    :src="currentImage"
                    :alt="`Image ${currentIndex + 1} of ${images.length}`"
                    class="max-w-full max-h-full object-contain"
                    @load="onImageLoad"
                    @error="onImageError"
                    :class="{ 'opacity-0': imageLoading }"
                  />
                  
                  <!-- Loading Spinner -->
                  <div
                    v-if="imageLoading"
                    class="absolute inset-0 flex items-center justify-center"
                  >
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-white"></div>
                  </div>
                </div>

                <!-- Image Counter -->
                <div
                  v-if="images.length > 1"
                  class="absolute bottom-4 left-1/2 transform -translate-x-1/2 px-4 py-2 bg-black bg-opacity-75 text-white text-sm rounded-full"
                >
                  {{ currentIndex + 1 }} / {{ images.length }}
                </div>

                <!-- Zoom Controls -->
                <div class="absolute bottom-4 right-4 flex space-x-2">
                  <button
                    @click="zoomOut"
                    :disabled="zoomLevel <= minZoom"
                    class="rounded-full bg-black bg-opacity-50 p-2 text-white hover:bg-opacity-75 disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-white transition-all duration-200"
                    title="Zoom out"
                  >
                    <MinusIcon class="h-5 w-5" />
                  </button>
                  
                  <div class="flex items-center px-3 py-2 bg-black bg-opacity-75 text-white text-sm rounded-full">
                    {{ Math.round(zoomLevel * 100) }}%
                  </div>
                  
                  <button
                    @click="zoomIn"
                    :disabled="zoomLevel >= maxZoom"
                    class="rounded-full bg-black bg-opacity-50 p-2 text-white hover:bg-opacity-75 disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-white transition-all duration-200"
                    title="Zoom in"
                  >
                    <PlusIcon class="h-5 w-5" />
                  </button>
                  
                  <button
                    @click="resetZoom"
                    class="rounded-full bg-black bg-opacity-50 p-2 text-white hover:bg-opacity-75 focus:outline-none focus:ring-2 focus:ring-white transition-all duration-200"
                    title="Reset zoom"
                  >
                    <ArrowsPointingOutIcon class="h-5 w-5" />
                  </button>
                </div>
              </div>

              <!-- Thumbnail Navigation -->
              <div v-if="images.length > 1" class="mt-6">
                <div class="flex justify-center">
                  <div class="flex space-x-2 max-w-full overflow-x-auto pb-2">
                    <button
                      v-for="(image, index) in images"
                      :key="index"
                      @click="goToImage(index)"
                      :class="[
                        'flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 transition-all duration-200',
                        currentIndex === index
                          ? 'border-white shadow-lg'
                          : 'border-transparent hover:border-gray-400'
                      ]"
                    >
                      <img
                        :src="image"
                        :alt="`Thumbnail ${index + 1}`"
                        class="w-full h-full object-cover"
                        @error="onThumbnailError"
                      />
                    </button>
                  </div>
                </div>
              </div>

              <!-- Image Actions -->
              <div class="mt-4 flex justify-center space-x-4">
                <button
                  @click="downloadImage"
                  class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white rounded-lg hover:bg-opacity-30 focus:outline-none focus:ring-2 focus:ring-white transition-all duration-200"
                >
                  <ArrowDownTrayIcon class="h-5 w-5 mr-2" />
                  Download
                </button>
                
                <button
                  @click="shareImage"
                  class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white rounded-lg hover:bg-opacity-30 focus:outline-none focus:ring-2 focus:ring-white transition-all duration-200"
                >
                  <ShareIcon class="h-5 w-5 mr-2" />
                  Share
                </button>
              </div>

              <!-- Keyboard Shortcuts Help -->
              <div class="mt-4 text-center">
                <p class="text-white text-sm opacity-75">
                  Use ← → arrow keys to navigate • ESC to close • +/- to zoom
                </p>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { 
  XMarkIcon, 
  ChevronLeftIcon, 
  ChevronRightIcon,
  MinusIcon,
  PlusIcon,
  ArrowsPointingOutIcon,
  ArrowDownTrayIcon,
  ShareIcon
} from '@heroicons/vue/24/outline';

export default {
  name: 'ImageModal',
  components: {
    Dialog,
    DialogPanel,
    TransitionChild,
    TransitionRoot,
    XMarkIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    MinusIcon,
    PlusIcon,
    ArrowsPointingOutIcon,
    ArrowDownTrayIcon,
    ShareIcon,
  },
  props: {
    images: {
      type: Array,
      required: true,
      default: () => [],
    },
    currentIndex: {
      type: Number,
      default: 0,
    },
    productName: {
      type: String,
      default: 'Product',
    },
  },
  emits: ['close', 'change-image'],
  setup(props, { emit }) {
    const imageLoading = ref(true);
    const zoomLevel = ref(1);
    const minZoom = 0.5;
    const maxZoom = 3;
    const zoomStep = 0.25;

    const currentImage = computed(() => {
      return props.images[props.currentIndex] || '/images/placeholder-product.jpg';
    });

    const previousImage = () => {
      if (props.currentIndex > 0) {
        emit('change-image', props.currentIndex - 1);
        resetZoom();
      }
    };

    const nextImage = () => {
      if (props.currentIndex < props.images.length - 1) {
        emit('change-image', props.currentIndex + 1);
        resetZoom();
      }
    };

    const goToImage = (index) => {
      if (index >= 0 && index < props.images.length) {
        emit('change-image', index);
        resetZoom();
      }
    };

    const zoomIn = () => {
      if (zoomLevel.value < maxZoom) {
        zoomLevel.value = Math.min(maxZoom, zoomLevel.value + zoomStep);
      }
    };

    const zoomOut = () => {
      if (zoomLevel.value > minZoom) {
        zoomLevel.value = Math.max(minZoom, zoomLevel.value - zoomStep);
      }
    };

    const resetZoom = () => {
      zoomLevel.value = 1;
    };

    const onImageLoad = () => {
      imageLoading.value = false;
    };

    const onImageError = (event) => {
      event.target.src = '/images/placeholder-product.jpg';
      imageLoading.value = false;
    };

    const onThumbnailError = (event) => {
      event.target.src = '/images/placeholder-product.jpg';
    };

    const downloadImage = async () => {
      try {
        const response = await fetch(currentImage.value);
        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        
        const link = document.createElement('a');
        link.href = url;
        link.download = `${props.productName}-image-${props.currentIndex + 1}.jpg`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        window.URL.revokeObjectURL(url);
      } catch (error) {
        console.error('Error downloading image:', error);
        // Fallback: open image in new tab
        window.open(currentImage.value, '_blank');
      }
    };

    const shareImage = async () => {
      if (navigator.share) {
        try {
          await navigator.share({
            title: `${props.productName} - Image ${props.currentIndex + 1}`,
            url: currentImage.value,
          });
        } catch (error) {
          if (error.name !== 'AbortError') {
            console.error('Error sharing:', error);
            fallbackShare();
          }
        }
      } else {
        fallbackShare();
      }
    };

    const fallbackShare = async () => {
      try {
        await navigator.clipboard.writeText(currentImage.value);
        // You could show a toast notification here
        console.log('Image URL copied to clipboard');
      } catch (error) {
        console.error('Error copying to clipboard:', error);
        // Final fallback: open in new tab
        window.open(currentImage.value, '_blank');
      }
    };

    const handleKeydown = (event) => {
      switch (event.key) {
        case 'Escape':
          emit('close');
          break;
        case 'ArrowLeft':
          event.preventDefault();
          previousImage();
          break;
        case 'ArrowRight':
          event.preventDefault();
          nextImage();
          break;
        case '+':
        case '=':
          event.preventDefault();
          zoomIn();
          break;
        case '-':
        case '_':
          event.preventDefault();
          zoomOut();
          break;
        case '0':
          event.preventDefault();
          resetZoom();
          break;
        case 'd':
        case 'D':
          if (event.ctrlKey || event.metaKey) {
            event.preventDefault();
            downloadImage();
          }
          break;
        case 's':
        case 'S':
          if (event.ctrlKey || event.metaKey) {
            event.preventDefault();
            shareImage();
          }
          break;
      }
    };

    const handleWheel = (event) => {
      event.preventDefault();
      
      if (event.deltaY < 0) {
        zoomIn();
      } else {
        zoomOut();
      }
    };

    // Watch for image changes to reset loading state
    watch(() => props.currentIndex, () => {
      imageLoading.value = true;
    });

    // Touch/swipe support for mobile
    let touchStartX = 0;
    let touchStartY = 0;
    const minSwipeDistance = 50;

    const handleTouchStart = (event) => {
      touchStartX = event.touches[0].clientX;
      touchStartY = event.touches[0].clientY;
    };

    const handleTouchEnd = (event) => {
      if (!touchStartX || !touchStartY) return;

      const touchEndX = event.changedTouches[0].clientX;
      const touchEndY = event.changedTouches[0].clientY;
      
      const deltaX = touchStartX - touchEndX;
      const deltaY = touchStartY - touchEndY;
      
      // Only handle horizontal swipes (ignore vertical scrolling)
      if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
        if (deltaX > 0) {
          // Swipe left - next image
          nextImage();
        } else {
          // Swipe right - previous image
          previousImage();
        }
      }
      
      touchStartX = 0;
      touchStartY = 0;
    };

    onMounted(() => {
      // Add event listeners
      document.addEventListener('keydown', handleKeydown);
      document.addEventListener('wheel', handleWheel, { passive: false });
      document.addEventListener('touchstart', handleTouchStart, { passive: true });
      document.addEventListener('touchend', handleTouchEnd, { passive: true });
      
      // Prevent body scroll when modal is open
      document.body.style.overflow = 'hidden';
    });

    onUnmounted(() => {
      // Remove event listeners
      document.removeEventListener('keydown', handleKeydown);
      document.removeEventListener('wheel', handleWheel);
      document.removeEventListener('touchstart', handleTouchStart);
      document.removeEventListener('touchend', handleTouchEnd);
      
      // Restore body scroll
      document.body.style.overflow = '';
    });

    return {
      imageLoading,
      zoomLevel,
      minZoom,
      maxZoom,
      currentImage,
      previousImage,
      nextImage,
      goToImage,
      zoomIn,
      zoomOut,
      resetZoom,
      onImageLoad,
      onImageError,
      onThumbnailError,
      downloadImage,
      shareImage,
    };
  },
};
</script>

<style scoped>
/* Custom scrollbar for thumbnail navigation */
.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3);
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.5);
}

/* Smooth transitions for all interactive elements */
button {
  transition: all 0.2s ease-in-out;
}

/* Ensure images maintain aspect ratio */
img {
  image-rendering: -webkit-optimize-contrast;
  image-rendering: -moz-crisp-edges;
  image-rendering: crisp-edges;
}

/* Custom focus styles for better accessibility */
button:focus {
  outline: none;
}

/* Animation for zoom level display */
.zoom-display {
  transition: opacity 0.2s ease-in-out;
}

/* Loading animation */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.loading-pulse {
  animation: pulse 1.5s ease-in-out infinite;
}
</style>