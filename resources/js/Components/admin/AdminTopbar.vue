<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import {
    Menu,
    Moon,
    ChevronDown,
} from 'lucide-vue-next'

const props = defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
    subtitle: {
        type: String,
        default: '',
    },
})

const emit = defineEmits(['toggle-sidebar'])

const page = usePage()
const now = ref(new Date())
let timer = null

const user = computed(() => page.props.auth?.user || null)

const currentTime = computed(() => {
    return now.value.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    })
})

const currentDate = computed(() => {
    return now.value.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
})

onMounted(() => {
    timer = setInterval(() => {
        now.value = new Date()
    }, 1000)
})

onUnmounted(() => {
    if (timer) {
        clearInterval(timer)
    }
})
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-md">
        <div class="flex min-h-[58px] items-center justify-between gap-4 px-4 sm:px-5 lg:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 lg:hidden"
                    @click="emit('toggle-sidebar')">
                    <Menu class="h-4 w-4" />
                </button>

                <div class="min-w-0">
                    <h1 class="truncate text-base font-semibold text-slate-800">
                        {{ title }}
                    </h1>
                    <p v-if="subtitle" class="mt-0.5 truncate text-xs text-slate-500">
                        {{ subtitle }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-medium text-slate-700">{{ currentTime }}</p>
                    <p class="text-xs text-slate-500">{{ currentDate }}</p>
                </div>

                <button type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50">
                    <Moon class="h-4 w-4" />
                </button>

                <Link :href="route('profile.edit')"
                    class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 transition hover:bg-slate-50">
                    <div
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                        {{ user?.name?.charAt(0) || 'A' }}
                    </div>

                    <span class="hidden text-sm font-medium text-slate-700 sm:inline">
                        {{ user?.name || 'Admin' }}
                    </span>

                    <ChevronDown class="hidden h-4 w-4 text-slate-500 sm:block" />
                </Link>
            </div>
        </div>
    </header>
</template>