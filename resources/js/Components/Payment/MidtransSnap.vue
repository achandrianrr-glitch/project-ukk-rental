<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { CreditCard, LoaderCircle, ExternalLink, ShieldCheck } from 'lucide-vue-next'

interface Props {
    clientKey: string
    snapToken: string
    onSuccessRedirect?: string
    onFailedRedirect?: string
}

const props = defineProps<Props>()

declare global {
    interface Window {
        snap: {
            pay: (
                token: string,
                callbacks?: {
                    onSuccess?: (result: unknown) => void
                    onPending?: (result: unknown) => void
                    onError?: (result: unknown) => void
                    onClose?: () => void
                }
            ) => void
        }
    }
}

const loading = ref(false)
const ready = ref(false)
const message = ref('Menyiapkan popup pembayaran Midtrans...')
const closedByUser = ref(false)

const statusText = computed(() => {
    if (loading.value) return 'Memuat Snap payment...'
    if (closedByUser.value) return 'Popup ditutup. Kamu bisa membukanya lagi.'
    if (ready.value) return 'Popup siap dibuka.'
    return message.value
})

const loadSnapScript = (): Promise<void> => {
    return new Promise((resolve, reject) => {
        const existing = document.getElementById('midtrans-snap-script')

        if (existing) {
            ready.value = true
            resolve()
            return
        }

        const script = document.createElement('script')
        script.id = 'midtrans-snap-script'
        script.src = 'https://app.sandbox.midtrans.com/snap/snap.js'
        script.setAttribute('data-client-key', props.clientKey)

        script.onload = () => {
            ready.value = true
            resolve()
        }

        script.onerror = () => {
            message.value = 'Gagal memuat Snap.js'
            reject(new Error('Gagal memuat Snap.js'))
        }

        document.body.appendChild(script)
    })
}

const pay = async () => {
    loading.value = true
    closedByUser.value = false
    message.value = 'Menyiapkan popup pembayaran Midtrans...'

    try {
        await loadSnapScript()

        message.value = 'Membuka popup pembayaran...'

        window.snap.pay(props.snapToken, {
            onSuccess: () => {
                if (props.onSuccessRedirect) {
                    window.location.href = props.onSuccessRedirect
                }
            },
            onPending: () => {
                message.value = 'Pembayaran sedang menunggu penyelesaian.'
            },
            onError: () => {
                message.value = 'Terjadi kendala saat proses pembayaran.'

                if (props.onFailedRedirect) {
                    window.location.href = props.onFailedRedirect
                }
            },
            onClose: () => {
                closedByUser.value = true
                message.value = 'Popup pembayaran ditutup. Kamu bisa membukanya lagi.'
            },
        })
    } catch (error) {
        message.value = 'Gagal membuka popup pembayaran.'
    } finally {
        loading.value = false
    }
}

onMounted(() => {
    pay()
})
</script>

<template>
    <div class="rounded-3xl border border-surface-200 bg-white p-5 shadow-soft">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-primary-50 text-primary-600">
                <LoaderCircle v-if="loading" class="h-5 w-5 animate-spin" />
                <CreditCard v-else class="h-5 w-5" />
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-sm font-bold text-surface-900">
                    Midtrans Payment
                </p>

                <p class="mt-2 text-sm leading-7 text-surface-600">
                    {{ statusText }}
                </p>

                <div class="mt-4 flex flex-wrap gap-3">
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-2xl bg-primary-600 px-4 text-sm font-semibold text-white transition hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-70"
                        :disabled="loading" @click="pay">
                        <ExternalLink class="h-4 w-4" />
                        {{ closedByUser ? 'Buka Lagi Popup' : 'Buka Popup Pembayaran' }}
                    </button>

                    <div
                        class="inline-flex items-center gap-2 rounded-2xl border border-surface-200 bg-surface-50 px-4 text-sm text-surface-600">
                        <ShieldCheck class="h-4 w-4 text-primary-600" />
                        Aman melalui Midtrans
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>