<script setup>
import { Download, FileSpreadsheet, FileText } from 'lucide-vue-next'

const emit = defineEmits(['excel', 'pdf'])

defineProps({
    excelLabel: {
        type: String,
        default: 'Export Excel',
    },
    pdfLabel: {
        type: String,
        default: 'Export PDF',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <button type="button"
            class="inline-flex h-11 items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-60"
            :disabled="disabled" @click="emit('excel')">
            <FileSpreadsheet class="h-4 w-4" />
            {{ excelLabel }}
        </button>

        <button type="button"
            class="inline-flex h-11 items-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-5 text-sm font-semibold text-red-700 transition hover:bg-red-100 disabled:cursor-not-allowed disabled:opacity-60"
            :disabled="disabled" @click="emit('pdf')">
            <FileText class="h-4 w-4" />
            {{ pdfLabel }}
        </button>

        <slot name="extra" />
    </div>
</template>