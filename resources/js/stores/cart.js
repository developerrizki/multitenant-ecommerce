import { defineStore } from 'pinia';
import axios from 'axios';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [],
        total: 0,
        loading: false,
    }),

    getters: {
        itemCount: (state) => state.items.reduce((count, item) => count + item.quantity, 0),
    },

    actions: {
        async fetchCart() {
            this.loading = true;
            try {
                const response = await axios.get('/api/cart');
                this.items = response.data.items;
                this.total = response.data.total;
            } catch (error) {
                console.error('Error fetching cart:', error);
            } finally {
                this.loading = false;
            }
        },

        async addToCart(productId, quantity = 1) {
            try {
                await axios.post('/api/cart/add', {
                    product_id: productId,
                    quantity: quantity,
                });
                await this.fetchCart();
            } catch (error) {
                throw error;
            }
        },

        async updateCartItem(itemId, quantity) {
            try {
                await axios.put(`/api/cart/update/${itemId}`, { quantity });
                await this.fetchCart();
            } catch (error) {
                throw error;
            }
        },

        async removeFromCart(itemId) {
            try {
                await axios.delete(`/api/cart/remove/${itemId}`);
                await this.fetchCart();
            } catch (error) {
                throw error;
            }
        },

        async clearCart() {
            try {
                await axios.delete('/api/cart/clear');
                this.items = [];
                this.total = 0;
            } catch (error) {
                throw error;
            }
        },
    },
});