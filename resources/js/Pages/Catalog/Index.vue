<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import ProductCard from '@/Components/product/ProductCard.vue'
import AppAutocomplete from '@/Components/common/AppAutocomplete.vue'

const props = defineProps({
    products: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
})

const form = useForm({
    category: props.filters.category || '',
    search: props.filters.search || '',
    available_only: !!props.filters.available_only,
    condition: props.filters.condition || '',
    min_price: props.filters.min_price || '',
    max_price: props.filters.max_price || '',
    sort: props.filters.sort || 'latest',
})

const submitFilter = () => {
    router.get(route('catalog.index'), form.data(), {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const resetFilter = () => {
    form.category = ''
    form.search = ''
    form.available_only = false
    form.condition = ''
    form.min_price = ''
    form.max_price = ''
    form.sort = 'latest'
    submitFilter()
}

const productData = computed(() => props.products?.data || [])
</script>

<template>

    <Head title="Katalog" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-6">
                <p class="user-heading-kicker">Katalog Produk</p>
                <h1 class="user-page-title">Pilih alat hiking yang kamu butuhkan</h1>
                <p class="user-page-desc">
                    Cari, filter, dan temukan alat yang paling sesuai untuk trip kamu.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-[250px_minmax(0,1fr)]">
                <aside class="user-panel p-5">
                    <div class="space-y-5">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-surface-900">
                                Cari Produk
                            </label>
                            <AppAutocomplete v-model="form.search" placeholder="" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-surface-900">
                                Kategori
                            </label>
                            <select v-model="form.category" class="user-select">
                                <option value="">Semua kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.slug">
                                    {{ category.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-surface-900">
                                Kondisi
                            </label>
                            <select v-model="form.condition" class="user-select">
                                <option value="">Semua kondisi</option>
                                <option value="excellent">Excellent</option>
                                <option value="good">Good</option>
                                <option value="fair">Fair</option>
                            </select>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-surface-900">
                                    Harga Min
                                </label>
                                <input v-model="form.min_price" type="number" class="user-input" />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-surface-900">
                                    Harga Max
                                </label>
                                <input v-model="form.max_price" type="number" class="user-input" />
                            </div>
                        </div>

                        <label
                            class="flex items-center gap-3 rounded-2xl border border-surface-200 bg-surface-50 px-4 py-3 text-sm text-surface-700">
                            <input v-model="form.available_only" type="checkbox"
                                class="rounded border-surface-300 text-primary-600 focus:ring-primary-500" />
                            Tampilkan stok tersedia saja
                        </label>

                        <div class="grid gap-2">
                            <button type="button" class="user-btn-primary h-11 w-full" @click="submitFilter">
                                Terapkan Filter
                            </button>

                            <button type="button" class="user-btn-secondary h-11 w-full" @click="resetFilter">
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </aside>

                <div class="space-y-5">
                    <div class="user-panel flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-surface-600">
                            Menampilkan
                            <span class="font-semibold text-surface-900">{{ products.from || 0 }}</span>
                            -
                            <span class="font-semibold text-surface-900">{{ products.to || 0 }}</span>
                            dari
                            <span class="font-semibold text-surface-900">{{ products.total || 0 }}</span>
                            produk
                        </p>

                        <div class="flex items-center gap-2">
                            <label class="text-sm font-semibold text-surface-700">Urutkan</label>

                            <select v-model="form.sort"
                                class="h-10 rounded-2xl border border-surface-200 bg-white px-3.5 text-sm text-surface-800 outline-none transition focus:border-primary-300 focus:ring-4 focus:ring-primary-100"
                                @change="submitFilter">
                                <option value="latest">Terbaru</option>
                                <option value="price_low">Harga Terendah</option>
                                <option value="price_high">Harga Tertinggi</option>
                                <option value="rating">Rating Tertinggi</option>
                            </select>
                        </div>
                    </div>

                    <div v-if="productData.length > 0" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <ProductCard v-for="product in productData" :key="product.id" :product="product" />
                    </div>

                    <div v-else class="user-empty-state">
                        <h3 class="text-lg font-bold text-surface-900">Tidak ada hasil ditemukan</h3>
                        <p class="mt-2 text-sm text-surface-500">
                            Coba ubah filter pencarian atau tampilkan semua produk.
                        </p>
                        <button type="button" class="user-btn-primary mt-5" @click="resetFilter">
                            Reset Filter
                        </button>
                    </div>

                    <div v-if="products.links?.length > 3" class="flex flex-wrap items-center gap-2">
                        <template v-for="(link, index) in products.links" :key="index">
                            <Link v-if="link.url" :href="link.url"
                                class="inline-flex min-w-[40px] items-center justify-center rounded-2xl border px-3 py-2 text-sm font-medium transition"
                                :class="link.active
                                    ? 'border-primary-600 bg-primary-600 text-white'
                                    : 'border-surface-200 bg-white text-surface-700 hover:border-primary-200 hover:text-primary-600'"
                                v-html="link.label" />

                            <span v-else
                                class="inline-flex min-w-[40px] items-center justify-center rounded-2xl border border-surface-100 bg-surface-50 px-3 py-2 text-sm text-surface-400"
                                v-html="link.label" />
                        </template>
                    </div>
                </div>
            </div>
        </section>
    </DefaultLayout>
</template>