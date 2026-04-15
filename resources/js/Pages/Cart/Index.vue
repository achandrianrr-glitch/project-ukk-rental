<script setup>
import { computed } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'

const props = defineProps({
    items: {
        type: Array,
        default: () => [],
    },
})

const promoForm = useForm({
    promo_code: '',
    notes: '',
})

const activeItems = computed(() => props.items || [])

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}

const formatDate = (value) => {
    if (!value) return '-'
    return new Date(value).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}

const getItemPrice = (item) => {
    if (item.item_type === 'product') {
        return Number(item.product?.price_per_day || 0)
    }

    return Number(item.package?.price_per_day || 0)
}

const getItemName = (item) => {
    if (item.item_type === 'product') {
        return item.product?.name || 'Produk'
    }

    return item.package?.name || 'Paket'
}

const getItemImage = (item) => {
    if (item.item_type === 'product') {
        const image = item.product?.images?.find((img) => img.is_primary) || item.product?.images?.[0]
        return image?.image_path ? `/storage/${image.image_path}` : null
    }

    return item.package?.image_path ? `/storage/${item.package.image_path}` : null
}

const getDays = (item) => {
    const start = new Date(item.rental_start)
    const end = new Date(item.rental_end)

    if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) return 0

    return Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1
}

const getSubtotal = (item) => {
    return getItemPrice(item) * Number(item.quantity || 0) * getDays(item)
}

const subtotal = computed(() => {
    return activeItems.value.reduce((sum, item) => sum + getSubtotal(item), 0)
})

const removeItem = (item) => {
    router.delete(route('cart.destroy', item.id), {
        preserveScroll: true,
    })
}

const updateQty = (item, quantity) => {
    router.patch(
        route('cart.update', item.id),
        { quantity: quantity > 0 ? quantity : 1 },
        {
            preserveScroll: true,
        }
    )
}

const checkout = () => {
    promoForm.post(route('checkout.store'))
}
</script>

<template>

    <Head title="Keranjang" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Keranjang</p>
                <h1 class="user-page-title">Cek item sebelum checkout</h1>
                <p class="user-page-desc">
                    Pastikan tanggal, jumlah, dan item yang kamu pilih sudah sesuai.
                </p>
            </div>

            <div v-if="activeItems.length > 0" class="grid gap-6 lg:grid-cols-[1fr_350px]">
                <div class="space-y-4">
                    <div v-for="item in activeItems" :key="item.id"
                        class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft">
                        <div class="flex flex-col gap-4 sm:flex-row">
                            <img v-if="getItemImage(item)" :src="getItemImage(item)" :alt="getItemName(item)"
                                class="h-28 w-full rounded-2xl object-cover sm:w-32" />

                            <div v-else
                                class="flex h-28 w-full items-center justify-center rounded-2xl bg-surface-100 text-sm font-medium text-surface-400 sm:w-32">
                                Gambar belum tersedia
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <p
                                            class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary-600">
                                            {{ item.item_type === 'product' ? 'Produk' : 'Paket' }}
                                        </p>

                                        <h3 class="mt-1 text-lg font-bold text-surface-900">
                                            {{ getItemName(item) }}
                                        </h3>

                                        <p class="mt-1 text-sm text-surface-500">
                                            {{ formatDate(item.rental_start) }} - {{ formatDate(item.rental_end) }}
                                        </p>
                                    </div>

                                    <button type="button"
                                        class="inline-flex h-10 items-center rounded-2xl border border-surface-200 px-4 text-sm font-semibold text-surface-700 transition hover:border-red-200 hover:text-red-600"
                                        @click="removeItem(item)">
                                        Hapus
                                    </button>
                                </div>

                                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                                    <div>
                                        <p class="text-xs text-surface-500">Harga / hari</p>
                                        <p class="mt-1 text-sm font-semibold text-surface-900">
                                            {{ formatCurrency(getItemPrice(item)) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-surface-500">Jumlah</p>
                                        <input :value="item.quantity" type="number" min="1"
                                            class="mt-1 h-10 w-full rounded-2xl border border-surface-200 bg-white px-3 text-sm text-surface-800 outline-none transition focus:border-primary-300 focus:ring-4 focus:ring-primary-100"
                                            @change="updateQty(item, Number($event.target.value || 1))" />
                                    </div>

                                    <div>
                                        <p class="text-xs text-surface-500">Subtotal</p>
                                        <p class="mt-1 text-sm font-bold text-primary-700">
                                            {{ formatCurrency(getSubtotal(item)) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="h-fit rounded-3xl border border-surface-200 bg-white p-5 shadow-soft lg:sticky lg:top-24">
                    <h2 class="text-lg font-bold text-surface-900">Ringkasan Pesanan</h2>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-surface-900">
                                Kode Promo
                            </label>
                            <input v-model="promoForm.promo_code" type="text" class="user-input" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-surface-900">
                                Catatan
                            </label>
                            <textarea v-model="promoForm.notes" rows="4" class="user-textarea" />
                        </div>

                        <div class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                            <div class="flex items-center justify-between text-sm text-surface-600">
                                <span>Subtotal</span>
                                <span class="font-semibold text-surface-900">{{ formatCurrency(subtotal) }}</span>
                            </div>

                            <div class="mt-3 flex items-center justify-between text-base font-bold text-surface-900">
                                <span>Total Sementara</span>
                                <span class="text-primary-700">{{ formatCurrency(subtotal) }}</span>
                            </div>
                        </div>

                        <button type="button"
                            class="inline-flex h-11 w-full items-center justify-center rounded-2xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="promoForm.processing" @click="checkout">
                            {{ promoForm.processing ? 'Memproses...' : 'Lanjut Checkout' }}
                        </button>
                    </div>
                </aside>
            </div>

            <div v-else class="user-empty-state">
                <h2 class="text-xl font-bold text-surface-900">Keranjang kamu kosong</h2>
                <p class="mt-2 text-sm text-surface-500">
                    Tambahkan produk atau paket terlebih dahulu sebelum melanjutkan checkout.
                </p>

                <Link :href="route('catalog.index')" class="user-btn-primary mt-6">
                    Lihat Katalog
                </Link>
            </div>
        </section>
    </DefaultLayout>
</template>