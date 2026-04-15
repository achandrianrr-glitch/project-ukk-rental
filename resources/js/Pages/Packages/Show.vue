<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'

const props = defineProps({
    package: {
        type: Object,
        required: true,
    },
})

const rentForm = useForm({
    item_type: 'package',
    product_id: null,
    package_id: props.package.id,
    quantity: 1,
    rental_start: '',
    rental_end: '',
})

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}

const submitRent = () => {
    rentForm.post(route('cart.store'), {
        preserveScroll: true,
    })
}
</script>

<template>

    <Head :title="package.name" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1fr_0.96fr]">
                <div>
                    <div class="overflow-hidden rounded-3xl border border-surface-200 bg-white shadow-soft">
                        <img v-if="package.image_path" :src="`/storage/${package.image_path}`" :alt="package.name"
                            class="aspect-[4/3] w-full object-cover" />

                        <div v-else
                            class="flex aspect-[4/3] w-full items-center justify-center bg-surface-100 text-sm font-medium text-surface-400">
                            Gambar paket belum tersedia
                        </div>
                    </div>

                    <div class="mt-6 rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                        <h2 class="text-lg font-bold text-surface-900">Isi Paket</h2>

                        <div class="mt-5 space-y-3">
                            <div v-for="item in package.items || []" :key="item.id"
                                class="flex items-center justify-between gap-4 rounded-2xl border border-surface-200 bg-surface-50 px-4 py-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-surface-900">
                                        {{ item.product?.name || 'Produk' }}
                                    </p>
                                    <p class="mt-1 text-xs text-surface-500">
                                        Qty: {{ item.quantity }}
                                    </p>
                                </div>

                                <span class="inline-flex shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                    :class="item.product?.stock_available > 0
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-red-100 text-red-600'">
                                    {{ item.product?.stock_available > 0 ? 'Tersedia' : 'Stok Habis' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary-600">
                            Paket Rental
                        </p>

                        <h1 class="mt-1 text-2xl font-bold leading-tight text-surface-900 sm:text-3xl">
                            {{ package.name }}
                        </h1>

                        <p class="mt-3 text-sm leading-7 text-surface-600">
                            {{ package.description || 'Paket bundling untuk kebutuhan hiking dan camping.' }}
                        </p>

                        <div class="mt-6 rounded-3xl border border-primary-100 bg-primary-50 p-4">
                            <p class="text-xs text-surface-500">Harga Paket</p>
                            <p class="mt-1 text-2xl font-extrabold text-primary-700">
                                {{ formatCurrency(package.price_per_day) }}
                            </p>
                            <p class="text-xs text-surface-500">/ hari</p>

                            <p class="mt-3 text-sm text-surface-600">
                                Deposit:
                                <span class="font-semibold text-surface-900">
                                    {{ formatCurrency(package.deposit_total) }}
                                </span>
                            </p>
                        </div>

                        <form class="mt-6 space-y-4" @submit.prevent="submitRent">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-surface-900">
                                        Tanggal Mulai
                                    </label>
                                    <input v-model="rentForm.rental_start" type="date" class="user-input" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-surface-900">
                                        Tanggal Selesai
                                    </label>
                                    <input v-model="rentForm.rental_end" type="date" class="user-input" />
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-surface-900">
                                    Jumlah Paket
                                </label>
                                <input v-model="rentForm.quantity" type="number" min="1" class="user-input" />
                            </div>

                            <button type="submit"
                                class="inline-flex h-11 w-full items-center justify-center rounded-2xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700">
                                Tambah Paket ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </DefaultLayout>
</template>