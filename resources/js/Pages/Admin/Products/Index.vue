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
    Backpack,
    CheckCircle2,
    Star,
    AlertTriangle,
    Plus,
    Eye,
    Pencil,
    Trash2,
} from 'lucide-vue-next'

const props = defineProps({
    products: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
        }),
    },
    categories: {
        type: Array,
        default: () => [],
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
            low_stock: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const category = ref(props.filters.category || '')
const status = ref(props.filters.status || '')
const featured = ref(props.filters.featured || '')

const openDeleteModal = ref(false)
const deleteLoading = ref(false)
const selectedProduct = ref(null)

const rows = computed(() => props.products?.data || [])
const paginationLinks = computed(() => props.products?.links || [])

const statCards = [
    {
        label: 'Total Produk',
        value: props.stats.total,
        icon: Backpack,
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
        label: 'Stok Kritis',
        value: props.stats.low_stock,
        icon: AlertTriangle,
        variant: 'red',
    },
]

const columns = [
    { key: 'product', label: 'Produk' },
    { key: 'category_name', label: 'Kategori' },
    { key: 'price_label', label: 'Harga / Hari' },
    { key: 'stock_label', label: 'Stok' },
    { key: 'status', label: 'Status' },
    { key: 'featured', label: 'Featured' },
    { key: 'actions', label: 'Aksi' },
]

const applyFilters = () => {
    router.get(
        route('admin.products.index'),
        {
            search: search.value,
            category: category.value,
            status: status.value,
            featured: featured.value,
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
    category.value = ''
    status.value = ''
    featured.value = ''
    applyFilters()
}

const openDelete = (product) => {
    selectedProduct.value = product
    openDeleteModal.value = true
}

const destroyProduct = () => {
    if (!selectedProduct.value) return

    deleteLoading.value = true

    router.delete(route('admin.products.destroy', selectedProduct.value.id), {
        preserveScroll: true,
        onFinish: () => {
            deleteLoading.value = false
            openDeleteModal.value = false
            selectedProduct.value = null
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
    <AdminLayout title="Products" subtitle="Kelola katalog produk yang tampil di sisi user.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Products"
                subtitle="Produk yang diatur di sini akan dipakai pada katalog user dan proses rental.">
                <template #actions>
                    <Link :href="route('admin.products.create')"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700">
                        <Plus class="h-4 w-4" />
                        Tambah Produk
                    </Link>
                </template>
            </AdminPageHeader>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari nama, slug, atau SKU..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-3 lg:grid-cols-3">
                        <select v-model="category"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua kategori</option>
                            <option v-for="item in categories" :key="item.id" :value="item.slug || item.id">
                                {{ item.name }}
                            </option>
                        </select>

                        <select v-model="status"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>

                        <select v-model="featured"
                            class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                            @change="applyFilters">
                            <option value="">Semua featured</option>
                            <option value="1">Featured</option>
                            <option value="0">Normal</option>
                        </select>
                    </div>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada produk"
                    empty-description="Tambahkan produk agar katalog user bisa tampil.">
                    <template #cell-product="{ row }">
                        <div class="flex items-center gap-3">
                            <img v-if="row.primary_image_url" :src="row.primary_image_url" :alt="row.name"
                                class="h-11 w-11 rounded-xl object-cover" />

                            <div v-else
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-[11px] font-bold text-slate-400">
                                IMG
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ row.name }}</p>
                                <p class="mt-1 truncate text-xs text-slate-500">{{ row.slug || '-' }}</p>
                            </div>
                        </div>
                    </template>

                    <template #cell-price_label="{ row }">
                        <span class="font-semibold text-slate-900">{{ row.price_label || '-' }}</span>
                    </template>

                    <template #cell-stock_label="{ row }">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ row.stock_label || '-' }}</p>
                            <p v-if="Number(row.stock_available) <= 2"
                                class="mt-1 text-[11px] font-medium text-red-500">
                                Stok kritis
                            </p>
                        </div>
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
                            <Link :href="route('admin.products.edit', row.id)">
                                <AdminIconButton title="Lihat / Edit Produk" variant="default">
                                    <Eye class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>

                            <Link :href="route('admin.products.edit', row.id)">
                                <AdminIconButton title="Edit Produk" variant="blue">
                                    <Pencil class="h-4 w-4" />
                                </AdminIconButton>
                            </Link>

                            <AdminIconButton title="Hapus Produk" variant="red" @click="openDelete(row)">
                                <Trash2 class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <ConfirmModal :open="openDeleteModal" title="Hapus Produk" message="Yakin ingin menghapus produk ini?"
            confirm-text="Ya, Hapus" :loading="deleteLoading" variant="danger" @close="openDeleteModal = false"
            @confirm="destroyProduct" />
    </AdminLayout>
</template>