<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import {
    ArrowLeft,
    Save,
    Package,
    Boxes,
    Plus,
    Trash2,
} from 'lucide-vue-next'

const props = defineProps({
    packageItem: {
        type: Object,
        required: true,
    },
    products: {
        type: Array,
        default: () => [],
    },
})

const form = useForm({
    name: props.packageItem.name || '',
    description: props.packageItem.description || '',
    price_per_day: props.packageItem.price_per_day || '',
    deposit_total: props.packageItem.deposit_total || '',
    image_path: props.packageItem.image_path || '',
    is_active: !!props.packageItem.is_active,
    is_featured: !!props.packageItem.is_featured,
    items: (props.packageItem.items || []).length
        ? props.packageItem.items.map((item) => ({
            product_id: item.product_id || '',
            quantity: item.quantity || 1,
        }))
        : [
            {
                product_id: '',
                quantity: 1,
            },
        ],
    _method: 'put',
})

const addItem = () => {
    form.items.push({
        product_id: '',
        quantity: 1,
    })
}

const removeItem = (index) => {
    if (form.items.length === 1) return
    form.items.splice(index, 1)
}

const totalItemCount = computed(() => {
    return form.items.reduce((sum, item) => sum + Number(item.quantity || 0), 0)
})

const submit = () => {
    form.post(route('admin.packages.update', props.packageItem.id), {
        preserveScroll: true,
    })
}
</script>

<template>
    <AdminLayout title="Edit Package" subtitle="Perbarui paket bundling untuk katalog user.">
        <div class="space-y-5">
            <AdminPageHeader title="Edit Package"
                subtitle="Perbarui isi paket agar tetap sinkron dengan katalog dan checkout user.">
                <template #actions>
                    <Link :href="route('admin.packages.index')"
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
                            <Package class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Informasi Paket</h3>
                        </div>

                        <div class="grid gap-4">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Nama Paket</label>
                                <input v-model="form.name" type="text"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.name" class="mt-2 text-xs text-red-500">{{ form.errors.name }}</p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
                                <textarea v-model="form.description" rows="5"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.description" class="mt-2 text-xs text-red-500">{{
                                    form.errors.description }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Image Path</label>
                                <input v-model="form.image_path" type="text"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                <p v-if="form.errors.image_path" class="mt-2 text-xs text-red-500">{{
                                    form.errors.image_path }}</p>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Harga / Hari</label>
                                    <input v-model="form.price_per_day" type="number" min="0"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                    <p v-if="form.errors.price_per_day" class="mt-2 text-xs text-red-500">{{
                                        form.errors.price_per_day }}</p>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Deposit Total</label>
                                    <input v-model="form.deposit_total" type="number" min="0"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                    <p v-if="form.errors.deposit_total" class="mt-2 text-xs text-red-500">{{
                                        form.errors.deposit_total }}</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <Boxes class="h-5 w-5 text-slate-700" />
                                <h3 class="text-lg font-semibold text-slate-900">Isi Paket</h3>
                            </div>

                            <button type="button"
                                class="inline-flex h-9 items-center gap-2 rounded-xl border border-slate-200 px-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                                @click="addItem">
                                <Plus class="h-4 w-4" />
                                Tambah Item
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div v-for="(item, index) in form.items" :key="index"
                                class="grid gap-3 rounded-xl border border-slate-200 p-3 sm:grid-cols-[1fr_120px_auto]">
                                <select v-model="item.product_id"
                                    class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Pilih produk</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">
                                        {{ product.name }}
                                    </option>
                                </select>

                                <input v-model="item.quantity" type="number" min="1"
                                    class="h-10 rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />

                                <button type="button"
                                    class="inline-flex h-10 items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-sm font-medium text-red-600 transition hover:bg-red-100"
                                    @click="removeItem(index)">
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>

                        <p v-if="form.errors.items" class="mt-3 text-xs text-red-500">{{ form.errors.items }}</p>
                    </section>
                </div>

                <div class="space-y-5">
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">Status Paket</h3>
                        <p class="mt-1 text-sm text-slate-500">Atur visibilitas paket di katalog user.</p>

                        <div class="mt-4 space-y-3">
                            <label
                                class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <input v-model="form.is_active" type="checkbox"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                Paket aktif dan tampil di katalog
                            </label>

                            <label
                                class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <input v-model="form.is_featured" type="checkbox"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                Jadikan featured package
                            </label>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-900">Ringkasan</h3>

                        <div class="mt-4 space-y-3">
                            <div class="rounded-xl bg-slate-50 px-4 py-3">
                                <p class="text-xs text-slate-500">Jumlah baris item</p>
                                <p class="mt-1 text-base font-semibold text-slate-900">{{ form.items.length }}</p>
                            </div>

                            <div class="rounded-xl bg-slate-50 px-4 py-3">
                                <p class="text-xs text-slate-500">Total qty isi paket</p>
                                <p class="mt-1 text-base font-semibold text-slate-900">{{ totalItemCount }}</p>
                            </div>
                        </div>
                    </section>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="form.processing">
                            <Save class="h-4 w-4" />
                            {{ form.processing ? 'Menyimpan...' : 'Update Paket' }}
                        </button>

                        <Link :href="route('admin.packages.index')"
                            class="inline-flex h-10 items-center rounded-xl border border-slate-200 px-5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            Batal
                        </Link>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>