<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import {
    User,
    Mail,
    Phone,
    LockKeyhole,
    Eye,
    EyeOff,
    LoaderCircle,
} from 'lucide-vue-next'

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
})

const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

const featureCards = [
    { label: 'アカウント', value: 'Akaunto' },
    { label: '予約', value: 'Yoyaku' },
    { label: 'ピックアップ', value: 'pakuipu' },
]

const googleRegisterUrl = computed(() => {
    try {
        return route('auth.google.redirect')
    } catch (error) {
        return null
    }
})

const submit = () => {
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation')
        },
    })
}
</script>

<template>

    <Head title="Register" />

    <AuthLayout title="Register">
        <div class="w-full">
            <div class="grid items-stretch gap-6 lg:grid-cols-[1.58fr_0.78fr]">
                <section
                    class="relative overflow-hidden rounded-[24px] border border-white/10 bg-[linear-gradient(90deg,_rgba(8,27,57,0.96)_0%,_rgba(8,50,74,0.94)_42%,_rgba(14,93,103,0.94)_100%)] shadow-[0_20px_60px_rgba(0,0,0,0.22)]">
                    <div
                        class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.12),_transparent_28%)]" />
                    <div
                        class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.10),_transparent_28%)]" />

                    <div class="relative grid min-h-[540px] gap-4 px-6 py-6 xl:grid-cols-[0.88fr_1.12fr]">
                        <div class="flex flex-col justify-between">
                            <div>
                                <div
                                    class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/10 px-3 py-2 text-xs font-semibold text-white/90 backdrop-blur">
                                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-cyan-300" />
                                    Hiko WEB
                                </div>

                                <h1 class="mt-8 text-[34px] font-extrabold leading-[1.08] text-white xl:text-[49px]">
                                    Create Account
                                    <span class="mt-1 block text-cyan-300">Rental Hiking</span>
                                </h1>

                                <p class="mt-6 max-w-md text-[15px] leading-8 text-slate-100/95">
                                    Daftar Akun Anda Untuk Lebih Baik.
                                </p>
                            </div>

                            <div class="mt-8 grid max-w-md gap-3 sm:grid-cols-3">
                                <div v-for="item in featureCards" :key="item.label"
                                    class="rounded-[18px] bg-white px-4 py-4 shadow-lg">
                                    <p class="text-xs font-medium text-slate-500">{{ item.label }}</p>
                                    <p class="mt-1 text-[17px] font-extrabold text-slate-900">
                                        {{ item.value }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="relative flex min-h-[340px] items-center justify-center">
                            <svg viewBox="0 0 620 360" class="h-full w-full max-w-[560px]" aria-hidden="true">
                                <defs>
                                    <linearGradient id="regMountA" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#dfe8ef" />
                                        <stop offset="100%" stop-color="#91a6b2" />
                                    </linearGradient>
                                    <linearGradient id="regMountB" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#bccbd4" />
                                        <stop offset="100%" stop-color="#677b88" />
                                    </linearGradient>
                                    <linearGradient id="regTree" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#2f7b75" />
                                        <stop offset="100%" stop-color="#255e59" />
                                    </linearGradient>
                                </defs>

                                <g opacity="0.92">
                                    <ellipse cx="116" cy="48" rx="30" ry="12" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="150" cy="48" rx="18" ry="8" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="140" cy="38" rx="21" ry="10" fill="#dce6ee" opacity="0.72" />

                                    <ellipse cx="470" cy="42" rx="31" ry="12" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="508" cy="42" rx="18" ry="8" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="493" cy="32" rx="22" ry="10" fill="#dce6ee" opacity="0.72" />
                                </g>

                                <g fill="#ffffff" opacity="0.92">
                                    <circle cx="92" cy="96" r="1.8" />
                                    <circle cx="122" cy="114" r="1.4" />
                                    <circle cx="174" cy="84" r="1.5" />
                                    <circle cx="446" cy="90" r="1.8" />
                                    <circle cx="492" cy="106" r="1.4" />
                                    <circle cx="530" cy="82" r="1.6" />
                                </g>

                                <ellipse cx="320" cy="302" rx="190" ry="20" fill="rgba(0,0,0,0.18)" />

                                <polygon points="234,210 340,62 448,210" fill="url(#regMountB)" />
                                <polygon points="202,212 292,102 362,212" fill="url(#regMountA)" />
                                <polygon points="344,212 442,94 528,212" fill="url(#regMountA)" />

                                <polygon points="286,108 302,80 318,108" fill="#ffffff" />
                                <polygon points="434,100 450,76 466,100" fill="#ffffff" />
                                <polygon points="334,84 354,50 374,84" fill="#ffffff" />

                                <g>
                                    <rect x="150" y="214" width="8" height="52" rx="4" fill="#4c6d6c" />
                                    <circle cx="154" cy="202" r="22" fill="url(#regTree)" />
                                    <circle cx="142" cy="220" r="16" fill="url(#regTree)" />
                                    <circle cx="168" cy="220" r="16" fill="url(#regTree)" />
                                </g>

                                <g>
                                    <rect x="494" y="212" width="9" height="52" rx="4.5" fill="#4c6d6c" />
                                    <circle cx="499" cy="198" r="24" fill="url(#regTree)" />
                                    <circle cx="484" cy="216" r="16" fill="url(#regTree)" />
                                    <circle cx="514" cy="216" r="16" fill="url(#regTree)" />
                                </g>

                                <g>
                                    <ellipse cx="334" cy="292" rx="36" ry="8" fill="rgba(0,0,0,0.18)" />
                                    <polygon points="334,248 348,274 320,274" fill="#f97316" />
                                    <polygon points="334,256 342,274 326,274" fill="#fde68a" />
                                    <rect x="315" y="274" width="16" height="4" rx="2" fill="#7b5b3b"
                                        transform="rotate(-18 323 276)" />
                                    <rect x="337" y="274" width="16" height="4" rx="2" fill="#7b5b3b"
                                        transform="rotate(18 345 276)" />
                                </g>

                                <g transform="translate(210 182)">
                                    <ellipse cx="40" cy="100" rx="22" ry="7" fill="rgba(0,0,0,0.16)" />
                                    <circle cx="42" cy="26" r="16" fill="#f2cab0" />
                                    <path d="M28 20 C31 8, 52 8, 56 22 L54 32 L29 31 Z" fill="#1f2937" />
                                    <rect x="34" y="42" width="18" height="34" rx="9" fill="#f3f4f6" />
                                    <rect x="25" y="78" width="14" height="26" rx="7" fill="#334155"
                                        transform="rotate(18 32 91)" />
                                    <rect x="44" y="78" width="14" height="26" rx="7" fill="#0f172a"
                                        transform="rotate(-22 51 91)" />
                                    <rect x="57" y="48" width="8" height="34" rx="4" fill="#f3f4f6"
                                        transform="rotate(-14 61 65)" />
                                </g>

                                <g transform="translate(350 182)">
                                    <ellipse cx="34" cy="100" rx="22" ry="7" fill="rgba(0,0,0,0.16)" />
                                    <circle cx="36" cy="24" r="15" fill="#f2cab0" />
                                    <path d="M22 19 C25 8, 46 8, 49 21 L47 31 L23 30 Z" fill="#0f172a" />
                                    <rect x="28" y="40" width="18" height="32" rx="9" fill="#e5e7eb" />
                                    <rect x="18" y="74" width="14" height="28" rx="7" fill="#0f172a"
                                        transform="rotate(-18 25 88)" />
                                    <rect x="39" y="74" width="14" height="28" rx="7" fill="#334155"
                                        transform="rotate(20 46 88)" />
                                    <rect x="10" y="46" width="8" height="34" rx="4" fill="#e5e7eb"
                                        transform="rotate(14 14 63)" />
                                </g>

                                <g opacity="0.9">
                                    <path d="M258 214 Q290 188 318 214" fill="none" stroke="#94a3b8" stroke-width="4"
                                        stroke-linecap="round" />
                                    <path d="M350 214 Q378 188 410 214" fill="none" stroke="#94a3b8" stroke-width="4"
                                        stroke-linecap="round" />
                                </g>
                            </svg>
                        </div>
                    </div>
                </section>

                <section
                    class="rounded-[24px] border border-slate-200 bg-white px-5 py-4 shadow-[0_20px_60px_rgba(0,0,0,0.16)]">
                    <div class="mb-5">
                        <p class="text-xs font-medium text-slate-500">Create Account</p>
                        <h2 class="mt-1 text-[20px] font-bold text-slate-900">
                            Daftar GearHike
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Buat akun baru untuk mulai menyewa alat hiking.
                        </p>
                    </div>

                    <form class="space-y-4" @submit.prevent="submit">
                        <div class="group relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                <User class="h-4 w-4" />
                            </span>

                            <input v-model="form.name" type="text" autocomplete="name"
                                class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm text-slate-800 outline-none transition focus:border-cyan-300 focus:bg-white focus:ring-4 focus:ring-cyan-100"
                                placeholder="Masukkan nama lengkap" />
                        </div>
                        <p v-if="form.errors.name" class="mt-2 text-xs text-red-500">
                            {{ form.errors.name }}
                        </p>

                        <div class="group relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                <Mail class="h-4 w-4" />
                            </span>

                            <input v-model="form.email" type="email" autocomplete="username"
                                class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm text-slate-800 outline-none transition focus:border-cyan-300 focus:bg-white focus:ring-4 focus:ring-cyan-100"
                                placeholder="Masukan Email Anda" />
                        </div>
                        <p v-if="form.errors.email" class="mt-2 text-xs text-red-500">
                            {{ form.errors.email }}
                        </p>

                        <div class="group relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                <Phone class="h-4 w-4" />
                            </span>

                            <input v-model="form.phone" type="text" autocomplete="tel"
                                class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm text-slate-800 outline-none transition focus:border-cyan-300 focus:bg-white focus:ring-4 focus:ring-cyan-100"
                                placeholder="Masukan Nomor HP" />
                        </div>
                        <p v-if="form.errors.phone" class="mt-2 text-xs text-red-500">
                            {{ form.errors.phone }}
                        </p>

                        <div class="group relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                <LockKeyhole class="h-4 w-4" />
                            </span>

                            <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
                                autocomplete="new-password"
                                class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-12 text-sm text-slate-800 outline-none transition focus:border-cyan-300 focus:bg-white focus:ring-4 focus:ring-cyan-100"
                                placeholder="Masukkan password" />

                            <button type="button"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition hover:text-cyan-700"
                                @click="showPassword = !showPassword">
                                <EyeOff v-if="showPassword" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-2 text-xs text-red-500">
                            {{ form.errors.password }}
                        </p>

                        <div class="group relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                <LockKeyhole class="h-4 w-4" />
                            </span>

                            <input v-model="form.password_confirmation"
                                :type="showPasswordConfirmation ? 'text' : 'password'" autocomplete="new-password"
                                class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-12 text-sm text-slate-800 outline-none transition focus:border-cyan-300 focus:bg-white focus:ring-4 focus:ring-cyan-100"
                                placeholder="Ulangi password" />

                            <button type="button"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition hover:text-cyan-700"
                                @click="showPasswordConfirmation = !showPasswordConfirmation">
                                <EyeOff v-if="showPasswordConfirmation" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password_confirmation" class="mt-2 text-xs text-red-500">
                            {{ form.errors.password_confirmation }}
                        </p>

                        <button type="submit"
                            class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#0f6f9d] to-[#146c8f] px-5 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(8,66,104,0.28)] transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="form.processing">
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            <span>{{ form.processing ? 'Memproses...' : 'Daftar Sekarang' }}</span>
                        </button>

                        <div class="relative py-1">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-slate-200" />
                            </div>

                            <div class="relative flex justify-center">
                                <span class="bg-white px-3 text-xs font-medium text-slate-400">
                                    atau lanjut dengan
                                </span>
                            </div>
                        </div>

                        <a v-if="googleRegisterUrl" :href="googleRegisterUrl"
                            class="inline-flex h-11 w-full items-center justify-center gap-3 rounded-2xl border border-slate-200 bg-white px-5 text-sm font-semibold text-slate-700 transition hover:border-cyan-200 hover:bg-cyan-50/40 hover:text-cyan-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335"
                                    d="M12 10.2v3.9h5.5c-.2 1.2-.9 2.3-1.9 3.1l3 2.3c1.8-1.7 2.9-4.2 2.9-7.2 0-.7-.1-1.4-.2-2H12z" />
                                <path fill="#34A853"
                                    d="M12 22c2.7 0 4.9-.9 6.6-2.5l-3-2.3c-.8.6-1.9 1-3.6 1-2.8 0-5.1-1.9-5.9-4.4l-3.1 2.4C4.7 19.7 8.1 22 12 22z" />
                                <path fill="#4A90E2"
                                    d="M6.1 13.8c-.2-.6-.3-1.2-.3-1.8s.1-1.2.3-1.8L3 7.8C2.4 9 2 10.5 2 12s.4 3 1 4.2l3.1-2.4z" />
                                <path fill="#FBBC05"
                                    d="M12 5.8c1.5 0 2.8.5 3.8 1.5l2.8-2.8C16.9 2.9 14.7 2 12 2 8.1 2 4.7 4.3 3 7.8l3.1 2.4c.8-2.5 3.1-4.4 5.9-4.4z" />
                            </svg>
                            Daftar dengan Google
                        </a>

                        <button v-else type="button" disabled
                            class="inline-flex h-11 w-full items-center justify-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-5 text-sm font-semibold text-slate-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335"
                                    d="M12 10.2v3.9h5.5c-.2 1.2-.9 2.3-1.9 3.1l3 2.3c1.8-1.7 2.9-4.2 2.9-7.2 0-.7-.1-1.4-.2-2H12z" />
                                <path fill="#34A853"
                                    d="M12 22c2.7 0 4.9-.9 6.6-2.5l-3-2.3c-.8.6-1.9 1-3.6 1-2.8 0-5.1-1.9-5.9-4.4l-3.1 2.4C4.7 19.7 8.1 22 12 22z" />
                                <path fill="#4A90E2"
                                    d="M6.1 13.8c-.2-.6-.3-1.2-.3-1.8s.1-1.2.3-1.8L3 7.8C2.4 9 2 10.5 2 12s.4 3 1 4.2l3.1-2.4z" />
                                <path fill="#FBBC05"
                                    d="M12 5.8c1.5 0 2.8.5 3.8 1.5l2.8-2.8C16.9 2.9 14.7 2 12 2 8.1 2 4.7 4.3 3 7.8l3.1 2.4c.8-2.5 3.1-4.4 5.9-4.4z" />
                            </svg>
                            Daftar dengan Google
                        </button>

                        <p class="pt-1 text-center text-sm text-slate-500">
                            Sudah punya akun?
                            <Link :href="route('login')"
                                class="font-semibold text-cyan-700 transition hover:text-cyan-800">
                                Login di sini
                            </Link>
                        </p>
                    </form>
                </section>
            </div>
        </div>
    </AuthLayout>
</template>