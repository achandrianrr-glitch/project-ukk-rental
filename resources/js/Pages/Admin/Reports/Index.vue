<script setup>
import { computed, ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AdminStatCard from '@/Components/admin/AdminStatCard.vue'
import AdminTableToolbar from '@/Components/admin/AdminTableToolbar.vue'
import DataTable from '@/Components/admin/DataTable.vue'
import AppPagination from '@/Components/ui/AppPagination.vue'
import LineChart from '@/Components/charts/LineChart.vue'
import DonutChart from '@/Components/charts/DonutChart.vue'
import HorizontalBarChart from '@/Components/charts/HorizontalBarChart.vue'
import {
    Wallet,
    ClipboardList,
    Shield,
    AlertTriangle,
    Download,
    FileSpreadsheet,
    FileText,
} from 'lucide-vue-next'

const props = defineProps({
    filters: {
        type: Object,
        default: () => ({}),
    },
    summary: {
        type: Object,
        default: () => ({
            total_revenue: 0,
            total_transactions: 0,
            average_order_value: 0,
            total_deposit: 0,
            total_late_fee: 0,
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
    topProductsChart: {
        type: Object,
        default: () => ({
            labels: [],
            values: [],
        }),
    },
    reportRows: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
        }),
    },
})

const dateFrom = ref(props.filters?.date_from || '')
const dateTo = ref(props.filters?.date_to || '')
const reportType = ref(props.filters?.report_type || 'rentals')

watch(
    () => props.filters,
    (filters) => {
        dateFrom.value = filters?.date_from || ''
        dateTo.value = filters?.date_to || ''
        reportType.value = filters?.report_type || 'rentals'
    },
    { deep: true }
)

const rows = computed(() => props.reportRows?.data || [])
const paginationLinks = computed(() => props.reportRows?.links || [])

const columns = [
    { key: 'reference', label: 'Referensi' },
    { key: 'user_name', label: 'User' },
    { key: 'status', label: 'Status' },
    { key: 'amount_label', label: 'Total' },
    { key: 'date_label', label: 'Tanggal' },
]

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}

const statCards = computed(() => [
    {
        label: 'Total Revenue',
        value: formatCurrency(props.summary?.total_revenue ?? 0),
        icon: Wallet,
        variant: 'emerald',
    },
    {
        label: 'Total Transaksi',
        value: props.summary?.total_transactions ?? 0,
        icon: ClipboardList,
        variant: 'blue',
    },
    {
        label: 'Total Deposit',
        value: formatCurrency(props.summary?.total_deposit ?? 0),
        icon: Shield,
        variant: 'amber',
    },
    {
        label: 'Late Fee',
        value: formatCurrency(props.summary?.total_late_fee ?? 0),
        icon: AlertTriangle,
        variant: 'red',
    },
])

const applyFilters = () => {
    router.get(
        route('admin.reports.index'),
        {
            date_from: dateFrom.value,
            date_to: dateTo.value,
            report_type: reportType.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    )
}

const resetFilters = () => {
    dateFrom.value = ''
    dateTo.value = ''
    reportType.value = 'rentals'
    applyFilters()
}

const exportReport = (format) => {
    const params = new URLSearchParams({
        format,
        date_from: dateFrom.value || '',
        date_to: dateTo.value || '',
        report_type: reportType.value || 'rentals',
    })

    window.location.href = route('admin.reports.export') + '?' + params.toString()
}
</script>

<template>
    <AdminLayout title="Reports" subtitle="Laporan inti rental, payment, deposit, dan performa produk.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Reports"
                subtitle="Gunakan halaman ini untuk memantau performa bisnis dan export laporan.">
                <template #actions>
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        @click="exportReport('excel')">
                        <FileSpreadsheet class="h-4 w-4" />
                        Excel
                    </button>

                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        @click="exportReport('pdf')">
                        <FileText class="h-4 w-4" />
                        PDF
                    </button>
                </template>
            </AdminPageHeader>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="reportType" search-placeholder="Jenis laporan" @apply="applyFilters"
                @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-3 xl:grid-cols-[1fr_1fr_220px]">
                        <input v-model="dateFrom" type="date"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />

                        <input v-model="dateTo" type="date"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />

                        <select v-model="reportType"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100">
                            <option value="rentals">Rentals</option>
                            <option value="payments">Payments</option>
                            <option value="returns">Returns</option>
                        </select>
                    </div>
                </template>

                <template #right-actions>
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        @click="applyFilters">
                        <Download class="h-4 w-4" />
                        Terapkan
                    </button>
                </template>
            </AdminTableToolbar>

            <section class="grid gap-4 xl:grid-cols-[1.2fr_0.8fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-3">
                        <h3 class="text-lg font-semibold text-slate-900">Trend Revenue</h3>
                        <p class="text-sm text-slate-500">Pendapatan sesuai filter yang dipilih.</p>
                    </div>

                    <LineChart :labels="revenueChart.labels" :values="revenueChart.values" title="Revenue"
                        value-prefix="Rp " />
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-3">
                        <h3 class="text-lg font-semibold text-slate-900">Distribusi Status</h3>
                        <p class="text-sm text-slate-500">Sebaran status transaksi / rental.</p>
                    </div>

                    <DonutChart :labels="statusChart.labels" :values="statusChart.values" />
                </div>
            </section>

            <section class="grid gap-4 xl:grid-cols-[1fr_340px]">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-3">
                        <h3 class="text-lg font-semibold text-slate-900">Top Produk Tersewa</h3>
                        <p class="text-sm text-slate-500">Produk dengan performa sewa tertinggi.</p>
                    </div>

                    <HorizontalBarChart :labels="topProductsChart.labels" :values="topProductsChart.values" />
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Ringkasan Cepat</h3>

                    <div class="mt-4 space-y-3">
                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs text-slate-500">Average Order Value</p>
                            <p class="mt-1 text-lg font-semibold text-slate-900">
                                {{ formatCurrency(summary?.average_order_value ?? 0) }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs text-slate-500">Periode Filter</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900">
                                {{ dateFrom || 'Semua awal' }} - {{ dateTo || 'Semua akhir' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs text-slate-500">Jenis Laporan</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900">{{ reportType }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada data laporan"
                    empty-description="Ubah filter tanggal atau jenis laporan untuk melihat data.">
                    <template #cell-user_name="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.user_name || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.user_email || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-amount_label="{ row }">
                        <span class="font-semibold text-slate-900">{{ row.amount_label || '-' }}</span>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>
    </AdminLayout>
</template>