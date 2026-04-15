<script setup>
import { computed } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AdminStatCard from '@/Components/admin/AdminStatCard.vue'
import LineChart from '@/Components/charts/LineChart.vue'
import DonutChart from '@/Components/charts/DonutChart.vue'
import {
    Boxes,
    CheckCircle2,
    ClipboardList,
    AlertTriangle,
} from 'lucide-vue-next'

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            rentals_today: 0,
            revenue_month: 0,
            active_rentals: 0,
            low_stock_count: 0,
        }),
    },
    revenueChart: {
        type: Object,
        default: () => ({
            labels: [],
            values: [],
        }),
    },
    statusChart: {
        type: Object,
        default: () => ({
            labels: [],
            values: [],
        }),
    },
})

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}

const statCards = computed(() => [
    {
        label: 'Total Rental Hari Ini',
        value: props.stats?.rentals_today ?? 0,
        icon: ClipboardList,
        variant: 'blue',
    },
    {
        label: 'Revenue Bulan Ini',
        value: formatCurrency(props.stats?.revenue_month ?? 0),
        icon: CheckCircle2,
        variant: 'emerald',
    },
    {
        label: 'Rental Aktif',
        value: props.stats?.active_rentals ?? 0,
        icon: Boxes,
        variant: 'amber',
    },
    {
        label: 'Stok Kritis',
        value: props.stats?.low_stock_count ?? 0,
        icon: AlertTriangle,
        variant: 'red',
    },
])
</script>

<template>
    <AdminLayout title="Dashboard" subtitle="Ringkasan aktivitas utama rental dan stok.">
        <div class="space-y-5">
            <AdminPageHeader title="Dashboard" subtitle="Pantau data utama rental, revenue, dan kondisi stok." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="item in statCards" :key="item.label" :label="item.label" :value="item.value"
                    :icon="item.icon" :variant="item.variant" />
            </section>

            <section class="grid gap-4 xl:grid-cols-[1.15fr_0.85fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-3">
                        <h3 class="text-lg font-semibold text-slate-900">Trend Revenue</h3>
                        <p class="text-sm text-slate-500">Pendapatan beberapa periode terakhir.</p>
                    </div>

                    <LineChart :labels="revenueChart.labels" :values="revenueChart.values" title="Revenue"
                        value-prefix="Rp " />
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-3">
                        <h3 class="text-lg font-semibold text-slate-900">Status Rental</h3>
                        <p class="text-sm text-slate-500">Distribusi status transaksi saat ini.</p>
                    </div>

                    <DonutChart :labels="statusChart.labels" :values="statusChart.values" />
                </div>
            </section>
        </div>
    </AdminLayout>
</template>