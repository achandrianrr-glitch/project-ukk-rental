<script setup>
import { computed } from 'vue'
import { MessageCircle } from 'lucide-vue-next'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const waNumber = computed(() => page.props.settings?.public?.wa_number || '')
const waGreeting = computed(() => page.props.settings?.public?.wa_greeting || 'Halo Hiko')

const waLink = computed(() => {
    if (!waNumber.value) return '#'

    const cleanNumber = String(waNumber.value).replace(/[^\d]/g, '')
    return `https://wa.me/${cleanNumber}?text=${encodeURIComponent(waGreeting.value)}`
})
</script>

<template>
    <a v-if="waNumber" :href="waLink" target="_blank" rel="noopener noreferrer" aria-label="Hubungi WhatsApp"
        class="fixed bottom-5 right-5 z-[70] inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-[linear-gradient(135deg,_#0f6f9d_0%,_#0d5f88_55%,_#0c3653_100%)] text-white shadow-[0_14px_30px_rgba(8,27,57,0.22)] transition duration-200 hover:-translate-y-0.5 hover:scale-[1.03] hover:shadow-[0_18px_36px_rgba(8,27,57,0.28)] focus:outline-none focus:ring-4 focus:ring-primary-100">
        <MessageCircle class="h-5 w-5" />
    </a>
</template>