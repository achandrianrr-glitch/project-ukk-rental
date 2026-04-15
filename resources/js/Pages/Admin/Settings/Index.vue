<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminPageHeader from '@/Components/admin/AdminPageHeader.vue'
import {
    Settings,
    Store,
    Phone,
    Globe,
    Clock,
    Save,
} from 'lucide-vue-next'

const props = defineProps({
    settings: {
        type: Object,
        default: () => ({}),
    },
})

const activeTab = ref('general')

const tabs = [
    { key: 'general', label: 'General', icon: Settings },
    { key: 'contact', label: 'Contact', icon: Phone },
    { key: 'store', label: 'Store', icon: Store },
    { key: 'social', label: 'Social', icon: Globe },
    { key: 'operational', label: 'Operational', icon: Clock },
]

const form = useForm({
    app_name: props.settings.app_name || '',
    app_tagline: props.settings.app_tagline || '',
    app_logo: props.settings.app_logo || '',

    store_address: props.settings.store_address || '',
    store_phone: props.settings.store_phone || '',
    store_email: props.settings.store_email || '',
    wa_number: props.settings.wa_number || '',
    wa_greeting: props.settings.wa_greeting || '',

    store_lat: props.settings.store_lat || '',
    store_lng: props.settings.store_lng || '',
    opening_hours: props.settings.opening_hours || '',
    bank_name: props.settings.bank_name || '',
    bank_account: props.settings.bank_account || '',
    bank_holder: props.settings.bank_holder || '',

    instagram_url: props.settings.instagram_url || '',
    facebook_url: props.settings.facebook_url || '',
    tiktok_url: props.settings.tiktok_url || '',

    late_fee_multiplier: props.settings.late_fee_multiplier || '1.5',
    low_stock_threshold: props.settings.low_stock_threshold || '2',
    cart_expire_hours: props.settings.cart_expire_hours || '4',
})

const submit = () => {
    form.post(route('admin.settings.update'), {
        preserveScroll: true,
    })
}
</script>

<template>
    <AdminLayout title="Settings" subtitle="Pengaturan inti aplikasi, toko, dan operasional rental.">
        <div class="space-y-5">
            <AdminPageHeader title="Kelola Settings"
                subtitle="Gunakan halaman ini untuk pengaturan inti yang benar-benar dipakai sistem.">
                <template #actions>
                    <button type="button"
                        class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        :disabled="form.processing" @click="submit">
                        <Save class="h-4 w-4" />
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Settings' }}
                    </button>
                </template>
            </AdminPageHeader>

            <div class="grid gap-5 xl:grid-cols-[240px_1fr]">
                <aside class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
                    <div class="space-y-2">
                        <button v-for="tab in tabs" :key="tab.key" type="button"
                            class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm transition"
                            :class="activeTab === tab.key
                                ? 'bg-blue-600 text-white'
                                : 'text-slate-700 hover:bg-slate-50'" @click="activeTab = tab.key">
                            <component :is="tab.icon" class="h-4 w-4" />
                            {{ tab.label }}
                        </button>
                    </div>
                </aside>

                <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <form class="space-y-6" @submit.prevent="submit">
                        <div v-if="activeTab === 'general'" class="space-y-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">General</h3>
                                <p class="mt-1 text-sm text-slate-500">Brand utama aplikasi dan identitas sistem.</p>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">App Name</label>
                                    <input v-model="form.app_name" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Tagline</label>
                                    <input v-model="form.app_tagline" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Logo Path</label>
                                <input v-model="form.app_logo" type="text"
                                    class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                                    placeholder="logos/app-logo.png" />
                            </div>
                        </div>

                        <div v-if="activeTab === 'contact'" class="space-y-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Contact</h3>
                                <p class="mt-1 text-sm text-slate-500">Kontak utama yang terlihat oleh user.</p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Store Address</label>
                                <textarea v-model="form.store_address" rows="4"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Store Phone</label>
                                    <input v-model="form.store_phone" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Store Email</label>
                                    <input v-model="form.store_email" type="email"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">WhatsApp Number</label>
                                    <input v-model="form.wa_number" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">WhatsApp
                                        Greeting</label>
                                    <input v-model="form.wa_greeting" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>
                            </div>
                        </div>

                        <div v-if="activeTab === 'store'" class="space-y-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Store</h3>
                                <p class="mt-1 text-sm text-slate-500">Lokasi toko, jam buka, dan rekening utama.</p>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Latitude</label>
                                    <input v-model="form.store_lat" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Longitude</label>
                                    <input v-model="form.store_lng" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Opening Hours</label>
                                <textarea v-model="form.opening_hours" rows="5"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100"
                                    placeholder='{"senin":"08:00-20:00","selasa":"08:00-20:00"}' />
                            </div>

                            <div class="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Bank Name</label>
                                    <input v-model="form.bank_name" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Bank Account</label>
                                    <input v-model="form.bank_account" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Bank Holder</label>
                                    <input v-model="form.bank_holder" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>
                            </div>
                        </div>

                        <div v-if="activeTab === 'social'" class="space-y-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Social</h3>
                                <p class="mt-1 text-sm text-slate-500">Link sosial media yang dipakai di halaman user.
                                </p>
                            </div>

                            <div class="grid gap-4">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Instagram URL</label>
                                    <input v-model="form.instagram_url" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Facebook URL</label>
                                    <input v-model="form.facebook_url" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">TikTok URL</label>
                                    <input v-model="form.tiktok_url" type="text"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>
                            </div>
                        </div>

                        <div v-if="activeTab === 'operational'" class="space-y-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Operational</h3>
                                <p class="mt-1 text-sm text-slate-500">Pengaturan inti flow rental dan stok.</p>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Late Fee
                                        Multiplier</label>
                                    <input v-model="form.late_fee_multiplier" type="number" step="0.1" min="0"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Low Stock
                                        Threshold</label>
                                    <input v-model="form.low_stock_threshold" type="number" min="0"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Cart Expire
                                        Hours</label>
                                    <input v-model="form.cart_expire_hours" type="number" min="0" step="0.1"
                                        class="h-10 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-100" />
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-4">
                            <button type="submit"
                                class="inline-flex h-10 items-center gap-2 rounded-xl bg-blue-600 px-5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                                :disabled="form.processing">
                                <Save class="h-4 w-4" />
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </AdminLayout>
</template>