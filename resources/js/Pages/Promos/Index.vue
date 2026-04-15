<script setup>
import { Head } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'

const props = defineProps({
    promos: {
        type: Array,
        default: () => [],
    },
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

    <Head title="Promo" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Promo Aktif</p>
                <h1 class="user-page-title">Diskon dan penawaran spesial</h1>
                <p class="user-page-desc">
                    Gunakan promo yang tersedia saat checkout untuk mendapatkan potongan harga.
                </p>
            </div>

            <div v-if="promos.length > 0" class="grid gap-5 lg:grid-cols-2">
                <div v-for="promo in promos" :key="promo.id"
                    class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div
                                class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-amber-700">
                                {{ promo.code }}
                            </div>

                            <h2 class="mt-4 text-xl font-bold text-surface-900">
                                {{ promo.name }}
                            </h2>

                            <p class="mt-2 text-sm leading-7 text-surface-600">
                                {{ promo.description || 'Promo spesial untuk kebutuhan rental outdoor kamu.' }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-primary-100 bg-primary-50 px-4 py-3 text-right">
                            <p class="text-xs text-surface-500">Nilai Promo</p>
                            <p class="mt-1 text-lg font-extrabold text-primary-700">
                                {{ promo.type === 'percentage' ? `${promo.value}%` : formatCurrency(promo.value) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                            <p class="text-xs text-surface-500">Min. Rental</p>
                            <p class="mt-1 text-sm font-semibold text-surface-900">
                                {{ formatCurrency(promo.min_rental) }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                            <p class="text-xs text-surface-500">Max. Diskon</p>
                            <p class="mt-1 text-sm font-semibold text-surface-900">
                                {{ promo.max_discount ? formatCurrency(promo.max_discount) : '-' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                            <p class="text-xs text-surface-500">Berlaku Sampai</p>
                            <p class="mt-1 text-sm font-semibold text-surface-900">
                                {{ formatDate(promo.valid_until) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="user-empty-state">
                <h2 class="text-xl font-bold text-surface-900">Belum ada promo aktif</h2>
                <p class="mt-2 text-sm text-surface-500">
                    Promo terbaru akan tampil di halaman ini saat sudah tersedia.
                </p>
            </div>
        </section>
    </DefaultLayout>
</template>