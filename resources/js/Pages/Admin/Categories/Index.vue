<script setup>
import { computed, ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AdminStatCard from '@/Components/admin/AdminStatCard.vue'
import AdminTableToolbar from '@/Components/admin/AdminTableToolbar.vue'
import DataTable from '@/Components/admin/DataTable.vue'
import AdminIconButton from '@/Components/admin/AdminIconButton.vue'
import AppBadge from '@/Components/ui/AppBadge.vue'
import AppPagination from '@/Components/ui/AppPagination.vue'
import AppModal from '@/Components/ui/AppModal.vue'
import ConfirmModal from '@/Components/ui/ConfirmModal.vue'
import {
    FolderKanban,
    CheckCircle2,
    XCircle,
    Boxes,
    Plus,
    Pencil,
    Trash2,
} from 'lucide-vue-next'

const props = defineProps({
    categories: {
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
            inactive: 0,
            total_products: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const activeOnly = ref(!!props.filters.active_only)

const openCreateModal = ref(false)
const openEditModal = ref(false)
const openDeleteModal = ref(false)
const selectedCategory = ref(null)
const actionLoading = ref(false)

const rows = computed(() => props.categories?.data || [])
const paginationLinks = computed(() => props.categories?.links || [])

const statCards = [
    {
        label: 'Total Kategori',
        value: props.stats.total,
        icon: FolderKanban,
        variant: 'blue',
    },
    {
        label: 'Aktif',
        value: props.stats.active,
        icon: CheckCircle2,
        variant: 'emerald',
    },
    {
        label: 'Nonaktif',
        value: props.stats.inactive,
        icon: XCircle,
        variant: 'red',
    },
    {
        label: 'Total Produk',
        value: props.stats.total_products,
        icon: Boxes,
        variant: 'amber',
    },
]

const columns = [
    { key: 'name', label: 'Kategori' },
    { key: 'icon', label: 'Icon' },
    { key: 'products_count', label: 'Jumlah Produk' },
    { key: 'sort_order', label: 'Sort' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Aksi' },
]

const createForm = useForm({
    name: '',
    description: '',
    icon: '',
    is_active: true,
    sort_order: 0,
})

const editForm = useForm({
    name: '',
    description: '',
    icon: '',
    is_active: true,
    sort_order: 0,
    _method: 'put',
})

const applyFilters = () => {
    router.get(
        route('admin.categories.index'),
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

const submitCreate = () => {
    createForm.post(route('admin.categories.store'), {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset()
            createForm.is_active = true
            createForm.sort_order = 0
            openCreateModal.value = false
        },
    })
}

const openEdit = (category) => {
    selectedCategory.value = category

    editForm.name = category.name || ''
    editForm.description = category.description || ''
    editForm.icon = category.icon || ''
    editForm.is_active = !!category.is_active
    editForm.sort_order = category.sort_order || 0

    openEditModal.value = true
}

const submitEdit = () => {
    if (!selectedCategory.value) return

    editForm.post(route('admin.categories.update', selectedCategory.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            openEditModal.value = false
            selectedCategory.value = null
        },
    })
}

const openDelete = (category) => {
    selectedCategory.value = category
    openDeleteModal.value = true
}

const destroyCategory = () => {
    if (!selectedCategory.value) return

    actionLoading.value = true

    router.delete(route('admin.categories.destroy', selectedCategory.value.id), {
        preserveScroll: true,
        onFinish: () => {
            actionLoading.value = false
            openDeleteModal.value = false
            selectedCategory.value = null
        },
    })
}

const statusVariant = (row) => {
    return row.is_active ? 'success' : 'danger'
}
</script>

<template>
    <AdminLayout title="Categories" subtitle="Kelola kategori yang dipakai di katalog user.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Categories"
                subtitle="Kategori di sini dipakai untuk pengelompokan produk pada katalog user.">
                <template #actions>
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        @click="openCreateModal = true">
                        <Plus class="h-4 w-4" />
                        Tambah Kategori
                    </button>
                </template>
            </AdminPageHeader>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari nama kategori..." @apply="applyFilters"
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
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada kategori"
                    empty-description="Tambahkan kategori agar produk lebih rapi di katalog.">
                    <template #cell-name="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.name }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.description || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-icon="{ row }">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">{{ row.icon || '📁' }}</span>
                            <span class="text-xs text-slate-500">{{ row.icon || '-' }}</span>
                        </div>
                    </template>

                    <template #cell-status="{ row }">
                        <AppBadge :variant="statusVariant(row)">
                            {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <AdminIconButton title="Edit Kategori" variant="blue" @click="openEdit(row)">
                                <Pencil class="h-4 w-4" />
                            </AdminIconButton>

                            <AdminIconButton title="Hapus Kategori" variant="red" @click="openDelete(row)">
                                <Trash2 class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <AppModal :open="openCreateModal" title="Tambah Kategori" max-width="max-w-2xl"
            @close="openCreateModal = false">
            <div class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Nama</label>
                    <input v-model="createForm.name" type="text"
                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Icon</label>
                    <input v-model="createForm.icon" type="text"
                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                        placeholder="tent / backpack / emoji" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
                    <textarea v-model="createForm.description" rows="4"
                        class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Sort Order</label>
                        <input v-model="createForm.sort_order" type="number" min="0"
                            class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                    </div>

                    <label
                        class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700 sm:mt-7">
                        <input v-model="createForm.is_active" type="checkbox"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                        Aktif
                    </label>
                </div>
            </div>

            <template #footer>
                <div class="flex flex-wrap justify-end gap-3">
                    <button type="button"
                        class="inline-flex h-10 items-center rounded-xl border border-slate-200 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        @click="openCreateModal = false">
                        Batal
                    </button>

                    <button type="button"
                        class="inline-flex h-10 items-center rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        :disabled="createForm.processing" @click="submitCreate">
                        {{ createForm.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </template>
        </AppModal>

        <AppModal :open="openEditModal" title="Edit Kategori" max-width="max-w-2xl" @close="openEditModal = false">
            <div class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Nama</label>
                    <input v-model="editForm.name" type="text"
                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Icon</label>
                    <input v-model="editForm.icon" type="text"
                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
                    <textarea v-model="editForm.description" rows="4"
                        class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Sort Order</label>
                        <input v-model="editForm.sort_order" type="number" min="0"
                            class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                    </div>

                    <label
                        class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700 sm:mt-7">
                        <input v-model="editForm.is_active" type="checkbox"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                        Aktif
                    </label>
                </div>
            </div>

            <template #footer>
                <div class="flex flex-wrap justify-end gap-3">
                    <button type="button"
                        class="inline-flex h-10 items-center rounded-xl border border-slate-200 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        @click="openEditModal = false">
                        Batal
                    </button>

                    <button type="button"
                        class="inline-flex h-10 items-center rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        :disabled="editForm.processing" @click="submitEdit">
                        {{ editForm.processing ? 'Menyimpan...' : 'Update' }}
                    </button>
                </div>
            </template>
        </AppModal>

        <ConfirmModal :open="openDeleteModal" title="Hapus Kategori" message="Yakin ingin menghapus kategori ini?"
            confirm-text="Ya, Hapus" :loading="actionLoading" variant="danger" @close="openDeleteModal = false"
            @confirm="destroyCategory" />
    </AdminLayout>
</template>