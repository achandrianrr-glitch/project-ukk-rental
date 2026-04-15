<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { computed, onMounted } from 'vue'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'
import MidtransSnap from '@/Components/Payment/MidtransSnap.vue'
import { useSmartPolling } from '@/composables/useSmartPolling'
import { CreditCard, ShieldCheck, Clock3, XCircle, RefreshCcw } from 'lucide-vue-next'

interface Payment {
    id: number
    status: string
    snap_token: string | null
}

interface Rental {
    rental_code: string
}

const props = defineProps<{
    rental: Rental
    payment: Payment
    midtransClientKey: string
}>()

const terminalStatuses = ['paid', 'failed', 'expired', 'refunded']
const isTerminal = computed(() => terminalStatuses.includes(props.payment.status))

const statusMeta = computed(() => {
    switch (props.payment.status) {
        case 'paid':
            return {
                label: 'Pembayaran Berhasil',
                badgeClass: 'bg-emerald-100 text-emerald-700',
                panelClass: 'border-emerald-200 bg-emerald-50',
                icon: ShieldCheck,
                description: 'Pembayaran sudah diterima dan pesanan kamu sedang diproses.',
            }
        case 'pending':
            return {
                label: 'Menunggu Pembayaran',
                badgeClass: 'bg-amber-100 text-amber-700',
                panelClass: 'border-amber-200 bg-amber-50',
                icon: Clock3,
                description: 'Selesaikan pembayaran agar rental bisa segera diproses.',
            }
        case 'expired':
            return {
                label: 'Pembayaran Kedaluwarsa',
                badgeClass: 'bg-amber-100 text-amber-700',
                panelClass: 'border-amber-200 bg-amber-50',
                icon: RefreshCcw,
                description: 'Waktu pembayaran habis. Silakan lakukan pembayaran ulang dari detail rental.',
            }
        case 'failed':
            return {
                label: 'Pembayaran Gagal',
                badgeClass: 'bg-red-100 text-red-600',
                panelClass: 'border-red-200 bg-red-50',
                icon: XCircle,
                description: 'Pembayaran belum berhasil. Kamu bisa mencoba lagi dari detail rental.',
            }
        case 'refunded':
            return {
                label: 'Pembayaran Dikembalikan',
                badgeClass: 'bg-surface-200 text-surface-700',
                panelClass: 'border-surface-200 bg-surface-50',
                icon: RefreshCcw,
                description: 'Pembayaran telah direfund sesuai proses yang berlaku.',
            }
        default:
            return {
                label: props.payment.status,
                badgeClass: 'bg-surface-200 text-surface-700',
                panelClass: 'border-surface-200 bg-surface-50',
                icon: CreditCard,
                description: 'Status pembayaran sedang diperbarui.',
            }
    }
})

const poller = useSmartPolling(async () => {
    router.reload({
        only: ['payment', 'rental'],
        onSuccess: (page) => {
            const payment = (page.props as any).payment as Payment
            if (!payment) return

            if (payment.status === 'paid') {
                window.location.href = route('payment.success')
            }

            if (['failed', 'expired', 'refunded'].includes(payment.status)) {
                window.location.href = route('payment.failed')
            }
        },
    })

    return false
})

onMounted(() => {
    if (!isTerminal.value) {
        poller.start()
    }
})
</script>

<template>

    <Head title="Pembayaran" />

    <DefaultLayout>
        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="user-heading-kicker">Pembayaran</p>
                <h1 class="user-page-title">Selesaikan pembayaran rental kamu</h1>
                <p class="user-page-desc">
                    Lanjutkan pembayaran untuk menyelesaikan proses rental dan menunggu verifikasi sistem.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
                <aside class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                    <h2 class="text-lg font-bold text-surface-900">Informasi Pembayaran</h2>

                    <div class="mt-5 space-y-4">
                        <div class="rounded-3xl border border-surface-200 bg-surface-50 p-4">
                            <p class="text-xs text-surface-500">Kode Rental</p>
                            <p class="mt-1 text-base font-bold text-surface-900">
                                {{ rental.rental_code }}
                            </p>
                        </div>

                        <div class="rounded-3xl border p-4" :class="statusMeta.panelClass">
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/70 text-primary-700">
                                    <component :is="statusMeta.icon" class="h-5 w-5" />
                                </div>

                                <div class="min-w-0">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold"
                                        :class="statusMeta.badgeClass">
                                        {{ statusMeta.label }}
                                    </span>

                                    <p class="mt-3 text-sm leading-7 text-surface-700">
                                        {{ statusMeta.description }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-primary-100 bg-primary-50 p-4">
                            <p class="text-sm leading-7 text-surface-700">
                                Setelah pembayaran berhasil, sistem akan memperbarui status secara otomatis dan kamu
                                akan diarahkan ke halaman sukses pembayaran.
                            </p>
                        </div>
                    </div>
                </aside>

                <div class="space-y-4">
                    <div class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft sm:p-6">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary-50 text-primary-600">
                                <CreditCard class="h-5 w-5" />
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-surface-900">Payment Gateway</h2>
                                <p class="mt-1 text-sm text-surface-500">
                                    Popup pembayaran Midtrans akan dibuka secara otomatis.
                                </p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <MidtransSnap v-if="payment.snap_token && !isTerminal" :client-key="midtransClientKey"
                                :snap-token="payment.snap_token" :on-success-redirect="route('payment.success')"
                                :on-failed-redirect="route('payment.failed')" />

                            <div v-else
                                class="rounded-3xl border border-surface-200 bg-surface-50 p-5 text-sm leading-7 text-surface-600">
                                Tidak ada popup pembayaran yang perlu dibuka untuk status saat ini.
                            </div>
                        </div>
                    </div>

                    <div v-if="payment.status === 'expired'"
                        class="rounded-3xl border border-amber-200 bg-amber-50 p-4 text-sm leading-7 text-amber-800">
                        Pembayaran kedaluwarsa. Silakan lakukan pembayaran ulang dari detail rental.
                    </div>
                </div>
            </div>
        </section>
    </DefaultLayout>
</template>