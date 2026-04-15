<script setup>
import { computed, ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import StepTimeline from '@/Components/common/StepTimeLine.vue'
import ReorderModal from '@/Components/ui/ReorderModal.vue'

const props = defineProps({
    rental: {
        type: Object,
        required: true,
    },
    reorderSuggestions: {
        type: Array,
        default: () => [],
    },
})

const reorderOpen = ref(false)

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
        month: 'long',
        year: 'numeric',
    })
}

const canReorder = computed(() => {
    return ['returned', 'cancelled'].includes(props.rental.status)
})

const canCancel = computed(() => {
    return props.rental.status === 'pending_payment'
})

const cancelRental = () => {
    if (!confirm('Batalkan rental ini?')) return

    router.post(route('rentals.cancel', props.rental.rental_code), {}, {
        preserveScroll: true,
    })
}
</script>

<template>

    <Head :title="rental.rental_code" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="user-heading-kicker">Detail Rental</p>
                    <h1 class="user-page-title">{{ rental.rental_code }}</h1>
                    <p class="user-page-desc">
                        {{ formatDate(rental.rental_start) }} - {{ formatDate(rental.rental_end) }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button v-if="canReorder" type="button" class="user-btn-secondary h-11 px-5"
                        @click="reorderOpen = true">
                        Sewa Ulang
                    </button>

                    <button v-if="canCancel" type="button"
                        class="inline-flex h-11 items-center rounded-2xl bg-red-50 px-5 text-sm font-semibold text-red-600 transition hover:bg-red-100"
                        @click="cancelRental">
                        Batalkan
                    </button>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
                <div class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                    <h2 class="text-lg font-bold text-surface-900">Timeline Status</h2>

                    <div class="mt-5">
                        <StepTimeline :current-status="rental.status" />
                    </div>
                </div>

                <div class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                    <h2 class="text-lg font-bold text-surface-900">Ringkasan Pesanan</h2>

                    <div class="mt-5 space-y-4">
                        <div v-for="item in rental.items || []" :key="item.id"
                            class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-surface-900">
                                        {{ item.product_name }}
                                    </p>
                                    <p class="mt-1 text-xs text-surface-500">
                                        Qty: {{ item.quantity }} • {{ item.item_type === 'product' ? 'Produk' : 'Paket'
                                        }}
                                    </p>
                                </div>

                                <p class="shrink-0 text-sm font-bold text-primary-700">
                                    {{ formatCurrency(item.subtotal) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-3xl border border-surface-200">
                        <div class="flex items-center justify-between border-b border-surface-200 px-4 py-3 text-sm">
                            <span class="text-surface-500">Subtotal</span>
                            <span class="font-semibold text-surface-900">{{ formatCurrency(rental.subtotal) }}</span>
                        </div>

                        <div class="flex items-center justify-between border-b border-surface-200 px-4 py-3 text-sm">
                            <span class="text-surface-500">Diskon</span>
                            <span class="font-semibold text-surface-900">{{ formatCurrency(rental.discount_amount)
                                }}</span>
                        </div>

                        <div class="flex items-center justify-between border-b border-surface-200 px-4 py-3 text-sm">
                            <span class="text-surface-500">Deposit</span>
                            <span class="font-semibold text-surface-900">{{ formatCurrency(rental.deposit_total)
                                }}</span>
                        </div>

                        <div class="flex items-center justify-between border-b border-surface-200 px-4 py-3 text-sm">
                            <span class="text-surface-500">Late Fee</span>
                            <span class="font-semibold text-surface-900">{{ formatCurrency(rental.late_fee) }}</span>
                        </div>

                        <div class="flex items-center justify-between bg-primary-50 px-4 py-4 text-base">
                            <span class="font-bold text-surface-900">Grand Total</span>
                            <span class="font-extrabold text-primary-700">{{ formatCurrency(rental.grand_total)
                                }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <Link :href="route('rentals.index')" class="user-btn-secondary h-11 px-5">
                            Kembali ke Riwayat
                        </Link>
                    </div>
                </div>
            </div>

            <ReorderModal :open="reorderOpen" :items="reorderSuggestions" @close="reorderOpen = false" />
        </section>
    </DefaultLayout>
</template>