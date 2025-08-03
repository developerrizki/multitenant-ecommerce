import { defineStore } from 'pinia';
import axios from 'axios';

export const useProductsStore = defineStore('products', {
    state: () => ({
        products: [],
        product: null,
        categories: [],
        loading: false,
        pagination: null,
    }),

    actions: {
        async fetchProducts(params = {}) {
            this.loading = true;
            try {
                const response = await axios.get('/api/products', { params });
                this.products = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    per_page: response.data.per_page,
                    total: response.data.total,
                };
            } catch (error) {
                console.error('Error fetching products:', error);
            } finally {
                this.loading = false;
            }
        },

        async fetchProduct(id) {
            this.loading = true;
            try {
                const response = await axios.get(`/api/products/${id}`);
                this.product = response.data;
            } catch (error) {
                console.error('Error fetching product:', error);
            } finally {
                this.loading = false;
            }
        },

        async fetchCategories() {
            try {
                const response = await axios.get('/api/categories');
                this.categories = response.data;
            } catch (error) {
                console.error('Error fetching categories:', error);
            }
        },
    },
});