<script setup>
const props = defineProps({
    height: {
        type: String,
        default: 'h-4',
    },
    width: {
        type: String,
        default: 'w-full',
    },
    rounded: {
        type: String,
        default: 'rounded-xl',
    },
})
</script>

<template>
    <div class="animate-pulse bg-gray-200" :class="[height, width, rounded]" />
</template>