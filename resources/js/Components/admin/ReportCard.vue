<script setup>
const props = defineProps({
    label: {
        type: String,
        required: true,
    },
    value: {
        type: [String, Number],
        default: '-',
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
        default: 'primary',
    },
})

const variantClassMap = {
    primary: 'bg-primary-50 text-primary-700',
    amber: 'bg-amber-50 text-amber-700',
    blue: 'bg-blue-50 text-blue-700',
    red: 'bg-red-50 text-red-700',
    emerald: 'bg-emerald-50 text-emerald-700',
}
</script>

<template>
    <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm font-medium text-gray-500">{{ label }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ value }}</p>
                <p v-if="hint" class="mt-2 text-xs text-gray-500">
                    {{ hint }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl"
                :class="variantClassMap[variant] || variantClassMap.primary">
                <component :is="icon" class="h-5 w-5" />
            </div>
        </div>
    </div>
</template>