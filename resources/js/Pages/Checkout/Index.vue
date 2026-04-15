<script setup>
import { Head, Link } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
</script>

<template>

    <Head title="Checkout" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Checkout</p>
                <h1 class="user-page-title">Konfirmasi pesanan kamu</h1>
                <p class="user-page-desc">
                    Proses checkout utama dikirim dari halaman keranjang agar promo dan catatan ikut terbawa ke backend.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
                <div class="rounded-3xl border border-surface-200 bg-white p-6 shadow-soft">
                    <h2 class="text-lg font-bold text-surface-900">Checkout dari Keranjang</h2>

                    <p class="mt-3 text-sm leading-7 text-surface-600">
                        Untuk alur saat ini, checkout diproses melalui tombol dari halaman keranjang.
                        Dengan begitu, item, kode promo, dan catatan tambahan tetap tersimpan dan dikirim
                        dengan benar ke backend.
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                            <p class="text-xs text-surface-500">Sumber Checkout</p>
                            <p class="mt-1 text-sm font-semibold text-surface-900">Halaman Keranjang</p>
                        </div>

                        <div class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                            <p class="text-xs text-surface-500">Data yang Dibawa</p>
                            <p class="mt-1 text-sm font-semibold text-surface-900">Item, promo, dan catatan</p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-3xl border border-primary-100 bg-primary-50 p-4">
                        <p class="text-sm leading-7 text-surface-700">
                            Pastikan semua item dan tanggal rental sudah sesuai sebelum melanjutkan ke pembayaran.
                        </p>
                    </div>
                </div>

                <aside class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft">
                    <h2 class="text-lg font-bold text-surface-900">Aksi</h2>

                    <div class="mt-5 grid gap-3">
                        <Link :href="route('cart.index')" class="user-btn-primary h-11 w-full">
                            Kembali ke Keranjang
                        </Link>

                        <Link :href="route('catalog.index')" class="user-btn-secondary h-11 w-full">
                            Tambah Produk Lagi
                        </Link>
                    </div>
                </aside>
            </div>
        </section>
    </DefaultLayout>
</template>