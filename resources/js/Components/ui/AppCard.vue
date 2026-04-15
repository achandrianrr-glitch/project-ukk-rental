<script setup>
const props = defineProps({
    padding: {
        type: String,
        default: 'md',
    },
    hover: {
        type: Boolean,
        default: false,
    },
})

const paddingClassMap = {
    sm: 'p-4',
    md: 'p-5',
    lg: 'p-6',
}
</script>

<template>
    <div class="rounded-3xl border border-gray-200 bg-white shadow-sm" :class="[
        paddingClassMap[padding] || paddingClassMap.md,
        hover ? 'transition hover:-translate-y-0.5 hover:shadow-md' : '',
    ]">
        <slot />
    </div>
</template>