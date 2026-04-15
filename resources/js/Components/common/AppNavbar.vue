<script setup>
import { computed, ref } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import {
    Menu,
    X,
    Heart,
    ShoppingCart,
    Bell,
    User,
    LogOut,
    PackageCheck,
    ChevronDown,
} from 'lucide-vue-next'
import AppAutocomplete from '@/Components/common/AppAutocomplete.vue'

const page = usePage()

const mobileOpen = ref(false)
const userMenuOpen = ref(false)
const search = ref('')
const logoError = ref(false)

const unreadCount = computed(() => page.props.notifications?.unread_count || 0)
const cartCount = computed(() => page.props.cart?.count || 0)
const user = computed(() => page.props.auth?.user || null)
const isLoggedIn = computed(() => !!user.value)

const firstName = computed(() => {
    if (!user.value?.name) return 'User'
    return String(user.value.name).split(' ')[0]
})

const brandName = 'Hiko'
const brandLogo = '/images/brand/hiko-logo.jpeg'

const navLinks = [
    { label: 'Home', href: () => route('home'), current: ['home'] },
    { label: 'Produk', href: () => route('catalog.index'), current: ['catalog.index', 'products.show'] },
    { label: 'Paket', href: () => route('packages.index'), current: ['packages.index', 'packages.show'] },
    { label: 'Promo', href: () => route('promos.index'), current: ['promos.index'] },
    { label: 'Cara Sewa', href: () => route('how-to-rent.index'), current: ['how-to-rent.index'] },
    { label: 'FAQ', href: () => route('faq.index'), current: ['faq.index'] },
]

const profileUrl = computed(() => {
    try {
        return route('profile.edit')
    } catch (error) {
        return route('home')
    }
})

const closeAllMenus = () => {
    mobileOpen.value = false
    userMenuOpen.value = false
}

const logout = () => {
    router.post(route('logout'))
}

const isCurrentRoute = (names) => {
    const list = Array.isArray(names) ? names : [names]

    try {
        return list.some((name) => route().current(name))
    } catch (error) {
        return false
    }
}
</script>

