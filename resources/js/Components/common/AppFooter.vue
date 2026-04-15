<script setup>
import { computed, ref } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import { Phone, Mail, MapPin, Instagram, Facebook, Music2 } from 'lucide-vue-next'

const page = usePage()
const logoError = ref(false)

const settings = computed(() => page.props.settings?.public || {})

const brandName = computed(() => settings.value.app_name || 'Hiko')
const brandTagline = computed(() => settings.value.app_tagline || 'Rental Hiking & Outdoor')
const brandLogo = '/images/brand/hiko-logo.jpeg'

const mapLink = computed(() => {
    const lat = settings.value.store_lat
    const lng = settings.value.store_lng
    if (!lat || !lng) return '#'
    return `https://maps.google.com/?q=${lat},${lng}`
})

const osmEmbed = computed(() => {
    const lat = settings.value.store_lat
    const lng = settings.value.store_lng
    if (!lat || !lng) return ''
    return `https://www.openstreetmap.org/export/embed.html?bbox=${lng}%2C${lat}%2C${lng}%2C${lat}&layer=mapnik&marker=${lat}%2C${lng}`
})

const socialLinks = computed(() => [
    {
        label: 'Instagram',
        href: settings.value.instagram_url || '',
        icon: Instagram,
    },
    {
        label: 'Facebook',
        href: settings.value.facebook_url || '',
        icon: Facebook,
    },
    {
        label: 'TikTok',
        href: settings.value.tiktok_url || '',
        icon: Music2,
    },
].filter(item => item.href))
</script>

<template>
    <footer class="relative mt-16 overflow-hidden border-t border-white/10 bg-[#071f36] text-white">
        <div class="pointer-events-none absolute inset-0">
            <div
                class="absolute inset-0 bg-[linear-gradient(90deg,_rgba(3,22,50,0.98)_0%,_rgba(6,49,74,0.96)_38%,_rgba(10,74,97,0.94)_72%,_rgba(14,116,129,0.92)_100%)]" />
            <div class="absolute inset-0 opacity-[0.06]">
                <div
                    class="h-full w-full bg-[linear-gradient(rgba(255,255,255,0.8)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.8)_1px,transparent_1px)] bg-[size:24px_24px]" />
            </div>
            <div class="absolute -left-12 top-8 h-48 w-48 rounded-full bg-cyan-400/10 blur-3xl" />
            <div class="absolute bottom-0 right-0 h-56 w-56 rounded-full bg-emerald-300/8 blur-3xl" />
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 xl:grid-cols-[1.05fr_0.7fr_0.8fr_1fr]">
                <div>
                    <Link :href="route('home')" class="inline-flex items-center gap-3">
                        <div
                            class="flex h-14 min-w-[60px] items-center justify-center overflow-hidden rounded-[18px] border border-white/10 bg-white/10 px-2 shadow-lg backdrop-blur">
                            <img v-if="!logoError" :src="brandLogo" :alt="brandName" class="h-12 w-auto object-contain"
                                @error="logoError = true" />

                            <div v-else
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-600 text-lg font-bold text-white">
                                H
                            </div>
                        </div>

                        <div class="min-w-0">
                            <p class="brand-wordmark-light text-[34px] font-bold tracking-[-0.08em]">
                                Hiko
                            </p>
                            <p class="text-xs text-white/60">
                                {{ brandTagline }}
                            </p>
                        </div>
                    </Link>

                    <p class="mt-5 max-w-md text-sm leading-7 text-white/72">
                        Solusi rental alat hiking dan outdoor yang lebih rapi, aman, dan praktis
                        untuk pendaki pemula, solo traveler, sampai tim komunitas.
                    </p>

                    <div v-if="socialLinks.length > 0" class="mt-5 flex flex-wrap items-center gap-2">
                        <a v-for="item in socialLinks" :key="item.label" :href="item.href" target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/8 text-white/80 transition hover:bg-white/14 hover:text-white"
                            :aria-label="item.label">
                            <component :is="item.icon" class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.16em] text-cyan-200/90">
                        Navigasi
                    </h3>

                    <div class="mt-4 grid gap-3 text-sm text-white/72">
                        <Link :href="route('home')" class="transition hover:text-cyan-200">Home</Link>
                        <Link :href="route('catalog.index')" class="transition hover:text-cyan-200">Produk</Link>
                        <Link :href="route('packages.index')" class="transition hover:text-cyan-200">Paket</Link>
                        <Link :href="route('promos.index')" class="transition hover:text-cyan-200">Promo</Link>
                        <Link :href="route('how-to-rent.index')" class="transition hover:text-cyan-200">Cara Sewa</Link>
                        <Link :href="route('faq.index')" class="transition hover:text-cyan-200">FAQ</Link>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.16em] text-cyan-200/90">
                        Kontak
                    </h3>

                    <div class="mt-4 space-y-3 text-sm text-white/72">
                        <div class="flex items-start gap-3">
                            <Phone class="mt-0.5 h-4 w-4 text-cyan-300" />
                            <span>{{ settings.store_phone || '-' }}</span>
                        </div>

                        <div class="flex items-start gap-3">
                            <Mail class="mt-0.5 h-4 w-4 text-cyan-300" />
                            <span>{{ settings.store_email || '-' }}</span>
                        </div>

                        <div class="flex items-start gap-3">
                            <MapPin class="mt-0.5 h-4 w-4 text-cyan-300" />
                            <span class="leading-6">{{ settings.store_address || '-' }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.16em] text-cyan-200/90">
                        Lokasi Toko
                    </h3>

                    <div class="mt-4 overflow-hidden rounded-3xl border border-white/10 bg-white/6 shadow-lg">
                        <iframe v-if="osmEmbed" :src="osmEmbed" class="h-52 w-full" loading="lazy" />

                        <div v-else
                            class="flex h-52 items-center justify-center bg-white/5 px-4 text-center text-sm text-white/50">
                            Lokasi toko belum tersedia
                        </div>
                    </div>

                    <a :href="mapLink" target="_blank" rel="noopener noreferrer"
                        class="mt-3 inline-flex h-10 items-center rounded-2xl border border-white/12 bg-white/8 px-4 text-sm font-semibold text-white/90 transition hover:bg-white/14 hover:text-white">
                        Buka di Google Maps
                    </a>
                </div>
            </div>

            <div
                class="mt-10 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/52 sm:flex-row sm:items-center sm:justify-between">
                <p>© 2026 {{ brandName }}. All rights reserved.</p>

                <div class="flex flex-wrap items-center gap-4">
                    <a href="#" class="transition hover:text-cyan-200">Kebijakan Privasi</a>
                    <a href="#" class="transition hover:text-cyan-200">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>
</template>