<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import ProductCard from '@/Components/product/ProductCard.vue'
import WishlistButton from '@/Components/ui/WishlistButton.vue'
import { Star, CalendarDays, Shield } from 'lucide-vue-next'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        default: () => [],
    },
})

const activeTab = ref('description')
const initialImage =
    props.product.images?.find((item) => item.is_primary) ||
    props.product.images?.[0] ||
    null
const activeImage = ref(initialImage)

const rentForm = useForm({
    item_type: 'product',
    product_id: props.product.id,
    package_id: null,
    quantity: 1,
    rental_start: '',
    rental_end: '',
})

const isAvailable = computed(() => Number(props.product.stock_available || 0) > 0)

const daysCount = computed(() => {
    if (!rentForm.rental_start || !rentForm.rental_end) return 0

    const start = new Date(rentForm.rental_start)
    const end = new Date(rentForm.rental_end)

    if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) return 0

    const diff = Math.round((end - start) / (1000 * 60 * 60 * 24))
    return diff + 1
})

const estimatedTotal = computed(() => {
    return Number(props.product.price_per_day || 0) * Number(rentForm.quantity || 0) * Number(daysCount.value || 0)
})

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}

const submitRent = () => {
    rentForm.post(route('cart.store'), {
        preserveScroll: true,
    })
}
</script>

