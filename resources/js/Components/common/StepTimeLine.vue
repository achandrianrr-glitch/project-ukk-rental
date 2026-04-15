<script setup>
import { computed } from 'vue'
import {
    CreditCard,
    CheckCircle2,
    PlayCircle,
    PackageCheck,
    AlertTriangle,
    XCircle,
} from 'lucide-vue-next'

const props = defineProps({
    currentStatus: {
        type: String,
        default: 'pending_payment',
    },
})

const stepMeta = {
    pending_payment: {
        label: 'Pending Payment',
        description: 'User sudah membuat pesanan dan sistem menunggu pembayaran.',
        icon: CreditCard,
    },
    confirmed: {
        label: 'Confirmed',
        description: 'Pembayaran valid dan rental sudah dikonfirmasi.',
        icon: CheckCircle2,
    },
    active: {
        label: 'Active',
        description: 'Barang sudah diambil user dan masa sewa sedang berjalan.',
        icon: PlayCircle,
    },
    returned: {
        label: 'Returned',
        description: 'Barang sudah dikembalikan dan proses rental selesai.',
        icon: PackageCheck,
    },
}

const orderedSteps = ['pending_payment', 'confirmed', 'active', 'returned']

const completedIndex = computed(() => {
    if (props.currentStatus === 'cancelled') return 0
    if (props.currentStatus === 'overdue') return 2

    const index = orderedSteps.indexOf(props.currentStatus)
    return index === -1 ? 0 : index
})

const currentVisualStatus = computed(() => {
    if (props.currentStatus === 'overdue') return 'active'
    if (props.currentStatus === 'cancelled') return 'pending_payment'
    return props.currentStatus
})

const steps = computed(() => {
    return orderedSteps.map((key, index) => {
        const isCompleted = index < completedIndex.value
        const isCurrent = key === currentVisualStatus.value
        const isUpcoming = index > completedIndex.value

        return {
            key,
            ...stepMeta[key],
            isCompleted,
            isCurrent,
            isUpcoming,
        }
    })
})

const extraState = computed(() => {
    if (props.currentStatus === 'overdue') {
        return {
            label: 'Overdue',
            description: 'Masa sewa sudah melewati tanggal kembali dan perlu ditindaklanjuti.',
            icon: AlertTriangle,
            variant: 'warning',
        }
    }

    if (props.currentStatus === 'cancelled') {
        return {
            label: 'Cancelled',
            description: 'Rental dibatalkan dan tidak dilanjutkan ke proses pengambilan barang.',
            icon: XCircle,
            variant: 'danger',
        }
    }

    return null
})

const stepCardClass = (step) => {
    if (step.isCurrent) {
        return 'border-emerald-200 bg-emerald-50'
    }

    if (step.isCompleted) {
        return 'border-sky-200 bg-sky-50'
    }

    return 'border-slate-200 bg-white'
}

const iconWrapClass = (step) => {
    if (step.isCurrent) {
        return 'bg-emerald-600 text-white'
    }

    if (step.isCompleted) {
        return 'bg-sky-600 text-white'
    }

    return 'bg-slate-100 text-slate-500'
}

const extraWrapClass = computed(() => {
    if (!extraState.value) return ''

    return extraState.value.variant === 'warning'
        ? 'border-amber-200 bg-amber-50'
        : 'border-red-200 bg-red-50'
})

const extraIconClass = computed(() => {
    if (!extraState.value) return ''

    return extraState.value.variant === 'warning'
        ? 'bg-amber-500 text-white'
        : 'bg-red-500 text-white'
})
</script>

<template>
    <div class="space-y-3">
        <div v-for="(step, index) in steps" :key="step.key" class="relative">
            <div v-if="index !== steps.length - 1"
                class="absolute left-5 top-12 h-[calc(100%-8px)] w-0.5 bg-slate-200" />

            <div class="relative rounded-3xl border p-4 shadow-sm transition" :class="stepCardClass(step)">
                <div class="flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl"
                        :class="iconWrapClass(step)">
                        <component :is="step.icon" class="h-4 w-4" />
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-slate-900">{{ step.label }}</p>

                            <span v-if="step.isCurrent"
                                class="rounded-full bg-emerald-600 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-white">
                                Current
                            </span>

                            <span v-else-if="step.isCompleted"
                                class="rounded-full bg-sky-600 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-white">
                                Done
                            </span>

                            <span v-else
                                class="rounded-full bg-slate-200 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-600">
                                Upcoming
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            {{ step.description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="extraState" class="rounded-3xl border p-4 shadow-sm" :class="extraWrapClass">
            <div class="flex items-start gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl" :class="extraIconClass">
                    <component :is="extraState.icon" class="h-4 w-4" />
                </div>

                <div>
                    <p class="text-sm font-bold text-slate-900">{{ extraState.label }}</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        {{ extraState.description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>