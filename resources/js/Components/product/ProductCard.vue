<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { Star, ShoppingCart } from 'lucide-vue-next'
import WishlistButton from '@/Components/ui/WishlistButton.vue'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
})

const imageUrl = computed(() => {
    const image =
        props.product?.images?.find((item) => item.is_primary) ||
        props.product?.images?.[0]

    return image?.image_path ? `/storage/${image.image_path}` : null
})

const isAvailable = computed(() => Number(props.product?.stock_available || 0) > 0)

const productDetailUrl = computed(() => route('products.show', props.product.slug))

const productDescription = computed(() => {
    return (
        props.product?.short_desc ||
        props.product?.description ||
        'Peralatan outdoor berkualitas untuk kebutuhan rental.'
    )
})

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}
</script>

<template>
    <div
        class="group overflow-hidden rounded-3xl border border-surface-200 bg-white shadow-soft transition duration-200 hover:-translate-y-0.5 hover:shadow-card">
        <div class="relative">
            <Link :href="productDetailUrl" class="block">
                <img v-if="imageUrl" :src="imageUrl" :alt="product.name" class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div v-else
                    class="flex aspect-[4/3] w-full items-center justify-center bg-surface-100 text-sm font-medium text-surface-400">
                    Gambar belum tersedia
                </div>
            </Link>

            <div class="absolute left-3 top-3">
                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold"
                    :class="isAvailable ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600'">
                    {{ isAvailable ? 'Tersedia' : 'Stok Habis' }}
                </span>
            </div>

            <div class="absolute right-3 top-3">
                <WishlistButton :product-id="product.id" />
            </div>
        </div>

        <div class="space-y-3 p-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-primary-600">
                    {{ product.category?.name || 'Outdoor' }}
                </p>

                <Link :href="productDetailUrl"
                    class="mt-1 line-clamp-2 block text-sm font-bold leading-6 text-surface-900 transition group-hover:text-primary-700">
                    {{ product.name }}
                </Link>

                <p class="mt-1 line-clamp-2 text-xs leading-6 text-surface-500">
                    {{ productDescription }}
                </p>
            </div>

            <div class="flex items-center justify-between text-xs text-surface-500">
                <div class="inline-flex items-center gap-1.5">
                    <Star class="h-4 w-4 fill-amber-400 text-amber-400" />
                    <span class="font-medium text-surface-700">{{ product.avg_rating || 0 }}</span>
                    <span>({{ product.review_count || 0 }})</span>
                </div>

                <span class="font-medium">Stok {{ product.stock_available || 0 }}</span>
            </div>

            <div class="flex items-end justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] text-surface-500">Mulai dari</p>
                    <p class="text-base font-extrabold text-primary-700">
                        {{ formatCurrency(product.price_per_day) }}
                    </p>
                    <p class="text-[11px] text-surface-400">/ hari</p>
                </div>

                <Link v-if="isAvailable" :href="productDetailUrl"
                    class="inline-flex h-10 items-center gap-2 rounded-2xl bg-primary-600 px-4 text-sm font-semibold text-white transition hover:bg-primary-700">
                    <ShoppingCart class="h-4 w-4" />
                    <span>Sewa</span>
                </Link>

                <button v-else type="button"
                    class="inline-flex h-10 cursor-not-allowed items-center gap-2 rounded-2xl bg-surface-100 px-4 text-sm font-semibold text-surface-400"
                    disabled>
                    <ShoppingCart class="h-4 w-4" />
                    <span>Stok Habis</span>
                </button>
            </div>
        </div>
    </div>
</template>