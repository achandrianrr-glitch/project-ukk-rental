<script setup>
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import { ChevronDown } from 'lucide-vue-next'

const props = defineProps({
    faqs: {
        type: Array,
        default: () => [],
    },
})

const openId = ref(null)

const toggle = (id) => {
    openId.value = openId.value === id ? null : id
}
</script>

<template>

    <Head title="FAQ" />

    <DefaultLayout>
        <section class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <p class="user-heading-kicker">FAQ</p>
                <h1 class="user-page-title">Pertanyaan yang sering ditanyakan</h1>
                <p class="user-page-desc mx-auto max-w-2xl">
                    Temukan jawaban cepat seputar proses rental, pembayaran, stok, dan pengambilan barang.
                </p>
            </div>

            <div v-if="faqs.length > 0" class="space-y-4">
                <div v-for="faq in faqs" :key="faq.id"
                    class="overflow-hidden rounded-3xl border border-surface-200 bg-white shadow-soft">
                    <button type="button"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left transition hover:bg-surface-50"
                        @click="toggle(faq.id)">
                        <span class="text-sm font-semibold text-surface-900">
                            {{ faq.question }}
                        </span>

                        <ChevronDown class="h-5 w-5 shrink-0 text-surface-500 transition duration-200"
                            :class="openId === faq.id ? 'rotate-180 text-primary-600' : ''" />
                    </button>

                    <div v-if="openId === faq.id"
                        class="border-t border-surface-100 px-5 py-4 text-sm leading-7 text-surface-600">
                        {{ faq.answer }}
                    </div>
                </div>
            </div>

            <div v-else class="user-empty-state">
                <h2 class="text-xl font-bold text-surface-900">Belum ada FAQ</h2>
                <p class="mt-2 text-sm text-surface-500">
                    Pertanyaan yang sering diajukan akan tampil di halaman ini.
                </p>
            </div>
        </section>
    </DefaultLayout>
</template>