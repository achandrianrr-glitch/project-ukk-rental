<script setup>
import { computed } from 'vue'
import { X, RefreshCcw } from 'lucide-vue-next'

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    items: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['close'])

const availableItems = computed(() => {
    return props.items.filter((item) => item.available)
})

const unavailableItems = computed(() => {
    return props.items.filter((item) => !item.available)
})

const closeModal = () => emit('close')
const goToCatalog = () => {
    window.location.href = route('catalog.index')
}
</script>

<template>
    <div v-if="open" class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/50 px-4 py-6">
        <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Sewa Ulang</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Item yang tersedia bisa kamu sewa kembali.
                    </p>
                </div>

                <button type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-500 transition hover:border-primary-200 hover:text-primary-600"
                    @click="closeModal">
                    <X class="h-5 w-5" />
                </button>
            </div>

            <div class="max-h-[70vh] space-y-6 overflow-y-auto px-6 py-5">
                <div v-if="availableItems.length > 0">
                    <h4 class="text-sm font-semibold text-emerald-700">Tersedia</h4>

                    <div class="mt-3 grid gap-3">
                        <div v-for="item in availableItems" :key="`${item.type}-${item.product_id || item.package_id}`"
                            class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ item.name }}</p>
                                <p class="mt-1 text-xs text-gray-500">
                                    Qty: {{ item.quantity }} • {{ item.type === 'product' ? 'Produk' : 'Paket' }}
                                </p>
                            </div>

                            <button type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-xl bg-primary-600 px-4 text-sm font-semibold text-white transition hover:bg-primary-700"
                                @click="goToCatalog">
                                <RefreshCcw class="h-4 w-4" />
                                Pilih Lagi
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="unavailableItems.length > 0">
                    <h4 class="text-sm font-semibold text-red-600">Belum Tersedia</h4>

                    <div class="mt-3 grid gap-3">
                        <div v-for="item in unavailableItems"
                            :key="`${item.type}-${item.product_id || item.package_id}`"
                            class="rounded-2xl border border-gray-200 bg-gray-50 px-4 py-4 opacity-80">
                            <p class="text-sm font-semibold text-gray-700">{{ item.name }}</p>
                            <p class="mt-1 text-xs text-gray-500">
                                Qty: {{ item.quantity }} • Saat ini stok tidak mencukupi
                            </p>
                        </div>
                    </div>
                </div>

                <div v-if="items.length === 0"
                    class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-6 py-10 text-center">
                    <p class="text-sm text-gray-500">Belum ada item yang bisa ditampilkan.</p>
                </div>
            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                <button type="button"
                    class="inline-flex h-11 items-center rounded-xl border border-gray-200 px-5 text-sm font-semibold text-gray-700 transition hover:border-primary-200 hover:text-primary-600"
                    @click="closeModal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>