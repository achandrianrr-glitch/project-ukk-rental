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
    Package,
    CheckCircle2,
    Star,
    Boxes,
    Plus,
    Eye,
    Pencil,
    Trash2,
} from 'lucide-vue-next'

const props = defineProps({
    packages: {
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
            active: 0,
            featured: 0,
            total_items: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const activeOnly = ref(!!props.filters.active_only)

const openDeleteModal = ref(false)
const deleteLoading = ref(false)
const selectedPackage = ref(null)

const rows = computed(() => props.packages?.data || [])
const paginationLinks = computed(() => props.packages?.links || [])

const statCards = [
    {
        label: 'Total Paket',
        value: props.stats.total,
        icon: Package,
        variant: 'blue',
    },
    {
        label: 'Aktif',
        value: props.stats.active,
        icon: CheckCircle2,
        variant: 'emerald',
    },
    {
        label: 'Featured',
        value: props.stats.featured,
        icon: Star,
        variant: 'amber',
    },
    {
        label: 'Total Isi Paket',
        value: props.stats.total_items,
        icon: Boxes,
        variant: 'red',
    },
]

const columns = [
    { key: 'package', label: 'Paket' },
    { key: 'items_preview', label: 'Isi Paket' },
    { key: 'price_label', label: 'Harga / Hari' },
    { key: 'deposit_label', label: 'Deposit' },
    { key: 'status', label: 'Status' },
    { key: 'featured', label: 'Featured' },
    { key: 'actions', label: 'Aksi' },
]

const applyFilters = () => {
    router.get(
        route('admin.packages.index'),
        {
            search: search.value,
            active_only: activeOnly.value ? 1 : '',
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
    activeOnly.value = false
    applyFilters()
}

const openDelete = (pkg) => {
    selectedPackage.value = pkg
    openDeleteModal.value = true
}

const destroyPackage = () => {
    if (!selectedPackage.value) return

    deleteLoading.value = true

    router.delete(route('admin.packages.destroy', selectedPackage.value.id), {
        preserveScroll: true,
        onFinish: () => {
            deleteLoading.value = false
            openDeleteModal.value = false
            selectedPackage.value = null
        },
    })
}

const statusVariant = (row) => {
    return row.is_active ? 'success' : 'danger'
}

const featuredVariant = (row) => {
    return row.is_featured ? 'primary' : 'default'
}
</script>

<template>
    <AdminLayout title="Packages" subtitle="Kelola paket bundling yang tampil di katalog user.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Packages"
                subtitle="Paket di sini dipakai untuk halaman package user dan checkout rental.">
                <template #actions>
                    <Link :href="route('admin.packages.create')"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700">
                        <Plus class="h-4 w-4" />
                        Tambah Paket
                    </Link>
                </template>
            </AdminPageHeader>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari nama paket..." @apply="applyFilters"
                @reset="resetFilters">
                <template #filters>
                    <label class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-2.5 text-sm text-slate-700">
                        <input v-model="activeOnly" type="checkbox"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" @change="applyFilters" />
                        Aktif saja
                    </label>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada paket"
                    empty-description="Tambahkan paket agar user bisa menyewa dalam bentuk bundling.">
                    <template #cell-package="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.name }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.slug || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-items_preview="{ row }">
                        <p class="line-clamp-2 max-w-[320px] text-sm text-slate-700">
                            {{ row.items_preview || '-' }}
                        </p>
                    </template>

                    <template #cell-price_label="{ row }">
                        <span class="font-semibold text-slate-900">{{ row.price_label || '-' }}</span>
                    </template>

                    <template #cell-deposit_label="{ row }">
                        <span class="font-semibold text-slate-900">{{ row.deposit_label || '-' }}</span>
                    </template>

                    <template #cell-status="{ row }">
                        <AppBadge :variant="statusVariant(row)">
                            {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                        </AppBadge>
                    </template>

                    <template #cell-featured="{ row }">
                        <AppBadge :variant="featuredVariant(row)">
                            {{ row.is_featured ? 'Featured' : 'Normal' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <Link :href="route('admin.packages.edit', row.id)">
                                <AdminIconButton title="Lihat / Edit Paket" variant="default">
                                    <Eye class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>

                            <Link :href="route('admin.packages.edit', row.id)">
                                <AdminIconButton title="Edit Paket" variant="blue">
                                    <Pencil class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>

                            <AdminIconButton title="Hapus Paket" variant="red" @click="openDelete(row)">
                                <Trash2 class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <ConfirmModal :open="openDeleteModal" title="Hapus Paket" message="Yakin ingin menghapus paket ini?"
            confirm-text="Ya, Hapus" :loading="deleteLoading" variant="danger" @close="openDeleteModal = false"
            @confirm="destroyPackage" />
    </AdminLayout>
</template>