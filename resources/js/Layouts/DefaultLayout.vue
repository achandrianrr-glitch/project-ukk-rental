<script setup>
import AppNavbar from '@/Components/common/AppNavbar.vue'
import AppFooter from '@/Components/common/AppFooter.vue'
import WhatsAppButton from '@/Components/ui/WhatsAppButton.vue'
import AppToast from '@/Components/ui/AppToast.vue'
</script>

<template>
    <div class="user-shell relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="h-[420px] w-full bg-auth-theme opacity-[0.10]" />
            <div class="absolute inset-x-0 top-[260px] h-32 bg-gradient-to-b from-primary-50/30 to-transparent" />
        </div>

        <div class="relative flex min-h-screen flex-col">
            <AppNavbar />

            <main class="relative z-[1] flex-1 pt-[74px]">
                <slot />
            </main>

            <AppFooter />
        </div>

        <WhatsAppButton />
        <AppToast />
    </div>
</template>