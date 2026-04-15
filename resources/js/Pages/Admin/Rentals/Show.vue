<script setup>
import { computed, ref } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import AppBadge from '@/Components/ui/AppBadge.vue'
import ConfirmModal from '@/Components/ui/ConfirmModal.vue'
import StepTimeline from '@/Components/common/StepTimeLine.vue'
import {
    ArrowLeft,
    Check,
    Play,
    RotateCcw,
    User,
    Shield,
    ReceiptText,
    Wallet,
    CreditCard,
    Save,
} from 'lucide-vue-next'

const props = defineProps({
    rental: {
        type: Object,
        default: () => ({
            id: null,
            rental_code: '-',
            status: 'pending_payment',
            created_at: null,
            rental_start: null,
            rental_end: null,
            subtotal: 0,
            discount_amount: 0,
            deposit_total: 0,
            late_fee: 0,
            grand_total: 0,
            user: null,
            items: [],
            guarantee: null,
            payment: null,
        }),
    },
})

const actionLoading = ref(false)
const openConfirmModal = ref(false)
const openActivateModal = ref(false)
const openReturnModal = ref(false)
const openGuaranteeModal = ref(false)

const guaranteeForm = useForm({
    type: props.rental.guarantee?.type || 'ktp',
    ktp_name: props.rental.guarantee?.ktp_name || '',
    ktp_number: props.rental.guarantee?.ktp_number || '',
    item_name: props.rental.guarantee?.item_name || '',
    item_description: props.rental.guarantee?.item_description || '',
})

const statusVariant = computed(() => {
    const value = props.rental.status

    if (value === 'pending_payment') return 'warning'
    if (value === 'confirmed') return 'info'
    if (value === 'active') return 'primary'
    if (value === 'returned') return 'success'
    if (value === 'cancelled' || value === 'overdue') return 'danger'
    return 'default'
})

const paymentVariant = computed(() => {
    const value = props.rental.payment?.status

    if (value === 'paid') return 'success'
    if (value === 'pending') return 'warning'
    if (value === 'refunded') return 'info'
    return 'danger'
})

const statusLabel = computed(() => {
    const map = {
        pending_payment: 'Pending Payment',
        confirmed: 'Confirmed',
        active: 'Active',
        returned: 'Returned',
        cancelled: 'Cancelled',
        overdue: 'Overdue',
    }

    return map[props.rental.status] || props.rental.status || '-'
})

const canManageGuarantee = computed(() => {
    return ['confirmed', 'active', 'overdue', 'returned'].includes(props.rental.status)
})

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value || 0))
}

const formatDate = (value) => {
    if (!value) return '-'
    return new Date(value).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    })
}

const formatDateTime = (value) => {
    if (!value) return '-'
    return new Date(value).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}

const openGuaranteeForm = () => {
    guaranteeForm.type = props.rental.guarantee?.type || 'ktp'
    guaranteeForm.ktp_name = props.rental.guarantee?.ktp_name || ''
    guaranteeForm.ktp_number = props.rental.guarantee?.ktp_number || ''
    guaranteeForm.item_name = props.rental.guarantee?.item_name || ''
    guaranteeForm.item_description = props.rental.guarantee?.item_description || ''
    guaranteeForm.clearErrors()
    openGuaranteeModal.value = true
}

const saveGuarantee = () => {
    guaranteeForm.post(route('admin.rentals.guarantee.save', props.rental.id), {
        preserveScroll: true,
        onSuccess: () => {
            openGuaranteeModal.value = false
        },
    })
}

const confirmRental = () => {
    actionLoading.value = true

    router.post(
        route('admin.rentals.confirm', props.rental.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openConfirmModal.value = false
            },
        }
    )
}

const activateRental = () => {
    actionLoading.value = true

    router.post(
        route('admin.rentals.activate', props.rental.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openActivateModal.value = false
            },
        }
    )
}

const processReturn = () => {
    actionLoading.value = true

    router.post(
        route('admin.rentals.return', props.rental.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                actionLoading.value = false
                openReturnModal.value = false
            },
        }
    )
}
</script>

