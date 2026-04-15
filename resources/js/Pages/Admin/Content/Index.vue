<script setup>
import { computed, ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AppBadge from '@/Components/ui/AppBadge.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { FolderKanban, Image as ImageIcon, CircleHelp, Plus, Pencil, Trash2 } from 'lucide-vue-next'

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
    banners: {
        type: Array,
        default: () => [],
    },
    faqs: {
        type: Array,
        default: () => [],
    },
})

const activeTab = ref('categories')
const deleteTarget = ref(null)
const deleteType = ref('')
const deleteOpen = ref(false)
const deleteLoading = ref(false)

const categoryForm = useForm({
    name: '',
    description: '',
    icon: '',
    is_active: true,
    sort_order: 0,
})

const bannerForm = useForm({
    title: '',
    subtitle: '',
    image_path: '',
    button_text: '',
    button_url: '',
    is_active: true,
    sort_order: 0,
})

const faqForm = useForm({
    question: '',
    answer: '',
    is_active: true,
    sort_order: 0,
})

const tabs = [
    { key: 'categories', label: 'Kategori', icon: FolderKanban },
    { key: 'banners', label: 'Banner', icon: ImageIcon },
    { key: 'faqs', label: 'FAQ', icon: CircleHelp },
]

const categoryRows = computed(() => props.categories || [])
const bannerRows = computed(() => props.banners || [])
const faqRows = computed(() => props.faqs || [])

const submitCategory = () => {
    categoryForm.post(route('admin.categories.store'), {
        preserveScroll: true,
        onSuccess: () => categoryForm.reset(),
    })
}

const submitBanner = () => {
    bannerForm.post(route('admin.banners.store'), {
        preserveScroll: true,
        onSuccess: () => bannerForm.reset(),
    })
}

const submitFaq = () => {
    faqForm.post(route('admin.faqs.store'), {
        preserveScroll: true,
        onSuccess: () => faqForm.reset(),
    })
}

const openDelete = (type, row) => {
    deleteType.value = type
    deleteTarget.value = row
    deleteOpen.value = true
}

const deleteItem = () => {
    if (!deleteTarget.value || !deleteType.value) return

    deleteLoading.value = true

    let deleteRoute = ''
    if (deleteType.value === 'category') deleteRoute = route('admin.categories.destroy', deleteTarget.value.id)
    if (deleteType.value === 'banner') deleteRoute = route('admin.banners.destroy', deleteTarget.value.id)
    if (deleteType.value === 'faq') deleteRoute = route('admin.faqs.destroy', deleteTarget.value.id)

    router.delete(deleteRoute, {
        preserveScroll: true,
        onFinish: () => {
            deleteLoading.value = false
            deleteOpen.value = false
            deleteTarget.value = null
            deleteType.value = ''
        },
    })
}
</script>

