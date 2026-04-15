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
import ConfirmModal from '@/Components/ui/ConfirmModal.vue'
import {
    ClipboardList,
    CheckCircle2,
    PlayCircle,
    AlertTriangle,
    Eye,
    Check,
    Play,
    RotateCcw,
} from 'lucide-vue-next'

const props = defineProps({
    rentals: {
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
            pending_payment: 0,
            confirmed: 0,
            active: 0,
            overdue: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const status = ref(props.filters.status || '')

const rows = computed(() => props.rentals?.data || [])
const paginationLinks = computed(() => props.rentals?.links || [])

const openConfirmModal = ref(false)
const openActivateModal = ref(false)
const openReturnModal = ref(false)
const selectedRental = ref(null)
const actionLoading = ref(false)

const columns = [
    { key: 'rental_code', label: 'Kode Rental' },
    { key: 'user_name', label: 'Penyewa' },
    { key: 'period_label', label: 'Periode' },
    { key: 'payment_status', label: 'Payment' },
    { key: 'status', label: 'Status Rental' },
    { key: 'grand_total_label', label: 'Grand Total' },
    { key: 'actions', label: 'Aksi' },
]

const statCards = [
    {
        label: 'Pending Payment',
        value: props.stats.pending_payment,
        icon: ClipboardList,
        variant: 'amber',
    },
    {
        label: 'Confirmed',
        value: props.stats.confirmed,
        icon: CheckCircle2,
        variant: 'blue',
    },
    {
        label: 'Active',
        value: props.stats.active,
        icon: PlayCircle,
        variant: 'emerald',
    },
    {
        label: 'Overdue',
        value: props.stats.overdue,
        icon: AlertTriangle,
        variant: 'red',
    },
]

const statusVariant = (value) => {
    if (value === 'pending_payment') return 'warning'
    if (value === 'confirmed') return 'info'
    if (value === 'active') return 'primary'
    if (value === 'returned') return 'success'
    if (value === 'cancelled' || value === 'overdue') return 'danger'
    return 'default'
}

const paymentVariant = (value) => {
    if (value === 'paid') return 'success'
    if (value === 'pending') return 'warning'
    if (value === 'refunded') return 'info'
    return 'danger'
}

const statusLabel = (value) => {
    const map = {
        pending_payment: 'Pending Payment',
        confirmed: 'Confirmed',
        active: 'Active',
        returned: 'Returned',
        cancelled: 'Cancelled',
        overdue: 'Overdue',
    }

    return map[value] || value || '-'
}

const applyFilters = () => {
    router.get(
        route('admin.rentals.index'),
        {
            search: search.value,
            status: status.value,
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
    applyFilters()
}

const openConfirm = (rental) => {
    selectedRental.value = rental
    openConfirmModal.value = true
}

const openActivate = (rental) => {
    selectedRental.value = rental
    openActivateModal.value = true
}

const openReturn = (rental) => {
    selectedRental.value = rental
    openReturnModal.value = true
}

const confirmRental = () => {
    if (!selectedRental.value) return

    actionLoading.value = true

    router.post(
        route('admin.rentals.confirm', selectedRental.value.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openConfirmModal.value = false
                selectedRental.value = null
            },
        }
    )
}

const activateRental = () => {
    if (!selectedRental.value) return

    actionLoading.value = true

    router.post(
        route('admin.rentals.activate', selectedRental.value.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openActivateModal.value = false
                selectedRental.value = null
            },
        }
    )
}

const processReturn = () => {
    if (!selectedRental.value) return

    actionLoading.value = true

    router.post(
        route('admin.rentals.return', selectedRental.value.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openReturnModal.value = false
                selectedRental.value = null
            },
        }
    )
}
</script>

<template>
    <AdminLayout title="Rentals" subtitle="Pusat operasional rental: payment, jaminan, activate, dan return.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Rentals"
                subtitle="Gunakan halaman ini sebagai pusat utama operasional rental." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari kode rental, nama, atau email..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <select v-model="status"
                        class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                        @change="applyFilters">
                        <option value="">Semua status</option>
                        <option value="pending_payment">Pending Payment</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="active">Active</option>
                        <option value="returned">Returned</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="overdue">Overdue</option>
                    </select>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada rental"
                    empty-description="Transaksi rental akan tampil di halaman ini.">
                    <template #cell-user_name="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.user_name || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.user_email || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-payment_status="{ row }">
                        <AppBadge :variant="paymentVariant(row.payment_status)">
                            {{ row.payment_status || '-' }}
                        </AppBadge>
                    </template>

                    <template #cell-status="{ value }">
                        <AppBadge :variant="statusVariant(value)">
                            {{ statusLabel(value) }}
                        </AppBadge>
                    </template>

                    <template #cell-grand_total_label="{ row }">
                        <span class="font-semibold text-slate-900">{{ row.grand_total_label || '-' }}</span>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <Link :href="route('admin.rentals.show', row.id)">
                                <AdminIconButton title="Detail" variant="default">
                                    <Eye class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>

                            <AdminIconButton v-if="row.status === 'pending_payment' && row.payment_status !== 'paid'"
                                title="Confirm Manual" variant="blue" @click="openConfirm(row)">
                                <Check class="h-4 w-4" />
                            </AdminIconButton>

                            <AdminIconButton v-if="row.status === 'confirmed'" title="Activate Rental" variant="primary"
                                @click="openActivate(row)">
                                <Play class="h-4 w-4" />
                            </AdminIconButton>

                            <AdminIconButton v-if="['active', 'overdue'].includes(row.status)" title="Return Rental"
                                variant="amber" @click="openReturn(row)">
                                <RotateCcw class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <ConfirmModal :open="openConfirmModal" title="Konfirmasi Rental Manual"
            message="Gunakan ini hanya untuk alur manual / cash. Untuk Midtrans sukses, rental seharusnya otomatis confirmed."
            confirm-text="Ya, Confirm" :loading="actionLoading" variant="primary" @close="openConfirmModal = false"
            @confirm="confirmRental" />

        <ConfirmModal :open="openActivateModal" title="Aktifkan Rental"
            message="Pastikan jaminan sudah diterima sebelum mengaktifkan rental." confirm-text="Ya, Activate"
            :loading="actionLoading" variant="primary" @close="openActivateModal = false" @confirm="activateRental" />

        <ConfirmModal :open="openReturnModal" title="Proses Return"
            message="Pastikan semua barang sudah dicek sebelum menyelesaikan return." confirm-text="Ya, Return"
            :loading="actionLoading" variant="success" @close="openReturnModal = false" @confirm="processReturn" />
    </AdminLayout>
</template>