<template>
    <header
        class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[linear-gradient(90deg,_#031632_0%,_#06314a_32%,_#0a4a61_68%,_#0e7481_100%)] shadow-nav">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-[74px] items-center justify-between gap-4">
                <div class="flex min-w-0 items-center gap-6 xl:gap-8">
                    <Link :href="route('home')" class="inline-flex shrink-0 items-center gap-3" @click="closeAllMenus">
                        <div
                            class="flex h-12 min-w-[56px] items-center justify-center overflow-hidden rounded-[18px] border border-white/10 bg-white px-2 shadow-lg">
                            <img v-if="!logoError" :src="brandLogo" :alt="brandName" class="h-10 w-auto object-contain"
                                @error="logoError = true" />

                            <div v-else
                                class="flex h-10 w-10 items-center justify-center rounded-2xl bg-primary-600 text-lg font-bold text-white">
                                H
                            </div>
                        </div>

                        <div class="min-w-0">
                            <p class="brand-wordmark-light text-[30px] font-bold tracking-[-0.08em] sm:text-[34px]">
                                {{ brandName }}
                            </p>
                        </div>
                    </Link>

                    <nav class="hidden items-center gap-1 lg:flex">
                        <Link v-for="link in navLinks" :key="link.label" :href="link.href()"
                            class="rounded-2xl px-3.5 py-2 text-[14px] font-semibold transition" :class="isCurrentRoute(link.current)
                                ? 'bg-white/12 text-cyan-200'
                                : 'text-white/90 hover:bg-white/8 hover:text-white'">
                            {{ link.label }}
                        </Link>
                    </nav>
                </div>

                <div class="hidden min-w-0 flex-1 justify-center lg:flex">
                    <div class="w-full max-w-[300px] xl:max-w-[330px]">
                        <AppAutocomplete v-model="search" placeholder="" />
                    </div>
                </div>

                <div class="hidden shrink-0 items-center gap-2 lg:flex">
                    <Link :href="route('wishlist.index')"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white/90 transition hover:bg-white/15 hover:text-white">
                        <Heart class="h-4.5 w-4.5" />
                    </Link>

                    <!-- <Link :href="route('notifications.index')"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white/90 transition hover:bg-white/15 hover:text-white">
                        <Bell class="h-4.5 w-4.5" />

                        <span v-if="unreadCount > 0"
                            class="absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-primary-500 px-1 text-[10px] font-bold text-white">
                            {{ unreadCount }}
                        </span>
                    </Link> -->

                    <Link :href="route('cart.index')"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white/90 transition hover:bg-white/15 hover:text-white">
                        <ShoppingCart class="h-4.5 w-4.5" />

                        <span v-if="cartCount > 0"
                            class="absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-primary-500 px-1 text-[10px] font-bold text-white">
                            {{ cartCount }}
                        </span>
                    </Link>

                    <template v-if="isLoggedIn">
                        <div class="relative">
                            <button type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-2xl border border-white/10 bg-white/10 px-3.5 text-sm font-semibold text-white transition hover:bg-white/15"
                                @click="userMenuOpen = !userMenuOpen">
                                <div
                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-white/15 text-cyan-100">
                                    <User class="h-4 w-4" />
                                </div>

                                <span class="max-w-[92px] truncate">{{ firstName }}</span>
                                <ChevronDown class="h-4 w-4" />
                            </button>

                            <div v-if="userMenuOpen"
                                class="absolute right-0 top-[calc(100%+10px)] z-[60] w-60 overflow-hidden rounded-3xl border border-white/10 bg-[#082949] p-2 shadow-2xl">
                                <div class="border-b border-white/10 px-3 py-3">
                                    <p class="truncate text-sm font-semibold text-white">{{ user.name }}</p>
                                    <p class="mt-1 truncate text-xs text-white/60">{{ user.email }}</p>
                                </div>

                                <div class="mt-2 grid gap-1">
                                    <Link :href="profileUrl"
                                        class="inline-flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-medium text-white/90 transition hover:bg-white/10 hover:text-white"
                                        @click="closeAllMenus">
                                        <User class="h-4 w-4" />
                                        Profile
                                    </Link>

                                    <Link :href="route('rentals.index')"
                                        class="inline-flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-medium text-white/90 transition hover:bg-white/10 hover:text-white"
                                        @click="closeAllMenus">
                                        <PackageCheck class="h-4 w-4" />
                                        Riwayat Rental
                                    </Link>

                                    <button type="button"
                                        class="inline-flex items-center gap-3 rounded-2xl px-3 py-2.5 text-left text-sm font-medium text-red-200 transition hover:bg-red-500/10 hover:text-red-100"
                                        @click="logout">
                                        <LogOut class="h-4 w-4" />
                                        Logout
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template v-else>
                        <Link :href="route('login')"
                            class="inline-flex h-10 items-center rounded-2xl border border-white/15 px-4 text-sm font-semibold text-white/95 transition hover:bg-white/10 hover:text-white">
                            Login
                        </Link>

                        <Link :href="route('register')"
                            class="inline-flex h-10 items-center rounded-2xl bg-white px-4 text-sm font-semibold text-primary-700 transition hover:bg-cyan-50">
                            Daftar
                        </Link>
                    </template>
                </div>

                <div class="flex shrink-0 items-center gap-2 lg:hidden">
                    <Link :href="route('cart.index')"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white">
                        <ShoppingCart class="h-4.5 w-4.5" />

                        <span v-if="cartCount > 0"
                            class="absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-primary-500 px-1 text-[10px] font-bold text-white">
                            {{ cartCount }}
                        </span>
                    </Link>

                    <button type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-white"
                        @click="mobileOpen = !mobileOpen">
                        <Menu v-if="!mobileOpen" class="h-5 w-5" />
                        <X v-else class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>

        <div v-if="mobileOpen" class="border-t border-white/10 bg-[#082949] lg:hidden">
            <div class="mx-auto max-w-7xl space-y-4 px-4 py-4 sm:px-6">
                <AppAutocomplete v-model="search" placeholder="" />

                <div class="grid gap-1">
                    <Link v-for="link in navLinks" :key="`mobile-${link.label}`" :href="link.href()"
                        class="rounded-2xl px-3.5 py-3 text-sm font-semibold transition" :class="isCurrentRoute(link.current)
                            ? 'bg-white/10 text-cyan-200'
                            : 'text-white/90 hover:bg-white/8 hover:text-white'" @click="closeAllMenus">
                        {{ link.label }}
                    </Link>
                </div>

                <div class="grid gap-2 border-t border-white/10 pt-4">
                    <Link :href="route('wishlist.index')"
                        class="inline-flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-semibold text-white/90 transition hover:bg-white/8 hover:text-white"
                        @click="closeAllMenus">
                        <Heart class="h-4.5 w-4.5" />
                        Wishlist
                    </Link>

                    <Link :href="route('notifications.index')"
                        class="inline-flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-semibold text-white/90 transition hover:bg-white/8 hover:text-white"
                        @click="closeAllMenus">
                        <Bell class="h-4.5 w-4.5" />
                        Notifikasi
                        <span v-if="unreadCount > 0"
                            class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-primary-500 px-1 text-[10px] font-bold text-white">
                            {{ unreadCount }}
                        </span>
                    </Link>
                </div>

                <div class="border-t border-white/10 pt-4">
                    <template v-if="isLoggedIn">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                            <p class="truncate text-sm font-semibold text-white">{{ user.name }}</p>
                            <p class="mt-1 truncate text-xs text-white/60">{{ user.email }}</p>

                            <div class="mt-4 grid gap-2">
                                <Link :href="profileUrl"
                                    class="inline-flex h-10 items-center justify-center rounded-2xl border border-white/10 px-4 text-sm font-semibold text-white/95 transition hover:bg-white/10"
                                    @click="closeAllMenus">
                                    Profile
                                </Link>

                                <Link :href="route('rentals.index')"
                                    class="inline-flex h-10 items-center justify-center rounded-2xl border border-white/10 px-4 text-sm font-semibold text-white/95 transition hover:bg-white/10"
                                    @click="closeAllMenus">
                                    Riwayat Rental
                                </Link>

                                <button type="button"
                                    class="inline-flex h-10 items-center justify-center rounded-2xl bg-red-500/12 px-4 text-sm font-semibold text-red-200 transition hover:bg-red-500/18"
                                    @click="logout">
                                    Logout
                                </button>
                            </div>
                        </div>
                    </template>

                    <template v-else>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <Link :href="route('login')"
                                class="inline-flex h-10 items-center justify-center rounded-2xl border border-white/10 px-4 text-sm font-semibold text-white/95 transition hover:bg-white/10"
                                @click="closeAllMenus">
                                Login
                            </Link>

                            <Link :href="route('register')"
                                class="inline-flex h-10 items-center justify-center rounded-2xl bg-white px-4 text-sm font-semibold text-primary-700 transition hover:bg-cyan-50"
                                @click="closeAllMenus">
                                Daftar
                            </Link>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </header>
</template>