<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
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
    Users,
    CheckCircle2,
    XCircle,
    ShieldCheck,
    Power,
    Filter,
} from 'lucide-vue-next'

const props = defineProps({
    users: {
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
            admins: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const role = ref(props.filters.role || '')
const activeOnly = ref(props.filters.active_only || '')

const selectedUser = ref(null)
const openToggleModal = ref(false)
const actionLoading = ref(false)

const rows = computed(() => props.users?.data || [])
const paginationLinks = computed(() => props.users?.links || [])

const statCards = computed(() => [
    {
        label: 'Total User',
        value: props.stats.total,
        icon: Users,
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
        label: 'Admin',
        value: props.stats.admins,
        icon: ShieldCheck,
        variant: 'amber',
    },
])

const columns = [
    { key: 'user', label: 'User' },
    { key: 'role', label: 'Role' },
    { key: 'verified', label: 'Verified' },
    { key: 'active', label: 'Status' },
    { key: 'joined_at_label', label: 'Bergabung' },
    { key: 'actions', label: 'Aksi' },
]

const applyFilters = () => {
    router.get(
        route('admin.users.index'),
        {
            search: search.value,
            role: role.value,
            active_only: activeOnly.value,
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
    role.value = ''
    activeOnly.value = ''
    applyFilters()
}

const openToggle = (user) => {
    selectedUser.value = user
    openToggleModal.value = true
}

const toggleActive = () => {
    if (!selectedUser.value) return

    actionLoading.value = true

    router.post(
        route('admin.users.toggle-active', selectedUser.value.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openToggleModal.value = false
                selectedUser.value = null
            },
        }
    )
}

const activeVariant = (value) => (value ? 'success' : 'danger')
</script>

<template>
    <AdminLayout title="Users"
        subtitle="Pantau akun user dan admin, lalu aktif/nonaktifkan akun dengan tampilan ringkas.">
        <div class="space-y-6">
            <AdminPageHeader title="Kelola Users"
                subtitle="Cari user, filter role, dan aktif/nonaktifkan akun bila diperlukan." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari nama, email, atau telepon..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-4 lg:grid-cols-2">
                        <select v-model="role"
                            class="h-11 rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100"
                            @change="applyFilters">
                            <option value="">Semua role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>

                        <select v-model="activeOnly"
                            class="h-11 rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100"
                            @change="applyFilters">
                            <option value="">Semua status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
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
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada pengguna"
                    empty-description="Data user dan admin akan tampil di halaman ini.">
                    <template #cell-user="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.name || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.email || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.phone || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-role="{ row }">
                        <AppBadge :variant="row.role === 'admin' ? 'primary' : 'default'">
                            {{ row.role || '-' }}
                        </AppBadge>
                    </template>

                    <template #cell-verified="{ row }">
                        <AppBadge :variant="row.email_verified_at ? 'success' : 'warning'">
                            {{ row.email_verified_at ? 'Verified' : 'Unverified' }}
                        </AppBadge>
                    </template>

                    <template #cell-active="{ row }">
                        <AppBadge :variant="activeVariant(row.is_active)">
                            {{ row.is_active ? 'Aktif' : 'Nonaktif' }}
                        </AppBadge>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <AdminIconButton :title="row.is_active ? 'Nonaktifkan User' : 'Aktifkan User'"
                                :variant="row.is_active ? 'red' : 'primary'" @click="openToggle(row)">
                                <Power class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <ConfirmModal :open="openToggleModal" :title="selectedUser?.is_active ? 'Nonaktifkan User' : 'Aktifkan User'"
            :message="selectedUser?.is_active
                ? 'Yakin ingin menonaktifkan user ini? User tidak akan bisa login.'
                : 'Yakin ingin mengaktifkan user ini kembali?'"
            :confirm-text="selectedUser?.is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'" :loading="actionLoading"
            :variant="selectedUser?.is_active ? 'danger' : 'primary'" @close="openToggleModal = false"
            @confirm="toggleActive" />
    </AdminLayout>
</template>