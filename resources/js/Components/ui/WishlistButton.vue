<script setup>
import { computed, ref } from 'vue'
import { Heart, LoaderCircle } from 'lucide-vue-next'
import { useAuthStore } from '@/stores/auth'
import { useWishlistStore } from '@/stores/wishlist'

const props = defineProps({
    productId: {
        type: [Number, String],
        required: true,
    },
    size: {
        type: String,
        default: 'md',
    },
    iconOnly: {
        type: Boolean,
        default: true,
    },
})

const authStore = useAuthStore()
const wishlistStore = useWishlistStore()
const loading = ref(false)

const isActive = computed(() => wishlistStore.isWishlisted(props.productId))

const sizeClass = computed(() => {
    if (props.size === 'sm') return 'h-8 w-8'
    if (props.size === 'lg') return 'h-11 w-11'
    return 'h-9 w-9'
})

const iconClass = computed(() => {
    if (props.size === 'sm') return 'h-4 w-4'
    if (props.size === 'lg') return 'h-5 w-5'
    return 'h-[18px] w-[18px]'
})

const buttonClass = computed(() => {
    if (isActive.value) {
        return 'border-primary-200 bg-primary-50 text-primary-700 shadow-sm'
    }

    return 'border-surface-200 bg-white text-surface-500 hover:border-primary-200 hover:bg-primary-50/60 hover:text-primary-700'
})

const toggleWishlist = async () => {
    if (!authStore.isLoggedIn) {
        window.location.href = route('login')
        return
    }

    if (loading.value) return

    loading.value = true

    try {
        await wishlistStore.toggle(props.productId)
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <button type="button" :aria-label="isActive ? 'Hapus dari wishlist' : 'Tambah ke wishlist'" :class="[
        sizeClass,
        buttonClass,
        'inline-flex items-center justify-center rounded-full border transition duration-200 disabled:cursor-not-allowed disabled:opacity-70',
    ]" :disabled="loading" @click.prevent.stop="toggleWishlist">
        <LoaderCircle v-if="loading" :class="[iconClass, 'animate-spin']" />

        <Heart v-else :class="[iconClass, isActive ? 'fill-current' : '']" />
    </button>
</template>