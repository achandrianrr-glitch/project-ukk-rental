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
    title: {
        type: String,
        default: '',
    },
    valuePrefix: {
        type: String,
        default: '',
    },
    valueSuffix: {
        type: String,
        default: '',
    },
})

const pointsData = computed(() => {
    return props.labels.map((label, index) => ({
        label,
        value: Number(props.values[index] || 0),
    }))
})

const hasData = computed(() => pointsData.value.length > 0)

const maxValue = computed(() => {
    return Math.max(...pointsData.value.map((item) => item.value), 1)
})

const svgWidth = 720
const svgHeight = 260
const paddingX = 36
const paddingTop = 24
const paddingBottom = 56
const chartWidth = svgWidth - paddingX * 2
const chartHeight = svgHeight - paddingTop - paddingBottom

const chartPoints = computed(() => {
    if (!pointsData.value.length) return []

    const count = pointsData.value.length
    const stepX = count === 1 ? 0 : chartWidth / (count - 1)

    return pointsData.value.map((item, index) => {
        const x = paddingX + index * stepX
        const y = paddingTop + chartHeight - (item.value / maxValue.value) * chartHeight

        return {
            ...item,
            x,
            y,
        }
    })
})

const polylinePoints = computed(() => {
    return chartPoints.value.map((point) => `${point.x},${point.y}`).join(' ')
})

const areaPath = computed(() => {
    if (!chartPoints.value.length) return ''

    const first = chartPoints.value[0]
    const last = chartPoints.value[chartPoints.value.length - 1]
    const points = chartPoints.value.map((point) => `L ${point.x} ${point.y}`).join(' ')

    return `
        M ${first.x} ${paddingTop + chartHeight}
        L ${first.x} ${first.y}
        ${points}
        L ${last.x} ${paddingTop + chartHeight}
        Z
    `.replace(/\s+/g, ' ').trim()
})

const gridLines = computed(() => {
    return Array.from({ length: 5 }).map((_, index) => {
        const y = paddingTop + (chartHeight / 4) * index
        return {
            y,
            value: Math.round(maxValue.value - (maxValue.value / 4) * index),
        }
    })
})

const shortLabel = (label) => {
    if (!label) return '-'
    return String(label).length > 10 ? `${String(label).slice(0, 10)}…` : String(label)
}

const formatValue = (value) => {
    return `${props.valuePrefix}${new Intl.NumberFormat('id-ID').format(Number(value || 0))}${props.valueSuffix}`
}
</script>

<template>
    <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
        <div v-if="hasData" class="space-y-4">
            <svg :viewBox="`0 0 ${svgWidth} ${svgHeight}`" class="h-[260px] w-full" preserveAspectRatio="none">
                <g>
                    <line v-for="line in gridLines" :key="`grid-${line.y}`" :x1="paddingX" :y1="line.y"
                        :x2="svgWidth - paddingX" :y2="line.y" stroke="#e2e8f0" stroke-dasharray="4 4" />

                    <text v-for="line in gridLines" :key="`label-${line.y}`" :x="6" :y="line.y + 4" font-size="11"
                        fill="#94a3b8">
                        {{ formatValue(line.value) }}
                    </text>
                </g>

                <path :d="areaPath" fill="rgba(16, 185, 129, 0.12)" />

                <polyline :points="polylinePoints" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round"
                    stroke-linejoin="round" />

                <g v-for="point in chartPoints" :key="`${point.label}-${point.value}`">
                    <circle :cx="point.x" :cy="point.y" r="5" fill="#ffffff" stroke="#10b981" stroke-width="3" />

                    <text :x="point.x" :y="svgHeight - 20" text-anchor="middle" font-size="11" fill="#64748b">
                        {{ shortLabel(point.label) }}
                    </text>
                </g>
            </svg>

            <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-4">
                <div v-for="point in chartPoints" :key="`summary-${point.label}`"
                    class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                    <p class="truncate text-[11px] text-slate-500">{{ point.label }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ formatValue(point.value) }}</p>
                </div>
            </div>
        </div>

        <div v-else
            class="flex min-h-[260px] items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50">
            <p class="text-sm text-slate-500">Belum ada data chart.</p>
        </div>
    </div>
</template>