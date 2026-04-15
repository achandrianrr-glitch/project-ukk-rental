<script setup>
import { computed } from 'vue'

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: '',
    },
    id: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: '',
    },
    type: {
        type: String,
        default: 'text',
    },
    placeholder: {
        type: String,
        default: '',
    },
    error: {
        type: String,
        default: '',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['update:modelValue'])

const inputId = computed(() => props.id || `input-${Math.random().toString(36).slice(2, 10)}`)
</script>

<template>
    <div>
        <label v-if="label" :for="inputId" class="mb-2 block text-sm font-semibold text-gray-900">
            {{ label }}
        </label>

        <input :id="inputId" :type="type" :value="modelValue" :placeholder="placeholder" :disabled="disabled"
            class="h-12 w-full rounded-xl border px-4 text-sm outline-none transition" :class="error
                ? 'border-red-300 focus:border-red-300 focus:ring-2 focus:ring-red-100'
                : 'border-gray-200 focus:border-primary-300 focus:ring-2 focus:ring-primary-100'"
            @input="emit('update:modelValue', $event.target.value)" />

        <p v-if="error" class="mt-2 text-xs text-red-500">
            {{ error }}
        </p>
    </div>
</template>