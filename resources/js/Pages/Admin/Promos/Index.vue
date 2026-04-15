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
    TicketPercent,
    CheckCircle2,
    XCircle,
    Percent,
    Plus,
    Pencil,
    Trash2,
    Filter,
} from 'lucide-vue-next'

const props = defineProps({
    promos: {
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
            percentage: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const activeOnly = ref(!!props.filters.active_only)

const openCreateModal = ref(false)
const openEditModal = ref(false)
const openDeleteModal = ref(false)
const selectedPromo = ref(null)
const actionLoading = ref(false)

const rows = computed(() => props.promos?.data || [])
const paginationLinks = computed(() => props.promos?.links || [])

const statCards = computed(() => [
    {
        label: 'Total Promo',
        value: props.stats.total,
        icon: TicketPercent,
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
        label: 'Tipe Percentage',
        value: props.stats.percentage,
        icon: Percent,
        variant: 'amber',
    },
])

const columns = [
    { key: 'code', label: 'Kode' },
    { key: 'name', label: 'Promo' },
    { key: 'type_label', label: 'Tipe' },
    { key: 'usage_label', label: 'Kuota' },
    { key: 'period_label', label: 'Periode' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Aksi' },
]

const createForm = useForm({
    code: '',
    name: '',
    description: '',
    type: 'percentage',
    value: '',
    min_rental: '',
    max_discount: '',
    usage_limit: '',
    limit_per_user: 1,
    is_active: true,
    valid_from: '',
    valid_until: '',
})

const editForm = useForm({
    code: '',
    name: '',
    description: '',
    type: 'percentage',
    value: '',
    min_rental: '',
    max_discount: '',
    usage_limit: '',
    limit_per_user: 1,
    is_active: true,
    valid_from: '',
    valid_until: '',
    _method: 'put',
})

const applyFilters = () => {
    router.get(
        route('admin.promos.index'),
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
    createForm.post(route('admin.promos.store'), {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset()
            createForm.type = 'percentage'
            createForm.limit_per_user = 1
            createForm.is_active = true
            openCreateModal.value = false
        },
    })
}

const openEdit = (promo) => {
    selectedPromo.value = promo

    editForm.code = promo.code || ''
    editForm.name = promo.name || ''
    editForm.description = promo.description || ''
    editForm.type = promo.type || 'percentage'
    editForm.value = promo.value || ''
    editForm.min_rental = promo.min_rental || ''
    editForm.max_discount = promo.max_discount || ''
    editForm.usage_limit = promo.usage_limit || ''
    editForm.limit_per_user = promo.limit_per_user || 1
    editForm.is_active = !!promo.is_active
    editForm.valid_from = promo.valid_from_input || promo.valid_from || ''
    editForm.valid_until = promo.valid_until_input || promo.valid_until || ''

    openEditModal.value = true
}

const submitEdit = () => {
    if (!selectedPromo.value) return

    editForm.post(route('admin.promos.update', selectedPromo.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            openEditModal.value = false
            selectedPromo.value = null
        },
    })
}

const openDelete = (promo) => {
    selectedPromo.value = promo
    openDeleteModal.value = true
}

const destroyPromo = () => {
    if (!selectedPromo.value) return

    actionLoading.value = true

    router.delete(route('admin.promos.destroy', selectedPromo.value.id), {
        preserveScroll: true,
        onFinish: () => {
            actionLoading.value = false
            openDeleteModal.value = false
            selectedPromo.value = null
        },
    })
}

const statusVariant = (row) => {
    return row.is_active ? 'success' : 'danger'
}
</script>

<template>
    <AdminLayout title="Promos" subtitle="Kelola promo diskon, masa berlaku, dan batas penggunaan.">
        <div class="space-y-6">
            <AdminPageHeader title="Kelola Promos"
                subtitle="Atur kode promo, tipe diskon, kuota, dan rentang aktif dengan tampilan ringkas.">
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

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari kode atau nama promo..."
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
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada promo"
                    empty-description="Data promo akan tampil di halaman ini.">
                    <template #cell-code="{ row }">
                        <div
                            class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.18em] text-amber-700">
                            {{ row.code }}
                        </div>
                    </template>

                    <template #cell-name="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.name }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.description || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-status="{ row }">
                        <AppBadge :variant="statusVariant(row)">
                            {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <AdminIconButton title="Edit Promo" variant="blue" @click="openEdit(row)">
                                <Pencil class="h-4 w-4" />
                            </AdminIconButton>

                            <AdminIconButton title="Hapus Promo" variant="red" @click="openDelete(row)">
                                <Trash2 class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <AppModal :open="openCreateModal" title="Tambah Promo" max-width="max-w-3xl" @close="openCreateModal = false">
            <div class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Kode</label>
                        <input v-model="createForm.code" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm uppercase outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100"
                            placeholder="HEMAT10" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Nama Promo</label>
                        <input v-model="createForm.name" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Deskripsi</label>
                    <textarea v-model="createForm.description" rows="4"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Tipe</label>
                        <select v-model="createForm.type"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100">
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Nilai</label>
                        <input v-model="createForm.value" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Min. Rental</label>
                        <input v-model="createForm.min_rental" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Max. Diskon</label>
                        <input v-model="createForm.max_discount" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Usage Limit</label>
                        <input v-model="createForm.usage_limit" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Limit / User</label>
                        <input v-model="createForm.limit_per_user" type="number" min="1"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Valid From</label>
                        <input v-model="createForm.valid_from" type="datetime-local"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Valid Until</label>
                        <input v-model="createForm.valid_until" type="datetime-local"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                    <input v-model="createForm.is_active" type="checkbox"
                        class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                    Promo aktif
                </label>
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

        <AppModal :open="openEditModal" title="Edit Promo" max-width="max-w-3xl" @close="openEditModal = false">
            <div class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Kode</label>
                        <input v-model="editForm.code" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm uppercase outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Nama Promo</label>
                        <input v-model="editForm.name" type="text"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-900">Deskripsi</label>
                    <textarea v-model="editForm.description" rows="4"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Tipe</label>
                        <select v-model="editForm.type"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100">
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Nilai</label>
                        <input v-model="editForm.value" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Min. Rental</label>
                        <input v-model="editForm.min_rental" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Max. Diskon</label>
                        <input v-model="editForm.max_discount" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Usage Limit</label>
                        <input v-model="editForm.usage_limit" type="number" min="0"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Limit / User</label>
                        <input v-model="editForm.limit_per_user" type="number" min="1"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Valid From</label>
                        <input v-model="editForm.valid_from" type="datetime-local"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-900">Valid Until</label>
                        <input v-model="editForm.valid_until" type="datetime-local"
                            class="h-11 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100" />
                    </div>
                </div>

                <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                    <input v-model="editForm.is_active" type="checkbox"
                        class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                    Promo aktif
                </label>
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

        <ConfirmModal :open="openDeleteModal" title="Hapus Promo" message="Yakin ingin menghapus promo ini?"
            confirm-text="Ya, Hapus" :loading="actionLoading" variant="danger" @close="openDeleteModal = false"
            @confirm="destroyPromo" />
    </AdminLayout>
</template>