<script setup>
import { ref, watch, onBeforeUnmount, onMounted } from 'vue'
import { Search, LoaderCircle } from 'lucide-vue-next'
import axios from 'axios'

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: '',
    },
})

const emit = defineEmits(['update:modelValue'])

const rootRef = ref(null)
const query = ref(props.modelValue)
const results = ref([])
const showDropdown = ref(false)
const loading = ref(false)
const activeIndex = ref(-1)

let debounceTimer = null

watch(
    () => props.modelValue,
    (value) => {
        query.value = value
    }
)

watch(query, (value) => {
    emit('update:modelValue', value)

    clearTimeout(debounceTimer)

    if (!value || value.trim().length < 2) {
        results.value = []
        showDropdown.value = false
        activeIndex.value = -1
        return
    }

    debounceTimer = setTimeout(async () => {
        loading.value = true

        try {
            const response = await axios.get(route('search.autocomplete'), {
                params: { term: value },
            })

            results.value = response.data?.results || []
            showDropdown.value = results.value.length > 0
            activeIndex.value = -1
        } catch (error) {
            results.value = []
            showDropdown.value = false
        } finally {
            loading.value = false
        }
    }, 280)
})

const goToSelected = (item) => {
    if (!item?.slug) return
    window.location.href = route('products.show', item.slug)
}

const handleKeydown = (event) => {
    if (!showDropdown.value || results.value.length === 0) return

    if (event.key === 'ArrowDown') {
        event.preventDefault()
        activeIndex.value = (activeIndex.value + 1) % results.value.length
    }

    if (event.key === 'ArrowUp') {
        event.preventDefault()
        activeIndex.value =
            activeIndex.value <= 0 ? results.value.length - 1 : activeIndex.value - 1
    }

    if (event.key === 'Enter') {
        if (activeIndex.value >= 0) {
            event.preventDefault()
            goToSelected(results.value[activeIndex.value])
        }
    }

    if (event.key === 'Escape') {
        showDropdown.value = false
    }
}

const handleDocumentClick = (event) => {
    if (!rootRef.value) return
    if (!rootRef.value.contains(event.target)) {
        showDropdown.value = false
    }
}

const handleFocus = () => {
    showDropdown.value = results.value.length > 0
}

const shortCategory = (item) => {
    return item.category?.name || 'Produk'
}

onMounted(() => {
    document.addEventListener('click', handleDocumentClick)
})

onBeforeUnmount(() => {
    clearTimeout(debounceTimer)
    document.removeEventListener('click', handleDocumentClick)
})
</script>

<template>
    <div ref="rootRef" class="relative">
        <div class="relative">
            <Search
                class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-white/55 lg:text-surface-400" />

            <input v-model="query" type="text" :placeholder="placeholder"
                class="h-10 w-full rounded-2xl border border-white/10 bg-white/10 pl-10 pr-10 text-sm text-white placeholder:text-white/35 outline-none transition focus:border-cyan-300/50 focus:bg-white/14 focus:ring-4 focus:ring-cyan-200/10 lg:border-surface-200 lg:bg-white lg:text-surface-800 lg:placeholder:text-surface-400 lg:focus:border-primary-300 lg:focus:ring-primary-100"
                @keydown="handleKeydown" @focus="handleFocus" />

            <LoaderCircle v-if="loading"
                class="absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 animate-spin text-white/55 lg:text-surface-400" />
        </div>

        <div v-if="showDropdown"
            class="absolute left-0 right-0 top-[calc(100%+10px)] z-50 overflow-hidden rounded-3xl border border-surface-200 bg-white shadow-[0_18px_40px_rgba(8,27,57,0.14)]">
            <button v-for="(item, index) in results" :key="item.id" type="button"
                class="flex w-full items-start gap-3 border-b border-surface-100 px-4 py-3 text-left transition last:border-b-0"
                :class="index === activeIndex ? 'bg-primary-50' : 'hover:bg-surface-50'"
                @mousedown.prevent="goToSelected(item)">
                <img v-if="item.images?.[0]?.image_path" :src="`/storage/${item.images[0].image_path}`" :alt="item.name"
                    class="h-11 w-11 rounded-2xl object-cover" />

                <div v-else
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-surface-100 text-[11px] font-semibold text-surface-400">
                    IMG
                </div>

                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-semibold text-surface-900"
                        v-html="item.highlighted_name || item.name" />

                    <p class="mt-1 truncate text-xs text-surface-500">
                        {{ shortCategory(item) }}
                    </p>
                </div>
            </button>
        </div>
    </div>
</template>