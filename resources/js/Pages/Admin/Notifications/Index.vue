<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AdminStatCard from '@/Components/admin/AdminStatCard.vue'
import AdminTableToolbar from '@/Components/admin/AdminTableToolbar.vue'
import AppBadge from '@/Components/ui/AppBadge.vue'
import AppPagination from '@/Components/ui/AppPagination.vue'
import AdminIconButton from '@/Components/admin/AdminIconButton.vue'
import ConfirmModal from '@/Components/ui/ConfirmModal.vue'
import {
    Bell,
    CheckCheck,
    MailOpen,
    Trash2,
    Eye,
} from 'lucide-vue-next'

const props = defineProps({
    notifications: {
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
            unread: 0,
            read: 0,
        }),
    },
})

const search = ref(props.filters.search || '')
const unreadOnly = ref(!!props.filters.unread_only)

const selectedNotification = ref(null)
const openDeleteModal = ref(false)
const openMarkAllModal = ref(false)
const actionLoading = ref(false)

const rows = computed(() => props.notifications?.data || [])
const paginationLinks = computed(() => props.notifications?.links || [])

const statCards = computed(() => [
    {
        label: 'Total',
        value: props.stats.total,
        icon: Bell,
        variant: 'emerald',
    },
    {
        label: 'Unread',
        value: props.stats.unread,
        icon: MailOpen,
        variant: 'amber',
    },
    {
        label: 'Read',
        value: props.stats.read,
        icon: CheckCheck,
        variant: 'blue',
    },
])

const applyFilters = () => {
    router.get(
        route('admin.notifications.index'),
        {
            search: search.value,
            unread_only: unreadOnly.value ? 1 : '',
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
    unreadOnly.value = false
    applyFilters()
}

const markRead = (notification) => {
    router.post(
        route('admin.notifications.mark-read', notification.id),
        {},
        {
            preserveScroll: true,
        }
    )
}

const markAllRead = () => {
    actionLoading.value = true

    router.post(
        route('admin.notifications.mark-all-read'),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openMarkAllModal.value = false
            },
        }
    )
}

const openDelete = (notification) => {
    selectedNotification.value = notification
    openDeleteModal.value = true
}

const destroyNotification = () => {
    if (!selectedNotification.value) return

    actionLoading.value = true

    router.delete(route('admin.notifications.destroy', selectedNotification.value.id), {
        preserveScroll: true,
        onFinish: () => {
            actionLoading.value = false
            openDeleteModal.value = false
            selectedNotification.value = null
        },
    })
}

const formatDateTime = (value) => {
    if (!value) return '-'
    return new Date(value).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}
</script>

<template>
    <AdminLayout title="Notifications"
        subtitle="Pantau notifikasi admin dan kelola status baca dengan tampilan lebih rapi.">
        <div class="space-y-6">
            <AdminPageHeader title="Kelola Notifications"
                subtitle="Filter notifikasi, tandai sudah dibaca, atau hapus notifikasi yang tidak diperlukan.">
                <template #actions>
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-2xl bg-emerald-600 px-4 text-sm font-semibold text-white transition hover:bg-emerald-700"
                        @click="openMarkAllModal = true">
                        <CheckCheck class="h-4 w-4" />
                        Mark All
                    </button>
                </template>
            </AdminPageHeader>

            <section class="grid gap-4 sm:grid-cols-3">
                <AdminStatCard v-for="card in statCards" :key="card.label" :label="card.label" :value="card.value"
                    :icon="card.icon" :variant="card.variant" />
            </section>

            <AdminTableToolbar v-model:search="search" search-placeholder="Cari title atau message notifikasi..."
                @apply="applyFilters" @reset="resetFilters">
                <template #filters>
                    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <input v-model="unreadOnly" type="checkbox"
                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                            @change="applyFilters" />
                        Unread saja
                    </label>
                </template>
            </AdminTableToolbar>

            <section class="space-y-4">
                <div v-if="rows.length > 0" class="space-y-3">
                    <div v-for="item in rows" :key="item.id" class="rounded-3xl border p-4 shadow-sm transition" :class="item.is_read
                        ? 'border-slate-200 bg-white'
                        : 'border-emerald-200 bg-emerald-50/70'">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-emerald-700 shadow-sm">
                                        <Bell class="h-4 w-4" />
                                    </div>

                                    <p class="text-sm font-bold text-slate-900">{{ item.title || '-' }}</p>

                                    <AppBadge :variant="item.is_read ? 'success' : 'warning'">
                                        {{ item.is_read ? 'Read' : 'Unread' }}
                                    </AppBadge>
                                </div>

                                <p class="mt-3 text-sm leading-7 text-slate-600">
                                    {{ item.message || '-' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                    <span>{{ formatDateTime(item.created_at) }}</span>
                                    <span v-if="item.type">Type: {{ item.type }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <AdminIconButton v-if="!item.is_read" title="Mark Read" variant="primary"
                                    @click="markRead(item)">
                                    <Eye class="h-4 w-4" />
                                </AdminIconButton>

                                <AdminIconButton title="Hapus Notifikasi" variant="red" @click="openDelete(item)">
                                    <Trash2 class="h-4 w-4" />
                                </AdminIconButton>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else
                    class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Tidak ada notifikasi</h3>
                    <p class="mt-2 text-sm text-slate-500">Notifikasi admin baru akan muncul di sini.</p>
                </div>

                <AppPagination :links="paginationLinks" />
            </section>
        </div>

        <ConfirmModal :open="openMarkAllModal" title="Mark All Read"
            message="Yakin ingin menandai semua notifikasi sebagai sudah dibaca?" confirm-text="Ya, Mark All"
            :loading="actionLoading" variant="primary" @close="openMarkAllModal = false" @confirm="markAllRead" />

        <ConfirmModal :open="openDeleteModal" title="Hapus Notifikasi" message="Yakin ingin menghapus notifikasi ini?"
            confirm-text="Ya, Hapus" :loading="actionLoading" variant="danger" @close="openDeleteModal = false"
            @confirm="destroyNotification" />
    </AdminLayout>
</template>