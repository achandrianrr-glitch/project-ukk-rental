<script setup>
import { Head, Link } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'

const props = defineProps({
    packages: {
        type: Object,
        required: true,
    },
})

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}
</script>

<template>

    <Head title="Paket" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Paket Bundling</p>
                <h1 class="user-page-title">Pilih paket rental yang lebih praktis</h1>
                <p class="user-page-desc">
                    Paket bundling cocok untuk pemula maupun trip grup kecil.
                </p>
            </div>

            <div v-if="packages.data?.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <div v-for="pkg in packages.data" :key="pkg.id"
                    class="overflow-hidden rounded-3xl border border-surface-200 bg-white shadow-soft transition hover:-translate-y-0.5 hover:shadow-card">
                    <img v-if="pkg.image_path" :src="`/storage/${pkg.image_path}`" :alt="pkg.name"
                        class="aspect-[4/3] w-full object-cover" />

                    <div v-else
                        class="flex aspect-[4/3] w-full items-center justify-center bg-surface-100 text-sm font-medium text-surface-400">
                        Gambar paket belum tersedia
                    </div>

                    <div class="space-y-4 p-5">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary-600">
                                Paket Rental
                            </p>

                            <h3 class="mt-1 text-lg font-bold text-surface-900">
                                {{ pkg.name }}
                            </h3>

                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-surface-600">
                                {{ pkg.description || 'Paket bundling untuk kebutuhan hiking dan camping.' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-primary-100 bg-primary-50 p-4">
                            <p class="text-xs text-surface-500">Harga mulai</p>
                            <p class="mt-1 text-xl font-extrabold text-primary-700">
                                {{ formatCurrency(pkg.price_per_day) }}
                            </p>
                            <p class="text-xs text-surface-500">/ hari</p>
                        </div>

                        <Link :href="route('packages.show', pkg.slug)"
                            class="inline-flex h-10 items-center rounded-2xl bg-primary-600 px-4 text-sm font-semibold text-white transition hover:bg-primary-700">
                            Lihat Paket
                        </Link>
                    </div>
                </div>
            </div>

            <div v-else class="user-empty-state">
                <h3 class="text-lg font-bold text-surface-900">Belum ada paket tersedia</h3>
                <p class="mt-2 text-sm text-surface-500">
                    Paket aktif akan tampil di halaman ini saat sudah tersedia.
                </p>
            </div>
        </section>
    </DefaultLayout>
</template>