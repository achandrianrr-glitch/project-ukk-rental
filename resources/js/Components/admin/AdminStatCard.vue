<script setup>
const props = defineProps({
    label: {
        type: String,
        required: true,
    },
    value: {
        type: [String, Number],
        default: 0,
    },
    hint: {
        type: String,
        default: '',
    },
    icon: {
        type: [Object, Function],
        required: true,
    },
    variant: {
        type: String,
        default: 'blue',
    },
})

const variantMap = {
    blue: {
        card: 'border-l-4 border-l-blue-500',
        iconWrap: 'bg-blue-50 text-blue-600',
    },
    emerald: {
        card: 'border-l-4 border-l-emerald-500',
        iconWrap: 'bg-emerald-50 text-emerald-600',
    },
    amber: {
        card: 'border-l-4 border-l-amber-500',
        iconWrap: 'bg-amber-50 text-amber-600',
    },
    red: {
        card: 'border-l-4 border-l-red-500',
        iconWrap: 'bg-red-50 text-red-600',
    },
    slate: {
        card: 'border-l-4 border-l-slate-500',
        iconWrap: 'bg-slate-100 text-slate-600',
    },
}

const theme = variantMap[props.variant] || variantMap.blue
</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" :class="theme.card">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm font-medium text-slate-500">
                    {{ label }}
                </p>

                <p class="mt-2 text-[34px] font-bold leading-none text-slate-900">
                    {{ value }}
                </p>

                <p v-if="hint" class="mt-2 text-xs text-slate-400">
                    {{ hint }}
                </p>
            </div>

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl" :class="theme.iconWrap">
                <component :is="icon" class="h-5 w-5" />
            </div>
        </div>
    </div>
</template>