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
    Image as ImageIcon,
    CheckCircle2,
    XCircle,
    Link2,
    Plus,
    Pencil,
    Trash2,
    Filter,
} from 'lucide-vue-next'

const props = defineProps({
    banners: {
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
            with_button: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const activeOnly = ref(!!props.filters.active_only)

const openCreateModal = ref(false)
const openEditModal = ref(false)
const openDeleteModal = ref(false)
const selectedBanner = ref(null)
const actionLoading = ref(false)

const rows = computed(() => props.banners?.data || [])
const paginationLinks = computed(() => props.banners?.links || [])

const statCards = computed(() => [
    {
        label: 'Total Banner',
        value: props.stats.total,
        icon: ImageIcon,
        variant: 'emerald',
    },
    {
        label: 'Aktif',
        value: props.stats.active,
        icon: CheckCircle2,
        variant: 'blue',
    },
    {
        label: 'Nonaktif',
        value: props.stats.inactive,
        icon: XCircle,
        variant: 'red',
    },
    {
        label: 'Pakai CTA',
        value: props.stats.with_button,
        icon: Link2,
        variant: 'amber',
    },
])

const columns = [
    { key: 'banner', label: 'Banner' },
    { key: 'button', label: 'CTA' },
    { key: 'sort_order', label: 'Sort' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Aksi' },
]

const createForm = useForm({
    title: '',
    subtitle: '',
    image_path: '',
    button_text: '',
    button_url: '',
    is_active: true,
    sort_order: 0,
})

const editForm = useForm({
    title: '',
    subtitle: '',
    image_path: '',
    button_text: '',
    button_url: '',
    is_active: true,
    sort_order: 0,
    _method: 'put',
})

const applyFilters = () => {
    router.get(
        route('admin.banners.index'),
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
    createForm.post(route('admin.banners.store'), {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset()
            createForm.is_active = true
            createForm.sort_order = 0
            openCreateModal.value = false
        },
    })
}

const openEdit = (banner) => {
    selectedBanner.value = banner

    editForm.title = banner.title || ''
    editForm.subtitle = banner.subtitle || ''
    editForm.image_path = banner.image_path || ''
    editForm.button_text = banner.button_text || ''
    editForm.button_url = banner.button_url || ''
    editForm.is_active = !!banner.is_active
    editForm.sort_order = banner.sort_order || 0

    openEditModal.value = true
}

const submitEdit = () => {
    if (!selectedBanner.value) return

    editForm.post(route('admin.banners.update', selectedBanner.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            openEditModal.value = false
            selectedBanner.value = null
        },
    })
}

const openDelete = (banner) => {
    selectedBanner.value = banner
    openDeleteModal.value = true
}

const destroyBanner = () => {
    if (!selectedBanner.value) return

    actionLoading.value = true

    router.delete(route('admin.banners.destroy', selectedBanner.value.id), {
        preserveScroll: true,
        onFinish: () => {
            actionLoading.value = false
            openDeleteModal.value = false
            selectedBanner.value = null
        },
    })
}

const statusVariant = (row) => {
    return row.is_active ? 'success' : 'danger'
}
</script>

<template>
    <AdminLayout title="Banners" subtitle="Kelola banner landing page, CTA, dan urutan tampil.">
        <div class="space-y-6">
            <AdminPageHeader title="Kelola Banners"
                subtitle="Atur banner utama landing page dengan tampilan ringkas dan konsisten.">
                <template #actions>
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-2xl bg-emerald-600 px-4 text-sm font-semibold text-white transition hover:bg-emerald-700"
                        @click="openCreateModal = true">
                        <Plus class="h-4 w-4" />
                        Tambah
                    </button>
                </template>
            </AdminPageHeader>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari title, subtitle, atau CTA..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <input v-model="activeOnly" type="checkbox"
                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                            @change="applyFilters" />
                        Aktif saja
                    </label>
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
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada banner"
                    empty-description="Banner landing page akan tampil di halaman ini.">
                    <template #cell-banner="{ row }">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                                <ImageIcon class="h-5 w-5" />
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ row.title }}</p>
                                <p class="mt-1 truncate text-xs text-slate-500">{{ row.subtitle || '-' }}</p>
                            </div>
                        </div>
                    </template>

                    <template #cell-button="{ row }">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ row.button_text || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.button_url || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-status="{ row }">
                        <AppBadge :variant="statusVariant(row)">
                            {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <AdminIconButton title="Edit Banner" variant="blue" @click="openEdit(row)">
                                <Pencil class="h-4 w-4" />
                            </AdminIconButton>

                            <AdminIconButton title="Hapus Banner" variant="red" @click="openDelete(row)">
                                <Trash2 class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <AppModal :open="openCreateModal" title="Tambah Banner" max-width="max-w-3xl" @close="openCreateModal = false">
            <div class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Title</label>
                    <input v-model="createForm.title" type="text"
                        class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Subtitle</label>
                    <textarea v-model="createForm.subtitle" rows="4"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Image Path</label>
                    <input v-model="createForm.image_path" type="text"
                        class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100"
                        placeholder="banners/banner-1.jpg" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Button Text</label>
                        <input v-model="createForm.button_text" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Button URL</label>
                        <input v-model="createForm.button_url" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Sort Order</label>
                        <input v-model="createForm.sort_order" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <label
                        class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700 sm:mt-7">
                        <input v-model="createForm.is_active" type="checkbox"
                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                        Aktif
                    </label>
                </div>
            </div>

            <template #footer>
                <div class="flex flex-wrap justify-end gap-3">
                    <button type="button"
                        class="inline-flex h-10 items-center rounded-2xl border border-slate-200 px-4 text-sm font-semibold text-slate-700 transition hover:border-emerald-200 hover:text-emerald-700"
                        @click="openCreateModal = false">
                        Batal
                    </button>

                    <button type="button"
                        class="inline-flex h-10 items-center rounded-2xl bg-emerald-600 px-4 text-sm font-semibold text-white transition hover:bg-emerald-700"
                        :disabled="createForm.processing" @click="submitCreate">
                        {{ createForm.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </template>
        </AppModal>

        <AppModal :open="openEditModal" title="Edit Banner" max-width="max-w-3xl" @close="openEditModal = false">
            <div class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Title</label>
                    <input v-model="editForm.title" type="text"
                        class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Subtitle</label>
                    <textarea v-model="editForm.subtitle" rows="4"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Image Path</label>
                    <input v-model="editForm.image_path" type="text"
                        class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Button Text</label>
                        <input v-model="editForm.button_text" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Button URL</label>
                        <input v-model="editForm.button_url" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Sort Order</label>
                        <input v-model="editForm.sort_order" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <label
                        class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700 sm:mt-7">
                        <input v-model="editForm.is_active" type="checkbox"
                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                        Aktif
                    </label>
                </div>
            </div>

            <template #footer>
                <div class="flex flex-wrap justify-end gap-3">
                    <button type="button"
                        class="inline-flex h-10 items-center rounded-2xl border border-slate-200 px-4 text-sm font-semibold text-slate-700 transition hover:border-emerald-200 hover:text-emerald-700"
                        @click="openEditModal = false">
                        Batal
                    </button>

                    <button type="button"
                        class="inline-flex h-10 items-center rounded-2xl bg-emerald-600 px-4 text-sm font-semibold text-white transition hover:bg-emerald-700"
                        :disabled="editForm.processing" @click="submitEdit">
                        {{ editForm.processing ? 'Menyimpan...' : 'Update' }}
                    </button>
                </div>
            </template>
        </AppModal>

        <ConfirmModal :open="openDeleteModal" title="Hapus Banner" message="Yakin ingin menghapus banner ini?"
            confirm-text="Ya, Hapus" :loading="actionLoading" variant="danger" @close="openDeleteModal = false"
            @confirm="destroyBanner" />
    </AdminLayout>
</template>