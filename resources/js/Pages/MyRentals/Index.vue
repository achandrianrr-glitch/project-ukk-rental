<script setup>
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import RentalCard from '@/Components/rental/RentalCard.vue'

const props = defineProps({
    rentals: {
        type: Object,
        required: true,
    },
})

const activeTab = ref('all')

const rentalItems = computed(() => props.rentals?.data || [])

const filteredRentals = computed(() => {
    if (activeTab.value === 'all') return rentalItems.value

    if (activeTab.value === 'active') {
        return rentalItems.value.filter((item) =>
            ['confirmed', 'active', 'overdue', 'pending_payment'].includes(item.status)
        )
    }

    if (activeTab.value === 'finished') {
        return rentalItems.value.filter((item) => item.status === 'returned')
    }

    if (activeTab.value === 'cancelled') {
        return rentalItems.value.filter((item) => item.status === 'cancelled')
    }

    return rentalItems.value
})

const tabs = [
    { key: 'all', label: 'Semua' },
    { key: 'active', label: 'Aktif' },
    { key: 'finished', label: 'Selesai' },
    { key: 'cancelled', label: 'Batal' },
]
</script>

<template>

    <Head title="Riwayat Rental" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Riwayat Rental</p>
                <h1 class="user-page-title">Pantau semua pesanan sewa kamu</h1>
                <p class="user-page-desc">
                    Lihat status rental aktif, pesanan selesai, dan riwayat transaksi dalam satu halaman.
                </p>
            </div>

            <div class="mb-6 flex flex-wrap gap-2">
                <button v-for="tab in tabs" :key="tab.key" type="button"
                    class="rounded-2xl px-4 py-2 text-sm font-semibold transition"
                    :class="activeTab === tab.key
                        ? 'bg-primary-600 text-white'
                        : 'border border-surface-200 bg-white text-surface-700 hover:border-primary-200 hover:text-primary-600'" @click="activeTab = tab.key">
                    {{ tab.label }}
                </button>
            </div>

            <div v-if="filteredRentals.length > 0" class="grid gap-4">
                <RentalCard v-for="rental in filteredRentals" :key="rental.id" :rental="rental" />
            </div>

            <div v-else class="user-empty-state">
                <h2 class="text-xl font-bold text-surface-900">Belum ada riwayat sewa</h2>
                <p class="mt-2 text-sm text-surface-500">
                    Data rental akan tampil di sini setelah kamu melakukan checkout.
                </p>
            </div>
        </section>
    </DefaultLayout>
</template>