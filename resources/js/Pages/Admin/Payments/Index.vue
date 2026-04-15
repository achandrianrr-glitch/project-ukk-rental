<script setup>
import { computed, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AdminStatCard from '@/Components/admin/AdminStatCard.vue'
import AdminTableToolbar from '@/Components/admin/AdminTableToolbar.vue'
import DataTable from '@/Components/admin/DataTable.vue'
import AdminIconButton from '@/Components/admin/AdminIconButton.vue'
import AppBadge from '@/Components/ui/AppBadge.vue'
import AppPagination from '@/Components/ui/AppPagination.vue'
import {
    Wallet,
    CheckCircle2,
    XCircle,
    RotateCcw,
    Eye,
} from 'lucide-vue-next'

const props = defineProps({
    payments: {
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
            pending: 0,
            paid: 0,
            failed: 0,
            refunded: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const status = ref(props.filters.status || '')
const method = ref(props.filters.method || '')

const rows = computed(() => props.payments?.data || [])
const paginationLinks = computed(() => props.payments?.links || [])

const statCards = [
    {
        label: 'Pending',
        value: props.stats.pending,
        icon: Wallet,
        variant: 'amber',
    },
    {
        label: 'Paid',
        value: props.stats.paid,
        icon: CheckCircle2,
        variant: 'emerald',
    },
    {
        label: 'Failed',
        value: props.stats.failed,
        icon: XCircle,
        variant: 'red',
    },
    {
        label: 'Refunded',
        value: props.stats.refunded,
        icon: RotateCcw,
        variant: 'blue',
    },
]

const columns = [
    { key: 'payment_code', label: 'Payment Code' },
    { key: 'rental_code', label: 'Rental' },
    { key: 'payer', label: 'Penyewa' },
    { key: 'method', label: 'Metode' },
    { key: 'amount_label', label: 'Jumlah' },
    { key: 'status', label: 'Status' },
    { key: 'created_at_label', label: 'Tanggal' },
    { key: 'actions', label: 'Aksi' },
]

const applyFilters = () => {
    router.get(
        route('admin.payments.index'),
        {
            search: search.value,
            status: status.value,
            method: method.value,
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
    status.value = ''
    method.value = ''
    applyFilters()
}

const statusVariant = (value) => {
    if (value === 'paid') return 'success'
    if (value === 'pending') return 'warning'
    if (value === 'refunded') return 'info'
    return 'danger'
}
</script>

<template>
    <AdminLayout title="Payments" subtitle="Monitoring pembayaran. Operasional utama tetap di Rentals.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Payments"
                subtitle="Gunakan halaman ini untuk monitoring transaksi payment." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari payment code atau rental code..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-3 lg:grid-cols-2">
                        <select v-model="status"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua status</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="failed">Failed</option>
                            <option value="expired">Expired</option>
                            <option value="refunded">Refunded</option>
                        </select>

                        <select v-model="method"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua metode</option>
                            <option value="midtrans">Midtrans</option>
                            <option value="cash">Cash</option>
                            <option value="transfer_manual">Transfer Manual</option>
                        </select>
                    </div>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada pembayaran"
                    empty-description="Data payment akan tampil di halaman ini.">
                    <template #cell-rental_code="{ row }">
                        <Link :href="route('admin.rentals.show', row.rental_id)"
                            class="font-semibold text-blue-600 hover:text-blue-700">
                            {{ row.rental_code || '-' }}
                        </Link>
                    </template>

                    <template #cell-payer="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.user_name || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.user_email || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-amount_label="{ row }">
                        <span class="font-semibold text-slate-900">{{ row.amount_label || '-' }}</span>
                    </template>

                    <template #cell-status="{ value }">
                        <AppBadge :variant="statusVariant(value)">
                            {{ value || '-' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <Link :href="route('admin.rentals.show', row.rental_id)">
                                <AdminIconButton title="Lihat Rental" variant="default">
                                    <Eye class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>
    </AdminLayout>
</template>