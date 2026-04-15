<script setup>
import { Head } from '@inertiajs/vue3'
import { onMounted, onUnmounted, ref } from 'vue'
import AdminSidebar from '@/Components/admin/AdminSidebar.vue'
import AdminTopBar from '@/Components/admin/AdminTopbar.vue'
import AppToast from '@/Components/ui/AppToast.vue'

const props = defineProps({
    title: {
        type: String,
        default: 'Admin Panel',
    },
    subtitle: {
        type: String,
        default: '',
    },
})

const sidebarOpen = ref(false)

const openSidebar = () => {
    sidebarOpen.value = true
}

const closeSidebar = () => {
    sidebarOpen.value = false
}

const handleResize = () => {
    if (window.innerWidth >= 1024) {
        sidebarOpen.value = false
    }
}

onMounted(() => {
    handleResize()
    window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
    window.removeEventListener('resize', handleResize)
})
</script>

<template>

    <Head :title="title" />

    <div class="min-h-screen bg-slate-100 text-slate-800">
        <AdminSidebar :open="sidebarOpen" @close="closeSidebar" />

        <div class="lg:pl-[240px]">
            <AdminTopBar :title="title" :subtitle="subtitle" @toggle-sidebar="openSidebar" />

            <main class="px-4 py-4 sm:px-5 lg:px-6">
                <div class="mx-auto max-w-[1600px]">
                    <slot />
                </div>
            </main>
        </div>

        <AppToast />
    </div>
</template>