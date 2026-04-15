<script setup>
import { Head } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import ProductCard from '@/Components/product/ProductCard.vue'

const props = defineProps({
    products: {
        type: Array,
        default: () => [],
    },
})
</script>

<template>

    <Head title="Wishlist" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Wishlist</p>
                <h1 class="user-page-title">Produk favorit kamu</h1>
                <p class="user-page-desc">
                    Simpan produk yang ingin kamu sewa nanti dan akses lagi dengan lebih cepat.
                </p>
            </div>

            <div v-if="products.length > 0" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <ProductCard v-for="product in products" :key="product.id" :product="product" />
            </div>

            <div v-else class="user-empty-state">
                <h2 class="text-xl font-bold text-surface-900">Belum ada produk favorit</h2>
                <p class="mt-2 text-sm text-surface-500">
                    Simpan produk yang kamu suka agar lebih mudah ditemukan kembali.
                </p>
            </div>
        </section>
    </DefaultLayout>
</template>