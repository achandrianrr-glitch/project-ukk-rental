<script setup>
import { computed } from 'vue'

const props = defineProps({
    labels: {
        type: Array,
        default: () => [],
    },
    values: {
        type: Array,
        default: () => [],
    },
})

const palette = ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4']

const items = computed(() => {
    return props.labels.map((label, index) => ({
        label,
        value: Number(props.values[index] || 0),
        color: palette[index % palette.length],
    }))
})

const total = computed(() => {
    return items.value.reduce((sum, item) => sum + item.value, 0)
})

const hasData = computed(() => total.value > 0)

const radius = 62
const circumference = 2 * Math.PI * radius

const segments = computed(() => {
    if (!hasData.value) return []

    let cumulative = 0

    return items.value.map((item) => {
        const portion = item.value / total.value
        const strokeDasharray = `${portion * circumference} ${circumference}`
        const strokeDashoffset = -cumulative * circumference

        cumulative += portion

        return {
            ...item,
            strokeDasharray,
            strokeDashoffset,
            percentage: Math.round(portion * 100),
        }
    })
})

const formatValue = (value) => {
    return new Intl.NumberFormat('id-ID').format(Number(value || 0))
}
</script>

<template>
    <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
        <div v-if="hasData" class="grid items-center gap-6 lg:grid-cols-[240px_1fr]">
            <div class="flex justify-center">
                <div class="relative h-[220px] w-[220px]">
                    <svg viewBox="0 0 180 180" class="h-full w-full -rotate-90">
                        <circle cx="90" cy="90" :r="radius" fill="none" stroke="#e2e8f0" stroke-width="18" />

                        <circle v-for="segment in segments" :key="segment.label" cx="90" cy="90" :r="radius" fill="none"
                            :stroke="segment.color" stroke-width="18" stroke-linecap="round"
                            :stroke-dasharray="segment.strokeDasharray" :stroke-dashoffset="segment.strokeDashoffset" />
                    </svg>

                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <p class="text-[11px] uppercase tracking-[0.16em] text-slate-400">Total</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ formatValue(total) }}</p>
                        <p class="mt-1 text-xs text-slate-500">semua data</p>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <div v-for="segment in segments" :key="`legend-${segment.label}`"
                    class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="inline-block h-3.5 w-3.5 rounded-full"
                            :style="{ backgroundColor: segment.color }" />

                        <p class="truncate text-sm font-medium text-slate-800">
                            {{ segment.label }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-900">{{ formatValue(segment.value) }}</p>
                        <p class="text-[11px] text-slate-500">{{ segment.percentage }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-else
            class="flex min-h-[260px] items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50">
            <p class="text-sm text-slate-500">Belum ada data chart.</p>
        </div>
    </div>
</template>