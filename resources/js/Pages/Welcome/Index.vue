<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import ProductCard from '@/Components/product/ProductCard.vue'
import { Tent, Backpack, Flame, ShieldCheck } from 'lucide-vue-next'

const props = defineProps({
    banners: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
    featuredProducts: {
        type: Array,
        default: () => [],
    },
    packages: {
        type: Array,
        default: () => [],
    },
    promos: {
        type: Array,
        default: () => [],
    },
    faqs: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const appName = computed(() => page.props.settings?.public?.app_name || 'Hiko')

const stats = [
    { label: 'Produk Tersedia', value: '100+', icon: Tent },
    { label: 'Rental Selesai', value: '500+', icon: Backpack },
    { label: 'Pelanggan Puas', value: '98%', icon: ShieldCheck },
    { label: 'Tahun Pengalaman', value: '5+', icon: Flame },
]
</script>

<template>

    <Head title="Home" />

    <DefaultLayout>
        <section class="relative overflow-hidden text-white">
            <div
                class="absolute inset-0 bg-[linear-gradient(90deg,_rgba(3,22,50,0.98)_0%,_rgba(6,49,74,0.96)_35%,_rgba(10,74,97,0.94)_68%,_rgba(14,116,129,0.92)_100%)]" />
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.12),_transparent_28%)]" />
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.10),_transparent_30%)]" />
            <div class="absolute inset-0 opacity-[0.05]">
                <div
                    class="h-full w-full bg-[linear-gradient(rgba(255,255,255,0.8)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.8)_1px,transparent_1px)] bg-[size:26px_26px]" />
            </div>

            <div
                class="relative mx-auto grid min-h-[520px] max-w-7xl items-center gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-16">
                <div class="max-w-2xl">
                    <div
                        class="inline-flex rounded-full border border-white/10 bg-white/10 px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.2em] text-cyan-100 backdrop-blur">
                        {{ appName }} Outdoor Rental
                    </div>

                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.08] sm:text-5xl lg:text-[56px]">
                        Rental Hiking
                        <span class="block text-cyan-300">Lebih Rapi</span>
                        <span class="block">Lebih Praktis</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-7 text-white/82 sm:text-[15px]">
                        Sewa alat hiking dan outdoor dengan pengalaman yang lebih cepat, rapi, dan nyaman.
                        Cari produk, tentukan tanggal, bayar aman, lalu ambil di toko.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link :href="route('catalog.index')"
                            class="inline-flex h-11 items-center rounded-2xl bg-white px-5 text-sm font-semibold text-primary-700 transition hover:bg-cyan-50">
                            Lihat Katalog
                        </Link>

                        <Link :href="route('how-to-rent.index')"
                            class="inline-flex h-11 items-center rounded-2xl border border-white/20 bg-white/5 px-5 text-sm font-semibold text-white transition hover:bg-white/10">
                            Cara Sewa
                        </Link>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div
                        class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm transition hover:bg-white/[0.12]">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-cyan-100/75">
                            Cepat
                        </p>
                        <p class="mt-2 text-lg font-bold">Checkout Mudah</p>
                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Pilih alat, tentukan tanggal, lalu lanjut ke pembayaran aman.
                        </p>
                    </div>

                    <div
                        class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm transition hover:bg-white/[0.12]">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-cyan-100/75">
                            Aman
                        </p>
                        <p class="mt-2 text-lg font-bold">Stok Lebih Jelas</p>
                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Informasi stok dan status sewa ditampilkan lebih rapi.
                        </p>
                    </div>

                    <div
                        class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm transition hover:bg-white/[0.12]">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-cyan-100/75">
                            Praktis
                        </p>
                        <p class="mt-2 text-lg font-bold">Wishlist &amp; Reorder</p>
                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Simpan favorit dan sewa ulang alat yang pernah dipakai.
                        </p>
                    </div>

                    <div
                        class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm transition hover:bg-white/[0.12]">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-cyan-100/75">
                            Support
                        </p>
                        <p class="mt-2 text-lg font-bold">Bantuan Cepat</p>
                        <p class="mt-2 text-sm leading-6 text-white/80">
                            Hubungi admin langsung lewat WhatsApp kapan pun dibutuhkan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-[linear-gradient(90deg,_#0d5f88_0%,_#0f6f9d_40%,_#178ca8_100%)] py-10 text-white">
            <div class="mx-auto grid max-w-7xl gap-4 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
                <div v-for="item in stats" :key="item.label"
                    class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                    <component :is="item.icon" class="h-5 w-5 text-cyan-100" />
                    <p class="mt-3 text-3xl font-extrabold">{{ item.value }}</p>
                    <p class="mt-1 text-sm text-white/80">{{ item.label }}</p>
                </div>
            </div>
        </section>

        <section class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-7 flex items-end justify-between gap-4">
                    <div>
                        <p class="user-heading-kicker">Kategori Populer</p>
                        <h2 class="mt-1 text-2xl font-bold text-surface-900">Temukan alat sesuai kebutuhan</h2>
                    </div>

                    <Link :href="route('catalog.index')"
                        class="text-sm font-semibold text-primary-600 transition hover:text-primary-700">
                        Lihat katalog
                    </Link>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Link v-for="category in categories" :key="category.id"
                        :href="route('catalog.index', { category: category.slug })"
                        class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft transition hover:-translate-y-0.5 hover:shadow-card">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary-50 text-lg text-primary-700">
                            {{ category.icon || '🎒' }}
                        </div>

                        <h3 class="mt-4 text-base font-bold text-surface-900">{{ category.name }}</h3>
                        <p class="mt-1 text-sm text-surface-500">
                            {{ category.products_count || 0 }} produk
                        </p>
                    </Link>
                </div>
            </div>
        </section>

        <section class="bg-white py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-7 flex items-end justify-between gap-4">
                    <div>
                        <p class="user-heading-kicker">Produk Unggulan</p>
                        <h2 class="mt-1 text-2xl font-bold text-surface-900">Pilihan favorit pelanggan</h2>
                    </div>

                    <Link :href="route('catalog.index')"
                        class="text-sm font-semibold text-primary-600 transition hover:text-primary-700">
                        Lihat semua
                    </Link>
                </div>

                <div v-if="featuredProducts.length > 0" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <ProductCard v-for="product in featuredProducts" :key="product.id" :product="product" />
                </div>

                <div v-else class="user-empty-state">
                    <h3 class="text-lg font-bold text-surface-900">Belum ada produk unggulan</h3>
                    <p class="mt-2 text-sm text-surface-500">
                        Produk unggulan akan tampil di halaman ini saat sudah tersedia.
                    </p>
                </div>
            </div>
        </section>

        <section class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="rounded-3xl border border-surface-200 bg-white p-6 shadow-soft">
                        <p class="user-heading-kicker">Cara Sewa</p>
                        <h2 class="mt-1 text-2xl font-bold text-surface-900">Empat langkah sederhana</h2>

                        <div class="mt-6 space-y-3.5">
                            <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                                <p class="text-sm font-bold text-surface-900">1. Pilih Produk</p>
                                <p class="mt-1 text-sm leading-6 text-surface-600">
                                    Cari alat yang kamu butuhkan dari katalog.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                                <p class="text-sm font-bold text-surface-900">2. Tentukan Tanggal</p>
                                <p class="mt-1 text-sm leading-6 text-surface-600">
                                    Isi tanggal mulai dan selesai rental.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                                <p class="text-sm font-bold text-surface-900">3. Bayar Online</p>
                                <p class="mt-1 text-sm leading-6 text-surface-600">
                                    Selesaikan pembayaran lewat Midtrans.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-surface-200 bg-surface-50 p-4">
                                <p class="text-sm font-bold text-surface-900">4. Ambil di Toko</p>
                                <p class="mt-1 text-sm leading-6 text-surface-600">
                                    Datang ke toko dan alat siap dipakai.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="overflow-hidden rounded-3xl border border-white/10 bg-[linear-gradient(180deg,_#0c3653_0%,_#0d5f88_100%)] p-6 text-white shadow-card">
                        <p class="text-sm font-semibold text-cyan-200">FAQ Singkat</p>
                        <h2 class="mt-1 text-2xl font-bold">Pertanyaan yang sering ditanyakan</h2>

                        <div v-if="faqs.length > 0" class="mt-6 space-y-3">
                            <div v-for="faq in faqs" :key="faq.id"
                                class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                                <p class="text-sm font-semibold text-white">{{ faq.question }}</p>
                                <p class="mt-1 text-sm leading-6 text-white/80">{{ faq.answer }}</p>
                            </div>
                        </div>

                        <div v-else
                            class="mt-6 rounded-2xl border border-white/10 bg-white/10 p-4 text-sm text-white/75">
                            FAQ singkat akan tampil di sini saat data tersedia.
                        </div>

                        <Link :href="route('faq.index')"
                            class="mt-5 inline-flex h-10 items-center rounded-2xl bg-white px-4 text-sm font-semibold text-primary-700 transition hover:bg-cyan-50">
                            Lihat semua FAQ
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </DefaultLayout>
</template>