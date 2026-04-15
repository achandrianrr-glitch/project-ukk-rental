<script setup>
import { computed, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AdminStatCard from '@/Components/admin/AdminStatCard.vue'
import AdminTableToolbar from '@/Components/admin/AdminTableToolbar.vue'
import DataTable from '@/Components/admin/DataTable.vue'
import AppBadge from '@/Components/ui/AppBadge.vue'
import AppPagination from '@/Components/ui/AppPagination.vue'
import {
    Boxes,
    AlertTriangle,
    RotateCcw,
    PlusCircle,
    Filter,
} from 'lucide-vue-next'

const props = defineProps({
    stockLogs: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
        }),
    },
    stock_logs: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
        }),
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    stats: {
        type: Object,
        default: () => ({
            total: 0,
            rent_out: 0,
            returned: 0,
            manual: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const action = ref(props.filters.action || '')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')

const sourceLogs = computed(() => {
    if (props.stockLogs && Array.isArray(props.stockLogs.data)) {
        return props.stockLogs
    }

    if (props.stock_logs && Array.isArray(props.stock_logs.data)) {
        return props.stock_logs
    }

    return {
        data: [],
        links: [],
    }
})

const rows = computed(() => sourceLogs.value.data || [])
const paginationLinks = computed(() => sourceLogs.value.links || [])

const statCards = computed(() => [
    {
        label: 'Total Log',
        value: props.stats.total,
        icon: Boxes,
        variant: 'emerald',
    },
    {
        label: 'Rent Out',
        value: props.stats.rent_out,
        icon: AlertTriangle,
        variant: 'amber',
    },
    {
        label: 'Return',
        value: props.stats.returned,
        icon: RotateCcw,
        variant: 'blue',
    },
    {
        label: 'Manual / Import',
        value: props.stats.manual,
        icon: PlusCircle,
        variant: 'red',
    },
])

const columns = [
    { key: 'product_name', label: 'Produk' },
    { key: 'action', label: 'Aksi' },
    { key: 'quantity_change', label: 'Perubahan' },
    { key: 'stock_flow', label: 'Before → After' },
    { key: 'reference', label: 'Referensi' },
    { key: 'created_by_name', label: 'Oleh' },
    { key: 'created_at_label', label: 'Tanggal' },
]

const applyFilters = () => {
    router.get(
        route('admin.stock-logs.index'),
        {
            search: search.value,
            action: action.value,
            date_from: dateFrom.value,
            date_to: dateTo.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    )
}

const resetFilters = () => {
    search.value = ''
    action.value = ''
    dateFrom.value = ''
    dateTo.value = ''
    applyFilters()
}

const actionVariant = (value) => {
    if (value === 'rent_out') return 'warning'
    if (value === 'return') return 'success'
    if (value === 'manual_add' || value === 'import' || value === 'initial') return 'primary'
    if (value === 'manual_reduce') return 'danger'
    return 'default'
}

const quantityColor = (value) => {
    return Number(value) >= 0 ? 'text-emerald-600' : 'text-red-600'
}
</script>

<template>
    <AdminLayout title="Stock Logs" subtitle="Lihat histori perubahan stok produk secara detail dan aman.">
        <div class="space-y-6">
            <AdminPageHeader title="Kelola Stock Logs"
                subtitle="Pantau semua perubahan stok dari rental, return, manual, dan import." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari produk atau note..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-4 xl:grid-cols-[220px_1fr_1fr]">
                        <select v-model="action"
                            class="h-11 rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100"
                            @change="applyFilters">
                            <option value="">Semua aksi</option>
                            <option value="initial">Initial</option>
                            <option value="rent_out">Rent Out</option>
                            <option value="return">Return</option>
                            <option value="manual_add">Manual Add</option>
                            <option value="manual_reduce">Manual Reduce</option>
                            <option value="import">Import</option>
                        </select>

                        <input v-model="dateFrom" type="date"
                            class="h-11 rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />

                        <input v-model="dateTo" type="date"
                            class="h-11 rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </template>

                <template #right-actions>
                    <button type="button"
                        class="inline-flex h-11 items-center gap-2 rounded-2xl bg-emerald-600 px-5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                        @click="applyFilters">
                        <Filter class="h-4 w-4" />
                        Terapkan
                    </button>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada stock log"
                    empty-description="Perubahan stok produk akan terekam di halaman ini.">
                    <template #cell-product_name="{ row }">
                        <div class="inline-flex items-center gap-2">
                            <Boxes class="h-4 w-4 text-emerald-700" />
                            <span class="font-semibold text-slate-900">{{ row.product_name || '-' }}</span>
                        </div>
                    </template>

                    <template #cell-action="{ value }">
                        <AppBadge :variant="actionVariant(value)">
                            {{ value || '-' }}
                        </AppBadge>
                    </template>

                    <template #cell-quantity_change="{ value }">
                        <span class="font-semibold" :class="quantityColor(value)">
                            {{ Number(value) > 0 ? `+${value}` : value }}
                        </span>
                    </template>

                    <template #cell-reference="{ row }">
                        <div class="min-w-0">
                            <Link v-if="row.rental_id" :href="route('admin.rentals.show', row.rental_id)"
                                class="font-semibold text-emerald-700 hover:text-emerald-800">
                                {{ row.rental_code || 'Lihat Rental' }}
                            </Link>

                            <p v-else class="text-sm text-slate-500">
                                {{ row.note || '-' }}
                            </p>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>
    </AdminLayout>
</template>