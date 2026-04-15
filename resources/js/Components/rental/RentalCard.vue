<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    rental: {
        type: Object,
        required: true,
    },
})

const statusMap = {
    pending_payment: {
        label: 'Menunggu Pembayaran',
        class: 'bg-amber-100 text-amber-700',
    },
    confirmed: {
        label: 'Dikonfirmasi',
        class: 'bg-sky-100 text-sky-700',
    },
    active: {
        label: 'Aktif',
        class: 'bg-primary-100 text-primary-700',
    },
    returned: {
        label: 'Selesai',
        class: 'bg-emerald-100 text-emerald-700',
    },
    cancelled: {
        label: 'Dibatalkan',
        class: 'bg-red-100 text-red-600',
    },
    overdue: {
        label: 'Terlambat',
        class: 'bg-red-100 text-red-700',
    },
}

const status = computed(() => {
    return statusMap[props.rental.status] || {
        label: props.rental.status,
        class: 'bg-surface-100 text-surface-700',
    }
})

const itemPreview = computed(() => {
    const items = props.rental.items || []
    return items.slice(0, 3)
})

const moreCount = computed(() => {
    const items = props.rental.items || []
    return Math.max(0, items.length - 3)
})

const canReorder = computed(() => {
    return ['returned', 'cancelled'].includes(props.rental.status)
})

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
</script>

<template>
    <div
        class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft transition hover:-translate-y-0.5 hover:shadow-card">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-base font-bold text-surface-900">
                        {{ rental.rental_code }}
                    </h3>

                    <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold" :class="status.class">
                        {{ status.label }}
                    </span>
                </div>

                <p class="mt-1 text-sm text-surface-500">
                    {{ formatDate(rental.rental_start) }} - {{ formatDate(rental.rental_end) }}
                </p>

                <div class="mt-3 flex flex-wrap gap-2">
                    <span v-for="item in itemPreview" :key="item.id"
                        class="inline-flex rounded-full border border-surface-200 bg-surface-50 px-3 py-1 text-xs text-surface-600">
                        {{ item.product_name }}
                    </span>

                    <span v-if="moreCount > 0"
                        class="inline-flex rounded-full border border-surface-200 bg-surface-50 px-3 py-1 text-xs text-surface-600">
                        +{{ moreCount }} lainnya
                    </span>
                </div>
            </div>

            <div class="sm:text-right">
                <p class="text-xs text-surface-500">Total</p>
                <p class="text-lg font-extrabold text-primary-700">
                    {{ formatCurrency(rental.grand_total) }}
                </p>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <Link :href="route('rentals.show', rental.rental_code)"
                class="inline-flex h-10 items-center rounded-2xl bg-primary-600 px-4 text-sm font-semibold text-white transition hover:bg-primary-700">
                Detail
            </Link>

            <Link v-if="canReorder" :href="route('rentals.show', rental.rental_code)"
                class="inline-flex h-10 items-center rounded-2xl border border-surface-200 px-4 text-sm font-semibold text-surface-700 transition hover:border-primary-200 hover:text-primary-600">
                Sewa Ulang
            </Link>
        </div>
    </div>
</template>