<script setup>
import { computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import {
    LayoutDashboard,
    Backpack,
    FolderKanban,
    Package,
    ClipboardList,
    CreditCard,
    ShieldCheck,
    FileBarChart2,
    Users,
    Settings,
    LogOut,
    X,
} from 'lucide-vue-next'

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['close'])

const page = usePage()

const user = computed(() => page.props.auth?.user || null)

const menuGroups = [
    {
        label: null,
        items: [
            { label: 'Dashboard', icon: LayoutDashboard, route: 'admin.dashboard' },
        ],
    },
    {
        label: 'MASTER DATA',
        items: [
            { label: 'Products', icon: Backpack, route: 'admin.products.index' },
            { label: 'Categories', icon: FolderKanban, route: 'admin.categories.index' },
            { label: 'Packages', icon: Package, route: 'admin.packages.index' },
        ],
    },
    {
        label: 'TRANSAKSI',
        items: [
            { label: 'Rentals', icon: ClipboardList, route: 'admin.rentals.index' },
            { label: 'Payments', icon: CreditCard, route: 'admin.payments.index' },
            { label: 'Guarantees', icon: ShieldCheck, route: 'admin.guarantees.index' },
        ],
    },
    {
        label: 'LAINNYA',
        items: [
            { label: 'Reports', icon: FileBarChart2, route: 'admin.reports.index' },
            { label: 'Users', icon: Users, route: 'admin.users.index' },
            { label: 'Settings', icon: Settings, route: 'admin.settings.index' },
        ],
    },
]

const isActiveRoute = (routeName) => {
    try {
        return route().current(routeName) || route().current(`${routeName}.*`)
    } catch (error) {
        return false
    }
}

const logout = () => {
    router.post(route('admin.logout'))
}

const closeIfMobile = () => {
    emit('close')
}
</script>

<template>
    <div>
        <div v-if="open" class="fixed inset-0 z-[88] bg-black/60 backdrop-blur-[1px] lg:hidden"
            @click="emit('close')" />

        <aside
            class="fixed inset-y-0 left-0 z-[89] flex w-[240px] flex-col border-r border-slate-800 bg-[#071226] text-slate-200 shadow-2xl transition-transform duration-300"
            :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="border-b border-slate-800 px-4 py-5">
                <div class="flex items-start justify-between gap-3">
                    <Link :href="route('admin.dashboard')" class="flex min-w-0 flex-1 items-center gap-3">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white p-1">
                            <img src="/images/logo.png" alt="Logo" class="h-full w-full object-contain"
                                onerror="this.style.display='none'; this.parentNode.innerHTML='A'; this.parentNode.className='flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white text-sm font-bold text-slate-900';" />
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-white">Admin Panel</p>
                            <p class="truncate text-[11px] text-slate-400">Rental Management</p>
                        </div>
                    </Link>

                    <button type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-700 text-slate-300 transition hover:bg-white/5 lg:hidden"
                        @click="emit('close')">
                        <X class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div class="sidebar-scroll flex-1 overflow-y-auto px-3 py-3">
                <div class="space-y-4">
                    <section v-for="(group, groupIndex) in menuGroups" :key="groupIndex">
                        <p v-if="group.label"
                            class="mb-2 px-2 text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">
                            {{ group.label }}
                        </p>

                        <div class="space-y-1">
                            <Link v-for="item in group.items" :key="item.route" :href="route(item.route)"
                                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition" :class="isActiveRoute(item.route)
                                    ? 'bg-[#18356d] text-white'
                                    : 'text-slate-300 hover:bg-white/5 hover:text-white'" @click="closeIfMobile">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg transition" :class="isActiveRoute(item.route)
                                    ? 'bg-white/10 text-white'
                                    : 'text-slate-400 group-hover:text-white'">
                                    <component :is="item.icon" class="h-4 w-4" />
                                </div>

                                <span class="truncate">{{ item.label }}</span>
                            </Link>
                        </div>
                    </section>
                </div>
            </div>

            <div class="border-t border-slate-800 p-3">
                <div class="rounded-2xl bg-white/[0.04] p-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
                            {{ user?.name?.charAt(0) || 'A' }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-white">{{ user?.name || 'Admin' }}</p>
                            <p class="truncate text-xs text-slate-400">Administrator</p>
                        </div>
                    </div>

                    <button type="button"
                        class="mt-3 flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white"
                        @click="logout">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/[0.03]">
                            <LogOut class="h-4 w-4" />
                        </div>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
        </aside>
    </div>
</template>

<style scoped>
.sidebar-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.16) transparent;
}

.sidebar-scroll::-webkit-scrollbar {
    width: 8px;
}

.sidebar-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.14);
    border-radius: 9999px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.24);
}
</style>