<template>
    <AdminLayout title="Detail Rental" subtitle="Detail penuh rental, payment, jaminan, dan item.">
        <div class="space-y-5">
            <AdminPageHeader title="Detail Rental"
                subtitle="Gunakan halaman ini sebagai pusat detail operasional rental.">
                <template #actions>
                    <Link :href="route('admin.rentals.index')"
                        class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        <ArrowLeft class="h-4 w-4" />
                        Kembali
                    </Link>
                </template>
            </AdminPageHeader>

            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-2xl font-semibold text-slate-900">{{ rental.rental_code }}</h2>

                            <AppBadge :variant="statusVariant">
                                {{ statusLabel }}
                            </AppBadge>

                            <AppBadge v-if="rental.payment" :variant="paymentVariant">
                                Payment: {{ rental.payment.status || '-' }}
                            </AppBadge>
                        </div>

                        <p class="mt-2 text-sm text-slate-500">
                            Dibuat {{ formatDateTime(rental.created_at) }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button v-if="canManageGuarantee" type="button"
                            class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                            @click="openGuaranteeForm">
                            <Shield class="h-4 w-4" />
                            {{ rental.guarantee ? 'Edit Jaminan' : 'Input Jaminan' }}
                        </button>

                        <button v-if="rental.status === 'pending_payment' && rental.payment?.status !== 'paid'"
                            type="button"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                            @click="openConfirmModal = true">
                            <Check class="h-4 w-4" />
                            Confirm
                        </button>

                        <button v-if="rental.status === 'confirmed'" type="button"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-emerald-600 px-4 text-sm font-medium text-white transition hover:bg-emerald-700"
                            @click="openActivateModal = true">
                            <Play class="h-4 w-4" />
                            Activate
                        </button>

                        <button v-if="['active', 'overdue'].includes(rental.status)" type="button"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-amber-500 px-4 text-sm font-medium text-white transition hover:bg-amber-600"
                            @click="openReturnModal = true">
                            <RotateCcw class="h-4 w-4" />
                            Return
                        </button>
                    </div>
                </div>
            </section>

            <div class="grid gap-4 xl:grid-cols-[0.95fr_1.05fr]">
                <div class="space-y-4">
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex items-center gap-2">
                            <ReceiptText class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Timeline Status</h3>
                        </div>

                        <StepTimeline :current-status="rental.status" />
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex items-center gap-2">
                            <User class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Informasi Penyewa</h3>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Nama</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.user?.name || '-' }}</p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Email</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.user?.email || '-' }}</p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Telepon</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.user?.phone || '-' }}</p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Periode Sewa</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ formatDate(rental.rental_start) }} - {{ formatDate(rental.rental_end) }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex items-center gap-2">
                            <Shield class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Jaminan</h3>
                        </div>

                        <div v-if="rental.guarantee" class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Tipe</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.guarantee.type || '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Status</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ rental.guarantee.is_returned ? 'Sudah Returned' : 'Sudah Diterima' }}
                                </p>
                            </div>

                            <div v-if="rental.guarantee.type === 'ktp'" class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Nama KTP</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.guarantee.ktp_name || '-'
                                    }}</p>
                            </div>

                            <div v-if="rental.guarantee.type === 'ktp'" class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Nomor KTP</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.guarantee.ktp_number ||
                                    '-' }}</p>
                            </div>

                            <div v-if="rental.guarantee.type === 'barang'" class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Nama Barang</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.guarantee.item_name ||
                                    '-' }}</p>
                            </div>

                            <div v-if="rental.guarantee.type === 'barang'"
                                class="rounded-xl bg-slate-50 p-3 sm:col-span-2">
                                <p class="text-xs text-slate-500">Deskripsi Barang</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{
                                    rental.guarantee.item_description || '-' }}
                                </p>
                            </div>
                        </div>

                        <div v-else
                            class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                            <p class="text-sm text-slate-500">Jaminan belum diinput. Rental belum boleh di-activate.</p>
                        </div>
                    </section>
                </div>

                <div class="space-y-4">
                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex items-center gap-2">
                            <Wallet class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Ringkasan Pembayaran</h3>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 text-sm">
                                <span class="text-slate-500">Subtotal</span>
                                <span class="font-semibold text-slate-900">{{ formatCurrency(rental.subtotal) }}</span>
                            </div>

                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 text-sm">
                                <span class="text-slate-500">Diskon</span>
                                <span class="font-semibold text-slate-900">{{ formatCurrency(rental.discount_amount)
                                    }}</span>
                            </div>

                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 text-sm">
                                <span class="text-slate-500">Deposit</span>
                                <span class="font-semibold text-slate-900">{{ formatCurrency(rental.deposit_total)
                                    }}</span>
                            </div>

                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 text-sm">
                                <span class="text-slate-500">Late Fee</span>
                                <span class="font-semibold text-slate-900">{{ formatCurrency(rental.late_fee) }}</span>
                            </div>

                            <div class="flex items-center justify-between rounded-xl bg-blue-50 px-4 py-3 text-sm">
                                <span class="font-semibold text-slate-900">Grand Total</span>
                                <span class="text-base font-bold text-slate-900">{{ formatCurrency(rental.grand_total)
                                    }}</span>
                            </div>

                            <div v-if="rental.payment" class="rounded-xl border border-slate-200 p-4">
                                <div class="mb-2 flex items-center gap-2">
                                    <CreditCard class="h-4 w-4 text-slate-700" />
                                    <p class="text-sm font-semibold text-slate-900">Payment</p>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p class="text-xs text-slate-500">Payment Code</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-900">{{
                                            rental.payment.payment_code || '-'
                                            }}</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p class="text-xs text-slate-500">Method</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-900">{{
                                            rental.payment.payment_method || '-'
                                            }}</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p class="text-xs text-slate-500">Status</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ rental.payment.status ||
                                            '-' }}</p>
                                    </div>

                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p class="text-xs text-slate-500">Paid At</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-900">{{
                                            formatDateTime(rental.payment.paid_at) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex items-center gap-2">
                            <ReceiptText class="h-5 w-5 text-slate-700" />
                            <h3 class="text-lg font-semibold text-slate-900">Item Rental</h3>
                        </div>

                        <div class="space-y-3">
                            <div v-for="item in rental.items || []" :key="item.id"
                                class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ item.product_name ||
                                            '-' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ item.item_type === 'product' ? 'Produk' : 'Paket' }} • Qty {{
                                            item.quantity }}
                                        </p>
                                    </div>

                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ formatCurrency(item.subtotal) }}
                                    </p>
                                </div>
                            </div>

                            <div v-if="!rental.items || rental.items.length === 0"
                                class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                                <p class="text-sm text-slate-500">Belum ada item rental.</p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>

        <div v-if="openGuaranteeModal"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/60 p-4">
            <div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">
                        {{ rental.guarantee ? 'Edit Jaminan' : 'Input Jaminan' }}
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Jaminan harus diinput sebelum rental di-activate.
                    </p>
                </div>

                <div class="space-y-4 px-5 py-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Tipe Jaminan</label>
                        <select v-model="guaranteeForm.type"
                            class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100">
                            <option value="ktp">KTP</option>
                            <option value="barang">Barang</option>
                        </select>
                    </div>

                    <template v-if="guaranteeForm.type === 'ktp'">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Nama KTP</label>
                            <input v-model="guaranteeForm.ktp_name" type="text"
                                class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                            <p v-if="guaranteeForm.errors.ktp_name" class="mt-2 text-xs text-red-500">
                                {{ guaranteeForm.errors.ktp_name }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Nomor KTP</label>
                            <input v-model="guaranteeForm.ktp_number" type="text"
                                class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                            <p v-if="guaranteeForm.errors.ktp_number" class="mt-2 text-xs text-red-500">
                                {{ guaranteeForm.errors.ktp_number }}
                            </p>
                        </div>
                    </template>

                    <template v-else>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Nama Barang Jaminan</label>
                            <input v-model="guaranteeForm.item_name" type="text"
                                class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                            <p v-if="guaranteeForm.errors.item_name" class="mt-2 text-xs text-red-500">
                                {{ guaranteeForm.errors.item_name }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi Barang</label>
                            <textarea v-model="guaranteeForm.item_description" rows="4"
                                class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"></textarea>
                        </div>
                    </template>

                    <p v-if="guaranteeForm.errors.guarantee" class="text-xs text-red-500">
                        {{ guaranteeForm.errors.guarantee }}
                    </p>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-200 px-5 py-4">
                    <button type="button"
                        class="inline-flex h-10 items-center rounded-xl border border-slate-200 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        @click="openGuaranteeModal = false">
                        Batal
                    </button>

                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="guaranteeForm.processing" @click="saveGuarantee">
                        <Save class="h-4 w-4" />
                        {{ guaranteeForm.processing ? 'Menyimpan...' : 'Simpan Jaminan' }}
                    </button>
                </div>
            </div>
        </div>

        <ConfirmModal :open="openConfirmModal" title="Konfirmasi Rental Manual"
            message="Gunakan ini hanya untuk flow manual. Midtrans sukses seharusnya otomatis confirmed."
            confirm-text="Ya, Confirm" :loading="actionLoading" variant="primary" @close="openConfirmModal = false"
            @confirm="confirmRental" />

        <ConfirmModal :open="openActivateModal" title="Aktifkan Rental"
            message="Pastikan jaminan sudah diterima sebelum activate." confirm-text="Ya, Activate"
            :loading="actionLoading" variant="primary" @close="openActivateModal = false" @confirm="activateRental" />

        <ConfirmModal :open="openReturnModal" title="Proses Return"
            message="Pastikan barang sudah lengkap dan dicek sebelum return." confirm-text="Ya, Return"
            :loading="actionLoading" variant="success" @close="openReturnModal = false" @confirm="processReturn" />
    </AdminLayout>
</template>