<template>

    <Head :title="product.name" />

    <DefaultLayout>
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-6 text-sm text-surface-500">
                <Link :href="route('home')" class="transition hover:text-primary-600">Beranda</Link>
                <span class="mx-2">/</span>
                <Link :href="route('catalog.index')" class="transition hover:text-primary-600">Produk</Link>
                <span class="mx-2">/</span>
                <span class="text-surface-700">{{ product.name }}</span>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.02fr_0.98fr]">
                <div>
                    <div class="overflow-hidden rounded-3xl border border-surface-200 bg-white shadow-soft">
                        <img v-if="activeImage?.image_path" :src="`/storage/${activeImage.image_path}`"
                            :alt="product.name" class="aspect-[4/3] w-full object-cover" />

                        <div v-else
                            class="flex aspect-[4/3] w-full items-center justify-center bg-surface-100 text-sm font-medium text-surface-400">
                            Gambar belum tersedia
                        </div>
                    </div>

                    <div v-if="product.images?.length" class="mt-4 grid grid-cols-4 gap-3 sm:grid-cols-5">
                        <button v-for="image in product.images" :key="image.id" type="button"
                            class="overflow-hidden rounded-2xl border transition" :class="activeImage?.id === image.id
                                ? 'border-primary-500 ring-4 ring-primary-100'
                                : 'border-surface-200 hover:border-primary-200'" @click="activeImage = image">
                            <img :src="`/storage/${image.image_path}`" :alt="product.name"
                                class="aspect-square w-full object-cover" />
                        </button>
                    </div>
                </div>

                <div>
                    <div class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-primary-600">
                                    {{ product.category?.name || 'Outdoor' }}
                                </p>

                                <h1 class="mt-1 text-2xl font-bold leading-tight text-surface-900 sm:text-3xl">
                                    {{ product.name }}
                                </h1>

                                <div class="mt-3 flex flex-wrap items-center gap-4 text-sm text-surface-500">
                                    <div class="inline-flex items-center gap-1.5">
                                        <Star class="h-4 w-4 fill-amber-400 text-amber-400" />
                                        <span class="font-medium text-surface-700">{{ product.avg_rating || 0 }}</span>
                                        <span>({{ product.review_count || 0 }} ulasan)</span>
                                    </div>

                                    <span>Stok: {{ product.stock_available || 0 }} unit</span>
                                </div>
                            </div>

                            <WishlistButton :product-id="product.id" size="lg" />
                        </div>

                        <div class="mt-6 rounded-3xl border border-primary-100 bg-primary-50 p-4">
                            <p class="text-xs text-surface-500">Harga Rental</p>
                            <p class="mt-1 text-2xl font-extrabold text-primary-700">
                                {{ formatCurrency(product.price_per_day) }}
                            </p>
                            <p class="text-xs text-surface-500">/ hari</p>

                            <div class="mt-3 inline-flex items-center gap-2 text-sm text-surface-600">
                                <Shield class="h-4 w-4 text-primary-600" />
                                Deposit: {{ formatCurrency(product.deposit_amount) }}
                            </div>
                        </div>

                        <form class="mt-6 space-y-4" @submit.prevent="submitRent">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-surface-900">
                                        Tanggal Mulai
                                    </label>
                                    <input v-model="rentForm.rental_start" type="date" class="user-input" />
                                    <p v-if="rentForm.errors.rental_start" class="mt-1 text-xs text-red-500">
                                        {{ rentForm.errors.rental_start }}
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-surface-900">
                                        Tanggal Selesai
                                    </label>
                                    <input v-model="rentForm.rental_end" type="date" class="user-input" />
                                    <p v-if="rentForm.errors.rental_end" class="mt-1 text-xs text-red-500">
                                        {{ rentForm.errors.rental_end }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-surface-900">
                                    Jumlah
                                </label>
                                <input v-model="rentForm.quantity" type="number" min="1" class="user-input" />
                                <p v-if="rentForm.errors.quantity" class="mt-1 text-xs text-red-500">
                                    {{ rentForm.errors.quantity }}
                                </p>
                            </div>

                            <div class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                                <div class="flex items-center gap-2 text-sm text-surface-600">
                                    <CalendarDays class="h-4 w-4 text-primary-600" />
                                    <span>Estimasi {{ daysCount || 0 }} hari</span>
                                </div>

                                <p class="mt-2 text-sm text-surface-500">Estimasi total</p>
                                <p class="text-xl font-bold text-surface-900">
                                    {{ formatCurrency(estimatedTotal) }}
                                </p>
                            </div>

                            <button type="submit"
                                class="inline-flex h-11 w-full items-center justify-center rounded-2xl px-5 text-sm font-semibold text-white transition disabled:cursor-not-allowed disabled:bg-surface-300"
                                :class="isAvailable ? 'bg-primary-600 hover:bg-primary-700' : 'bg-surface-300'"
                                :disabled="!isAvailable || rentForm.processing">
                                {{ isAvailable ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="mt-10 rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="rounded-2xl px-4 py-2 text-sm font-semibold transition" :class="activeTab === 'description'
                        ? 'bg-primary-600 text-white'
                        : 'bg-surface-100 text-surface-700 hover:text-primary-600'"
                        @click="activeTab = 'description'">
                        Deskripsi
                    </button>

                    <button type="button" class="rounded-2xl px-4 py-2 text-sm font-semibold transition" :class="activeTab === 'specs'
                        ? 'bg-primary-600 text-white'
                        : 'bg-surface-100 text-surface-700 hover:text-primary-600'" @click="activeTab = 'specs'">
                        Spesifikasi
                    </button>

                    <button type="button" class="rounded-2xl px-4 py-2 text-sm font-semibold transition" :class="activeTab === 'reviews'
                        ? 'bg-primary-600 text-white'
                        : 'bg-surface-100 text-surface-700 hover:text-primary-600'" @click="activeTab = 'reviews'">
                        Ulasan
                    </button>
                </div>

                <div v-if="activeTab === 'description'" class="mt-6">
                    <p class="text-sm leading-7 text-surface-600">
                        {{ product.description || 'Detail produk akan ditampilkan di sini.' }}
                    </p>
                </div>

                <div v-if="activeTab === 'specs'" class="mt-6 overflow-hidden rounded-3xl border border-surface-200">
                    <div class="grid grid-cols-2 border-b border-surface-200 text-sm">
                        <div class="bg-surface-50 px-4 py-3 font-semibold text-surface-700">Berat</div>
                        <div class="px-4 py-3 text-surface-600">{{ product.weight_gram || '-' }} gram</div>
                    </div>

                    <div class="grid grid-cols-2 text-sm">
                        <div class="bg-surface-50 px-4 py-3 font-semibold text-surface-700">Kondisi</div>
                        <div class="px-4 py-3 text-surface-600">{{ product.condition || '-' }}</div>
                    </div>
                </div>

                <div v-if="activeTab === 'reviews'" class="mt-6 space-y-4">
                    <div v-for="review in product.reviews || []" :key="review.id"
                        class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold text-surface-900">
                                {{ review.user?.name || 'Pelanggan' }}
                            </p>

                            <div class="inline-flex items-center gap-1 text-sm text-amber-500">
                                <Star class="h-4 w-4 fill-current" />
                                <span>{{ review.rating }}</span>
                            </div>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-surface-600">
                            {{ review.comment || 'Pengguna belum menambahkan komentar.' }}
                        </p>
                    </div>

                    <div v-if="!product.reviews || product.reviews.length === 0"
                        class="rounded-3xl border border-dashed border-surface-300 bg-surface-50 px-6 py-10 text-center">
                        <p class="text-sm text-surface-500">Belum ada ulasan untuk produk ini.</p>
                    </div>
                </div>
            </div>

            <section v-if="relatedProducts.length > 0" class="mt-10">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="user-heading-kicker">Produk Terkait</p>
                        <h2 class="mt-1 text-2xl font-bold text-surface-900">Dari kategori yang sama</h2>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <ProductCard v-for="related in relatedProducts" :key="related.id" :product="related" />
                </div>
            </section>
        </section>
    </DefaultLayout>
</template>