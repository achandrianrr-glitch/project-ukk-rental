<script setup>
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import {
    ArrowLeft,
    ImagePlus,
    Save,
    PackageCheck,
    Sparkles,
} from 'lucide-vue-next'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
})

const currentImage =
    props.product?.images?.find((image) => image.is_primary) ||
    props.product?.images?.[0] ||
    null

const preview = ref(currentImage?.image_path ? `/storage/${currentImage.image_path}` : null)
const isDragging = ref(false)

const form = useForm({
    category_id: props.product.category_id ?? '',
    name: props.product.name ?? '',
    sku: props.product.sku ?? '',
    description: props.product.description ?? '',
    short_desc: props.product.short_desc ?? '',
    price_per_day: props.product.price_per_day ?? '',
    deposit_amount: props.product.deposit_amount ?? '',
    stock_total: props.product.stock_total ?? '',
    stock_available: props.product.stock_available ?? '',
    weight_gram: props.product.weight_gram ?? '',
    condition: props.product.condition ?? 'good',
    condition_notes: props.product.condition_notes ?? '',
    is_active: !!props.product.is_active,
    is_featured: !!props.product.is_featured,
    image: null,
    _method: 'put',
})

const onImageChange = (event) => {
    const file = event.target.files?.[0] || null
    form.image = file

    if (file) {
        preview.value = URL.createObjectURL(file)
    }
}

const onDrop = (event) => {
    event.preventDefault()
    isDragging.value = false

    const file = event.dataTransfer?.files?.[0] || null
    form.image = file

    if (file) {
        preview.value = URL.createObjectURL(file)
    }
}

const estimatedBadge = computed(() => {
    if (form.stock_total === '' || form.stock_available === '') {
        return 'Isi stok total dan stok tersedia.'
    }

    return `${form.stock_available}/${form.stock_total} unit siap disewakan`
})

const submit = () => {
    form.post(route('admin.products.update', props.product.id), {
        forceFormData: true,
        preserveScroll: true,
    })
}
</script>

<template>
    <AdminLayout title="Edit Product" subtitle="Perbarui produk yang tampil di katalog user.">
        <div class="space-y-5">
            <AdminPageHeader title="Edit Product"
                subtitle="Perbarui data produk agar tetap sinkron dengan katalog user.">
                <template #actions>
                    <Link :href="route('admin.products.index')"
                        class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        <ArrowLeft class="h-4 w-4" />
                        Kembali
                    </Link>
                </template>
            </AdminPageHeader>

            <form class="grid gap-5 xl:grid-cols-[1.05fr_0.95fr]" @submit.prevent="submit">
                <div class="space-y-5">
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-4 flex items-center gap-2">
                            <Sparkles class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Informasi Utama</h3>
                        </div>

                        <div class="grid gap-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Kategori</label>
                                    <select v-model="form.category_id"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100">
                                        <option value="">Pilih kategori</option>
                                        <option v-for="item in categories" :key="item.id" :value="item.id">
                                            {{ item.name }}
                                        </option>
                                    </select>
                                    <p v-if="form.errors.category_id" class="mt-2 text-xs text-red-500">
                                        {{ form.errors.category_id }}
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">SKU</label>
                                    <input v-model="form.sku" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                    <p v-if="form.errors.sku" class="mt-2 text-xs text-red-500">
                                        {{ form.errors.sku }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Nama Produk</label>
                                <input v-model="form.name" type="text"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.name" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.name }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Short Description</label>
                                <textarea v-model="form.short_desc" rows="3"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"></textarea>
                                <p v-if="form.errors.short_desc" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.short_desc }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi Lengkap</label>
                                <textarea v-model="form.description" rows="6"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"></textarea>
                                <p v-if="form.errors.description" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.description }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-4 flex items-center gap-2">
                            <PackageCheck class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Harga, Stok, dan Kondisi</h3>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Harga / Hari</label>
                                <input v-model="form.price_per_day" type="number" min="0"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.price_per_day" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.price_per_day }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Deposit</label>
                                <input v-model="form.deposit_amount" type="number" min="0"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.deposit_amount" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.deposit_amount }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Stok Total</label>
                                <input v-model="form.stock_total" type="number" min="0"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.stock_total" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.stock_total }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Stok Tersedia</label>
                                <input v-model="form.stock_available" type="number" min="0"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.stock_available" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.stock_available }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Berat (gram)</label>
                                <input v-model="form.weight_gram" type="number" min="0"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.weight_gram" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.weight_gram }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Kondisi</label>
                                <select v-model="form.condition"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100">
                                    <option value="excellent">Excellent</option>
                                    <option value="good">Good</option>
                                    <option value="fair">Fair</option>
                                </select>
                                <p v-if="form.errors.condition" class="mt-2 text-xs text-red-500">
                                    {{ form.errors.condition }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="mb-2 block text-sm font-medium text-slate-700">Catatan Kondisi</label>
                            <textarea v-model="form.condition_notes" rows="3"
                                class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"></textarea>
                            <p v-if="form.errors.condition_notes" class="mt-2 text-xs text-red-500">
                                {{ form.errors.condition_notes }}
                            </p>
                        </div>
                    </section>
                </div>

                <div class="space-y-5">
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-4 flex items-center gap-2">
                            <ImagePlus class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Gambar Utama</h3>
                        </div>

                        <div class="rounded-2xl border-2 border-dashed p-4 transition"
                            :class="isDragging ? 'border-blue-400 bg-blue-50' : 'border-slate-300 bg-slate-50'"
                            @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false"
                            @drop="onDrop">
                            <div v-if="preview" class="overflow-hidden rounded-xl">
                                <img :src="preview" alt="Preview" class="aspect-[4/3] w-full object-cover" />
                            </div>

                            <div v-else class="py-10 text-center">
                                <div
                                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-white text-slate-700 shadow-sm">
                                    <ImagePlus class="h-5 w-5" />
                                </div>

                                <p class="mt-4 text-sm font-semibold text-slate-900">Drag & drop gambar di sini</p>
                                <p class="mt-1 text-xs text-slate-500">Atau pilih file JPG/PNG maksimal 4MB</p>
                            </div>

                            <input type="file" accept="image/*" class="mt-4 block w-full text-sm text-slate-600"
                                @change="onImageChange" />
                        </div>

                        <p v-if="form.errors.image" class="mt-2 text-xs text-red-500">
                            {{ form.errors.image }}
                        </p>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">Status Produk</h3>
                        <p class="mt-1 text-sm text-slate-500">Perbarui visibilitas dan status unggulan produk.</p>

                        <div class="mt-4 space-y-3">
                            <label
                                class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <input v-model="form.is_active" type="checkbox"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                Produk aktif dan tampil di katalog
                            </label>

                            <label
                                class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <input v-model="form.is_featured" type="checkbox"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                Jadikan featured product
                            </label>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <p class="text-xs font-medium text-slate-500">Ringkasan stok</p>
                                <p class="mt-2 text-sm font-semibold text-slate-900">{{ estimatedBadge }}</p>
                            </div>
                        </div>
                    </section>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="form.processing">
                            <Save class="h-4 w-4" />
                            {{ form.processing ? 'Menyimpan...' : 'Update Produk' }}
                        </button>

                        <Link :href="route('admin.products.index')"
                            class="inline-flex h-10 items-center rounded-xl border border-slate-200 px-5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            Batal
                        </Link>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>