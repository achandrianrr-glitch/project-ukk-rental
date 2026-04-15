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
import AppModal from '@/Components/ui/AppModal.vue'
import {
    History,
    CalendarDays,
    ShieldCheck,
    Fingerprint,
    Eye,
    Filter,
} from 'lucide-vue-next'

const props = defineProps({
    activityLogs: {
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
            today: 0,
            admins: 0,
            unique_actions: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const action = ref(props.filters.action || '')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')

const rows = computed(() => props.activityLogs?.data || [])
const paginationLinks = computed(() => props.activityLogs?.links || [])

const selectedLog = ref(null)
const openDetailModal = ref(false)

const statCards = computed(() => [
    {
        label: 'Total Log',
        value: props.stats.total,
        icon: History,
        variant: 'emerald',
    },
    {
        label: 'Hari Ini',
        value: props.stats.today,
        icon: CalendarDays,
        variant: 'blue',
    },
    {
        label: 'Admin Aktif',
        value: props.stats.admins,
        icon: ShieldCheck,
        variant: 'amber',
    },
    {
        label: 'Unique Actions',
        value: props.stats.unique_actions,
        icon: Fingerprint,
        variant: 'red',
    },
])

const columns = [
    { key: 'actor', label: 'User' },
    { key: 'action', label: 'Aksi' },
    { key: 'subject', label: 'Subject' },
    { key: 'description', label: 'Deskripsi' },
    { key: 'ip_address', label: 'IP' },
    { key: 'created_at_label', label: 'Tanggal' },
    { key: 'actions', label: 'Detail' },
]

const applyFilters = () => {
    router.get(
        route('admin.activity-logs.index'),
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

const openDetail = (log) => {
    selectedLog.value = log
    openDetailModal.value = true
}

const prettyJson = (value) => {
    if (!value) return '-'

    try {
        const parsed = typeof value === 'string' ? JSON.parse(value) : value
        return JSON.stringify(parsed, null, 2)
    } catch (error) {
        return typeof value === 'string' ? value : JSON.stringify(value, null, 2)
    }
}
</script>

<template>
    <AdminLayout title="Activity Logs"
        subtitle="Audit trail semua aksi penting admin dengan tampilan lebih bersih dan compact.">
        <div class="space-y-6">
            <AdminPageHeader title="Kelola Activity Logs"
                subtitle="Filter jejak aktivitas admin, cari aksi tertentu, dan buka detail perubahan data." />

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari user, subject, atau deskripsi..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <div class="grid gap-4 xl:grid-cols-[220px_1fr_1fr]">
                        <input v-model="action" type="text"
                            class="h-11 rounded-2xl border border-slate-200 px-4 text-sm outline-none transition focus:border-emerald-300 focus:ring-2 focus:ring-emerald-100"
                            placeholder="Action" />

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
                <DataTable :columns="columns" :rows="rows" empty-title="Belum ada activity log"
                    empty-description="Audit trail admin akan tampil di halaman ini.">
                    <template #cell-actor="{ row }">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ row.user_name || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ row.user_email || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-action="{ value }">
                        <AppBadge variant="primary">
                            {{ value || '-' }}
                        </AppBadge>
                    </template>

                    <template #cell-subject="{ row }">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ row.subject_type || '-' }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">ID: {{ row.subject_id || '-' }}</p>
                        </div>
                    </template>

                    <template #cell-description="{ row }">
                        <p class="line-clamp-2 max-w-[320px] text-sm text-slate-700">
                            {{ row.description || '-' }}
                        </p>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex flex-wrap gap-2">
                            <AdminIconButton title="Lihat Detail" variant="default" @click="openDetail(row)">
                                <Eye class="h-4 w-4" />
                            </AdminIconButton>
                        </div>
                    </template>
                </DataTable>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <AppModal :open="openDetailModal" title="Detail Activity Log" max-width="max-w-4xl"
            @close="openDetailModal = false">
            <div v-if="selectedLog" class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">User</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ selectedLog.user_name || '-' }}</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Action</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ selectedLog.action || '-' }}</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">IP Address</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ selectedLog.ip_address || '-' }}</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">User Agent</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ selectedLog.user_agent || '-' }}</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Description</p>
                    <p class="mt-1 text-sm leading-7 text-slate-700">{{ selectedLog.description || '-' }}</p>
                </div>

                <div class="grid gap-5 xl:grid-cols-2">
                    <div>
                        <p class="mb-2 text-sm font-semibold text-slate-900">Old Values</p>
                        <pre class="max-h-[320px] overflow-auto rounded-2xl bg-slate-950 p-4 text-xs text-emerald-200">{{
                            prettyJson(selectedLog.old_values) }}</pre>
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-semibold text-slate-900">New Values</p>
                        <pre class="max-h-[320px] overflow-auto rounded-2xl bg-slate-950 p-4 text-xs text-sky-200">{{
                            prettyJson(selectedLog.new_values) }}</pre>
                    </div>
                </div>
            </div>
        </AppModal>
    </AdminLayout>
</template>