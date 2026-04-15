<script setup>
import { Head, Link } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import { Search, CalendarDays, CreditCard, PackageCheck } from 'lucide-vue-next'

const steps = [
    {
        title: 'Pilih Produk atau Paket',
        description: 'Jelajahi katalog lalu pilih alat hiking atau paket bundling yang kamu butuhkan.',
        icon: Search,
    },
    {
        title: 'Tentukan Tanggal Rental',
        description: 'Masukkan tanggal mulai dan selesai untuk menghitung estimasi biaya sewa.',
        icon: CalendarDays,
    },
    {
        title: 'Lanjut ke Pembayaran',
        description: 'Checkout pesanan lalu selesaikan pembayaran dengan metode yang tersedia di Midtrans.',
        icon: CreditCard,
    },
    {
        title: 'Ambil dan Gunakan Alat',
        description: 'Datang ke toko, lakukan verifikasi, lalu alat siap dipakai untuk perjalananmu.',
        icon: PackageCheck,
    },
]
</script>

<template>

    <Head title="Cara Sewa" />

    <DefaultLayout>
        <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-10 text-center">
                <p class="user-heading-kicker">Cara Sewa</p>
                <h1 class="user-page-title">Alur rental dalam 4 langkah</h1>
                <p class="user-page-desc mx-auto max-w-2xl">
                    Proses dibuat sederhana agar kamu bisa fokus ke persiapan trip, bukan ribet urusan sewa.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div v-for="(step, index) in steps" :key="step.title"
                    class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary-50 text-primary-600">
                        <component :is="step.icon" class="h-5 w-5" />
                    </div>

                    <div class="mt-5">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-primary-600">
                            Langkah {{ index + 1 }}
                        </p>

                        <h2 class="mt-2 text-lg font-bold text-surface-900">
                            {{ step.title }}
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-surface-600">
                            {{ step.description }}
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="mt-10 rounded-3xl bg-[linear-gradient(90deg,_#0c3653_0%,_#0d5f88_45%,_#178ca8_100%)] px-6 py-8 text-white shadow-card">
                <h2 class="text-2xl font-bold">Siap mulai rental?</h2>
                <p class="mt-2 text-sm leading-7 text-white/82">
                    Lihat katalog produk dan pilih alat yang paling cocok untuk kebutuhan pendakian kamu.
                </p>

                <Link :href="route('catalog.index')"
                    class="mt-5 inline-flex h-10 items-center rounded-2xl bg-white px-5 text-sm font-semibold text-primary-700 transition hover:bg-cyan-50">
                    Lihat Katalog
                </Link>
            </div>
        </section>
    </DefaultLayout>
</template>