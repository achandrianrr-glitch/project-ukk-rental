<script setup>
import { Head } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'

const props = defineProps({
    notifications: {
        type: Array,
        default: () => [],
    },
})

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

    <Head title="Notifikasi" />

    <DefaultLayout>
        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Notifikasi</p>
                <h1 class="user-page-title">Semua update untuk akun kamu</h1>
                <p class="user-page-desc">
                    Lihat pembaruan status rental, pembayaran, dan informasi penting lainnya di satu tempat.
                </p>
            </div>

            <div v-if="notifications.length > 0" class="space-y-4">
                <div v-for="item in notifications" :key="item.id" class="rounded-3xl border p-5 shadow-soft transition"
                    :class="item.is_read
                        ? 'border-surface-200 bg-white'
                        : 'border-primary-200 bg-primary-50'">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-surface-900">
                                    {{ item.title }}
                                </p>

                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold" :class="item.is_read
                                    ? 'bg-surface-100 text-surface-700'
                                    : 'bg-primary-100 text-primary-700'">
                                    {{ item.is_read ? 'Sudah Dibaca' : 'Baru' }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm leading-7 text-surface-600">
                                {{ item.message }}
                            </p>
                        </div>

                        <div class="shrink-0 text-xs text-surface-500">
                            {{ formatDateTime(item.created_at) }}
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="user-empty-state">
                <h2 class="text-xl font-bold text-surface-900">Tidak ada notifikasi</h2>
                <p class="mt-2 text-sm text-surface-500">
                    Notifikasi baru akan muncul di halaman ini.
                </p>
            </div>
        </section>
    </DefaultLayout>
</template>