<template>
    <AdminLayout title="Kategori / Banner / FAQ"
        subtitle="Kelola konten publik yang tampil di landing page dan halaman user.">
        <div class="space-y-6">
            <section class="rounded-3xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex flex-wrap gap-2">
                    <button v-for="tab in tabs" :key="tab.key" type="button"
                        class="inline-flex h-11 items-center gap-2 rounded-2xl px-4 text-sm font-semibold transition"
                        :class="activeTab === tab.key
                            ? 'bg-primary-600 text-white'
                            : 'border border-gray-200 bg-white text-gray-700 hover:border-primary-200 hover:text-primary-600'"
                        @click="activeTab = tab.key">
                        <component :is="tab.icon" class="h-4 w-4" />
                        {{ tab.label }}
                    </button>
                </div>
            </section>

            <section v-if="activeTab === 'categories'" class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
                <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-700">
                            <Plus class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="text-base font-bold text-gray-900">Tambah Kategori</p>
                            <p class="mt-1 text-sm text-gray-500">Kategori produk publik untuk katalog.</p>
                        </div>
                    </div>

                    <form class="mt-5 space-y-4" @submit.prevent="submitCategory">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Nama</label>
                            <input v-model="categoryForm.name" type="text"
                                class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Icon</label>
                            <input v-model="categoryForm.icon" type="text"
                                class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100"
                                placeholder="tent / backpack / emoji" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Deskripsi</label>
                            <textarea v-model="categoryForm.description" rows="4"
                                class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Sort Order</label>
                                <input v-model="categoryForm.sort_order" type="number" min="0"
                                    class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            </div>

                            <label
                                class="flex items-center gap-3 rounded-2xl bg-gray-50 px-4 py-3 text-sm text-gray-700 sm:mt-7">
                                <input v-model="categoryForm.is_active" type="checkbox"
                                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                                Aktif
                            </label>
                        </div>

                        <button type="submit"
                            class="inline-flex h-11 items-center rounded-2xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700"
                            :disabled="categoryForm.processing">
                            {{ categoryForm.processing ? 'Menyimpan...' : 'Simpan Kategori' }}
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-bold text-gray-900">Daftar Kategori</h3>

                    <div class="mt-5 space-y-3">
                        <div v-for="item in categoryRows" :key="item.id" class="rounded-2xl border border-gray-200 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-lg">{{ item.icon || '📁' }}</p>
                                        <p class="font-semibold text-gray-900">{{ item.name }}</p>
                                        <AppBadge :variant="item.is_active ? 'success' : 'danger'">
                                            {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                                        </AppBadge>
                                    </div>

                                    <p class="mt-2 text-sm text-gray-500">
                                        {{ item.description || 'Tanpa deskripsi.' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <button type="button"
                                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 text-xs font-semibold text-blue-700">
                                        <Pencil class="h-4 w-4" />
                                        Edit
                                    </button>

                                    <button type="button"
                                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-semibold text-red-600"
                                        @click="openDelete('category', item)">
                                        <Trash2 class="h-4 w-4" />
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="categoryRows.length === 0"
                            class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-4 py-10 text-center">
                            <p class="text-sm text-gray-500">Belum ada kategori.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section v-if="activeTab === 'banners'" class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
                <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-700">
                            <Plus class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="text-base font-bold text-gray-900">Tambah Banner</p>
                            <p class="mt-1 text-sm text-gray-500">Banner hero untuk halaman landing page.</p>
                        </div>
                    </div>

                    <form class="mt-5 space-y-4" @submit.prevent="submitBanner">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Title</label>
                            <input v-model="bannerForm.title" type="text"
                                class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Subtitle</label>
                            <textarea v-model="bannerForm.subtitle" rows="4"
                                class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Image Path</label>
                            <input v-model="bannerForm.image_path" type="text"
                                class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100"
                                placeholder="banners/banner-1.jpg" />
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Button Text</label>
                                <input v-model="bannerForm.button_text" type="text"
                                    class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Button URL</label>
                                <input v-model="bannerForm.button_url" type="text"
                                    class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Sort Order</label>
                                <input v-model="bannerForm.sort_order" type="number" min="0"
                                    class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            </div>

                            <label
                                class="flex items-center gap-3 rounded-2xl bg-gray-50 px-4 py-3 text-sm text-gray-700 sm:mt-7">
                                <input v-model="bannerForm.is_active" type="checkbox"
                                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                                Aktif
                            </label>
                        </div>

                        <button type="submit"
                            class="inline-flex h-11 items-center rounded-2xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700"
                            :disabled="bannerForm.processing">
                            {{ bannerForm.processing ? 'Menyimpan...' : 'Simpan Banner' }}
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-bold text-gray-900">Daftar Banner</h3>

                    <div class="mt-5 space-y-3">
                        <div v-for="item in bannerRows" :key="item.id" class="rounded-2xl border border-gray-200 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-gray-900">{{ item.title }}</p>
                                        <AppBadge :variant="item.is_active ? 'success' : 'danger'">
                                            {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                                        </AppBadge>
                                    </div>

                                    <p class="mt-2 text-sm text-gray-500">
                                        {{ item.subtitle || 'Tanpa subtitle.' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <button type="button"
                                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 text-xs font-semibold text-blue-700">
                                        <Pencil class="h-4 w-4" />
                                        Edit
                                    </button>

                                    <button type="button"
                                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-semibold text-red-600"
                                        @click="openDelete('banner', item)">
                                        <Trash2 class="h-4 w-4" />
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="bannerRows.length === 0"
                            class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-4 py-10 text-center">
                            <p class="text-sm text-gray-500">Belum ada banner.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section v-if="activeTab === 'faqs'" class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
                <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-700">
                            <Plus class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="text-base font-bold text-gray-900">Tambah FAQ</p>
                            <p class="mt-1 text-sm text-gray-500">FAQ publik untuk halaman user.</p>
                        </div>
                    </div>

                    <form class="mt-5 space-y-4" @submit.prevent="submitFaq">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Question</label>
                            <input v-model="faqForm.question" type="text"
                                class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Answer</label>
                            <textarea v-model="faqForm.answer" rows="6"
                                class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Sort Order</label>
                                <input v-model="faqForm.sort_order" type="number" min="0"
                                    class="h-11 w-full rounded-2xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            </div>

                            <label
                                class="flex items-center gap-3 rounded-2xl bg-gray-50 px-4 py-3 text-sm text-gray-700 sm:mt-7">
                                <input v-model="faqForm.is_active" type="checkbox"
                                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                                Aktif
                            </label>
                        </div>

                        <button type="submit"
                            class="inline-flex h-11 items-center rounded-2xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700"
                            :disabled="faqForm.processing">
                            {{ faqForm.processing ? 'Menyimpan...' : 'Simpan FAQ' }}
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-bold text-gray-900">Daftar FAQ</h3>

                    <div class="mt-5 space-y-3">
                        <div v-for="item in faqRows" :key="item.id" class="rounded-2xl border border-gray-200 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-gray-900">{{ item.question }}</p>
                                        <AppBadge :variant="item.is_active ? 'success' : 'danger'">
                                            {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                                        </AppBadge>
                                    </div>

                                    <p class="mt-2 text-sm text-gray-500">
                                        {{ item.answer || 'Tanpa jawaban.' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <button type="button"
                                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 text-xs font-semibold text-blue-700">
                                        <Pencil class="h-4 w-4" />
                                        Edit
                                    </button>

                                    <button type="button"
                                        class="inline-flex h-9 items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-semibold text-red-600"
                                        @click="openDelete('faq', item)">
                                        <Trash2 class="h-4 w-4" />
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="faqRows.length === 0"
                            class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-4 py-10 text-center">
                            <p class="text-sm text-gray-500">Belum ada FAQ.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <ConfirmModal :open="deleteOpen" title="Hapus Data"
            message="Yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan." confirm-text="Ya, Hapus"
            :loading="deleteLoading" variant="danger" @close="deleteOpen = false" @confirm="deleteItem" />
    </AdminLayout>
</template>