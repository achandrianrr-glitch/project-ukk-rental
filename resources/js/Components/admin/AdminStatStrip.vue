<script setup>
defineProps({
    items: {
        type: Array,
        default: () => [],
    },
})
</script>

<template>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div v-for="item in items" :key="item.label" class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-[0.14em] text-gray-500">
                {{ item.label }}
            </p>

            <p class="mt-2 text-3xl font-bold" :class="item.valueClass || 'text-gray-900'">
                {{ item.value }}
            </p>

            <p v-if="item.hint" class="mt-2 text-xs text-gray-500">
                {{ item.hint }}
            </p>
        </div>
    </div>
</template>