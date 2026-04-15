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
    Shield,
    RotateCcw,
    CheckCircle2,
    CreditCard,
    Eye,
} from 'lucide-vue-next'

const props = defineProps({
    guarantees: {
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
            pending_return: 0,
            returned: 0,
            ktp: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const type = ref(props.filters.type || '')
const status = ref(props.filters.status || '')

const selectedGuarantee = ref(null)
const openReturnModal = ref(false)
const actionLoading = ref(false)

const rows = computed(() => props.guarantees?.data || [])
const paginationLinks = computed(() => props.guarantees?.links || [])

const statCards = [
    {
        label: 'Total Jaminan',
        value: props.stats.total,
        icon: Shield,
        variant: 'blue',
    },
    {
        label: 'Pending Return',
        value: props.stats.pending_return,
        icon: RotateCcw,
        variant: 'amber',
    },
    {
        label: 'Returned',
        value: props.stats.returned,
        icon: CheckCircle2,
        variant: 'emerald',
    },
    {
        label: 'Tipe KTP',
        value: props.stats.ktp,
        icon: CreditCard,
        variant: 'red',
    },
]

const columns = [
    { key: 'rental_code', label: 'Rental' },
    { key: 'user_name', label: 'Penyewa' },
    { key: 'type', label: 'Tipe' },
    { key: 'summary', label: 'Ringkasan' },
    { key: 'status', label: 'Status' },
    { key: 'returned_at_label', label: 'Returned At' },
    { key: 'actions', label: 'Aksi' },
]

const applyFilters = () => {
    router.get(
        route('admin.guarantees.index'),
        {
            search: search.value,
            type: type.value,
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
    type.value = ''
    status.value = ''
    applyFilters()
}

const openReturn = (guarantee) => {
    selectedGuarantee.value = guarantee
    openReturnModal.value = true
}

const processReturn = () => {
    if (!selectedGuarantee.value) return

    actionLoading.value = true

    router.post(
        route('admin.guarantees.return', selectedGuarantee.value.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openReturnModal.value = false
                selectedGuarantee.value = null
            },
        }
    )
}

const statusVariant = (value) => (value ? 'success' : 'warning')
</script>

<template>
    <AdminLayout title="Guarantees" subtitle="Monitoring jaminan. Operasional utama tetap terhubung ke rental.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Guarantees"
                subtitle="Gunakan halaman ini untuk melihat status jaminan dan pengembalian jaminan." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari rental code atau nama user..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-3 lg:grid-cols-2">
                        <select v-model="type"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua tipe</option>
                            <option value="ktp">KTP</option>
                            <option value="barang">Barang</option>
                        </select>

                        <select v-model="status"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua status</option>
                            <option value="pending">Belum Returned</option>
                            <option value="returned">Returned</option>
                        </select>
                    </div>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada jaminan"
                    empty-description="Data jaminan akan tampil di halaman ini.">
                    <template #cell-rental_code="{ row }">
                        <Link :href="route('admin.rentals.show', row.rental_id)"
                            class="font-semibold text-blue-600 hover:text-blue-700">
                            {{ row.rental_code || '-' }}
                        </Link>
                    </template>

                    <template #cell-user_name="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.user_name || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.user_email || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-status="{ row }">
                        <AppBadge :variant="statusVariant(row.is_returned)">
                            {{ row.is_returned ? 'Returned' : 'Belum Returned' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <Link :href="route('admin.rentals.show', row.rental_id)">
                                <AdminIconButton title="Lihat Rental" variant="default">
                                    <Eye class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>

                            <AdminIconButton v-if="!row.is_returned" title="Mark Returned" variant="primary"
                                @click="openReturn(row)">
                                <RotateCcw class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <ConfirmModal :open="openReturnModal" title="Tandai Jaminan Returned"
            message="Yakin ingin menandai jaminan ini sudah dikembalikan?" confirm-text="Ya, Returned"
            :loading="actionLoading" variant="success" @close="openReturnModal = false" @confirm="processReturn" />
    </AdminLayout>
</template>