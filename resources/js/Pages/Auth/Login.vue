<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AuthLayout from '@/Layouts/AuthLayout.vue'
import {
    Mail,
    LockKeyhole,
    Eye,
    EyeOff,
    LoaderCircle,
} from 'lucide-vue-next'

const page = usePage()

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const showPassword = ref(false)

const featureCards = [
    { label: 'Products', value: 'No limit' },
    { label: 'Payment', value: 'Midtrans' },
    { label: 'Chart', value: 'Icon' },
]

const googleLoginUrl = computed(() => {
    try {
        return route('auth.google.redirect')
    } catch (error) {
        return null
    }
})

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password')
        },
    })
}
</script>

<template>

    <Head title="Login Admin" />

    <AuthLayout title="Login Admin">
        <div class="w-full">
            <div class="grid items-stretch gap-6 lg:grid-cols-[1.58fr_0.78fr]">
                <section
                    class="relative overflow-hidden rounded-[24px] border border-white/10 bg-[linear-gradient(90deg,_rgba(8,27,57,0.96)_0%,_rgba(8,50,74,0.94)_42%,_rgba(14,93,103,0.94)_100%)] shadow-[0_20px_60px_rgba(0,0,0,0.22)]">
                    <div
                        class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.12),_transparent_28%)]" />
                    <div
                        class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.10),_transparent_28%)]" />

                    <div class="relative grid min-h-[486px] gap-4 px-6 py-6 xl:grid-cols-[0.88fr_1.12fr]">
                        <div class="flex flex-col justify-between">
                            <div>
                                <div
                                    class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/10 px-3 py-2 text-xs font-semibold text-white/90 backdrop-blur">
                                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-cyan-300" />
                                    Hiko Web
                                </div>

                                <h1 class="mt-8 text-[34px] font-extrabold leading-[1.08] text-white xl:text-[49px]">
                                    Form Login 
                                    <span class="mt-1 block text-cyan-300">Rental Hiking</span>
                                </h1>

                                <p class="mt-6 max-w-md text-[15px] leading-8 text-slate-100/95">
                                    Welcome, Silahkan Untuk Login 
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

                        <div class="relative flex min-h-[320px] items-center justify-center">
                            <svg viewBox="0 0 620 340" class="h-full w-full max-w-[560px]" aria-hidden="true">
                                <defs>
                                    <linearGradient id="mountA" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#dfe8ef" />
                                        <stop offset="100%" stop-color="#91a6b2" />
                                    </linearGradient>
                                    <linearGradient id="mountB" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#bccbd4" />
                                        <stop offset="100%" stop-color="#677b88" />
                                    </linearGradient>
                                    <linearGradient id="tentFill" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#efc07a" />
                                        <stop offset="100%" stop-color="#c7924c" />
                                    </linearGradient>
                                    <linearGradient id="treeFill" x1="0" x2="1">
                                        <stop offset="0%" stop-color="#2f7b75" />
                                        <stop offset="100%" stop-color="#255e59" />
                                    </linearGradient>
                                </defs>

                                <g opacity="0.92">
                                    <ellipse cx="120" cy="46" rx="28" ry="11" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="154" cy="46" rx="18" ry="8" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="145" cy="37" rx="20" ry="10" fill="#dce6ee" opacity="0.72" />

                                    <ellipse cx="470" cy="36" rx="30" ry="12" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="505" cy="36" rx="19" ry="8" fill="#dce6ee" opacity="0.72" />
                                    <ellipse cx="492" cy="28" rx="22" ry="11" fill="#dce6ee" opacity="0.72" />

                                    <ellipse cx="355" cy="22" rx="20" ry="7" fill="#dce6ee" opacity="0.5" />
                                </g>

                                <g fill="#ffffff" opacity="0.95">
                                    <circle cx="88" cy="92" r="1.8" />
                                    <circle cx="104" cy="106" r="1.4" />
                                    <circle cx="145" cy="74" r="1.6" />
                                    <circle cx="184" cy="98" r="1.5" />
                                    <circle cx="432" cy="82" r="1.8" />
                                    <circle cx="474" cy="95" r="1.4" />
                                    <circle cx="522" cy="77" r="1.6" />
                                </g>

                                <ellipse cx="330" cy="292" rx="180" ry="18" fill="rgba(0,0,0,0.18)" />

                                <polygon points="250,194 350,58 454,194" fill="url(#mountB)" />
                                <polygon points="222,196 308,96 373,196" fill="url(#mountA)" />
                                <polygon points="348,196 446,86 528,196" fill="url(#mountA)" />

                                <polygon points="302,102 317,76 334,102" fill="#ffffff" />
                                <polygon points="440,92 455,68 471,92" fill="#ffffff" />
                                <polygon points="346,82 365,50 383,82" fill="#ffffff" />

                                <g>
                                    <rect x="166" y="212" width="8" height="46" rx="4" fill="#4c6d6c" />
                                    <circle cx="170" cy="202" r="20" fill="url(#treeFill)" />
                                    <circle cx="159" cy="218" r="15" fill="url(#treeFill)" />
                                    <circle cx="183" cy="218" r="15" fill="url(#treeFill)" />
                                </g>

                                <g>
                                    <rect x="500" y="206" width="9" height="50" rx="4.5" fill="#4c6d6c" />
                                    <circle cx="505" cy="194" r="23" fill="url(#treeFill)" />
                                    <circle cx="491" cy="212" r="16" fill="url(#treeFill)" />
                                    <circle cx="519" cy="212" r="16" fill="url(#treeFill)" />
                                </g>

                                <g>
                                    <polygon points="364,262 476,262 435,176 364,262" fill="url(#tentFill)" />
                                    <polygon points="344,262 435,176 375,160 300,262" fill="#d8aa67" />
                                    <line x1="435" y1="176" x2="435" y2="262" stroke="#8a6231" stroke-width="2.8" />
                                    <line x1="375" y1="160" x2="364" y2="262" stroke="#8a6231" stroke-width="2.2" />
                                    <path d="M392 223 Q402 211 412 223" fill="none" stroke="#8a6231"
                                        stroke-width="2.5" />
                                </g>

                                <g>
                                    <ellipse cx="420" cy="287" rx="23" ry="6" fill="rgba(0,0,0,0.18)" />
                                    <polygon points="420,250 432,272 408,272" fill="#f97316" />
                                    <polygon points="420,257 427,272 413,272" fill="#fde68a" />
                                    <rect x="404" y="272" width="14" height="3" rx="1.5" fill="#7b5b3b"
                                        transform="rotate(-18 411 274)" />
                                    <rect x="421" y="272" width="14" height="3" rx="1.5" fill="#7b5b3b"
                                        transform="rotate(18 428 274)" />
                                </g>

                                <g transform="translate(205 150)">
                                    <ellipse cx="36" cy="120" rx="20" ry="6" fill="rgba(0,0,0,0.16)" />
                                    <circle cx="36" cy="26" r="16" fill="#f2cab0" />
                                    <path d="M22 22 C24 7, 50 6, 51 22 L50 32 L23 31 Z" fill="#1f2937" />
                                    <rect x="26" y="42" width="20" height="46" rx="10" fill="#f3f4f6" />
                                    <rect x="18" y="48" width="12" height="40" rx="6" fill="#f3f4f6"
                                        transform="rotate(11 24 68)" />
                                    <rect x="41" y="48" width="12" height="40" rx="6" fill="#334155"
                                        transform="rotate(-14 47 68)" />
                                    <rect x="26" y="86" width="10" height="38" rx="5" fill="#334155"
                                        transform="rotate(6 31 105)" />
                                    <rect x="37" y="86" width="10" height="38" rx="5" fill="#0f172a"
                                        transform="rotate(-7 42 105)" />
                                    <rect x="20" y="117" width="18" height="7" rx="3.5" fill="#8b5e3c"
                                        transform="rotate(10 29 120)" />
                                    <rect x="38" y="117" width="18" height="7" rx="3.5" fill="#8b5e3c"
                                        transform="rotate(-7 47 120)" />
                                    <rect x="3" y="40" width="21" height="36" rx="8" fill="#2c6d72" />
                                    <rect x="7" y="29" width="15" height="10" rx="5" fill="#1d4b4f" />
                                    <line x1="19" y1="54" x2="10" y2="90" stroke="#8b6330" stroke-width="4" />
                                </g>

                                <g transform="translate(292 154)">
                                    <ellipse cx="34" cy="116" rx="18" ry="6" fill="rgba(0,0,0,0.16)" />
                                    <circle cx="34" cy="24" r="15" fill="#f2cab0" />
                                    <path d="M20 18 C24 7, 45 7, 48 20 L46 31 L21 30 Z" fill="#0f172a" />
                                    <rect x="25" y="39" width="18" height="42" rx="9" fill="#e5e7eb" />
                                    <rect x="18" y="44" width="10" height="36" rx="5" fill="#334155"
                                        transform="rotate(10 23 62)" />
                                    <rect x="41" y="44" width="10" height="36" rx="5" fill="#e5e7eb"
                                        transform="rotate(-12 46 62)" />
                                    <rect x="25" y="80" width="9" height="36" rx="4.5" fill="#0f172a"
                                        transform="rotate(5 29 98)" />
                                    <rect x="36" y="80" width="9" height="36" rx="4.5" fill="#334155"
                                        transform="rotate(-5 40 98)" />
                                    <rect x="19" y="111" width="17" height="7" rx="3.5" fill="#8b5e3c"
                                        transform="rotate(7 28 114)" />
                                    <rect x="36" y="111" width="17" height="7" rx="3.5" fill="#8b5e3c"
                                        transform="rotate(-7 45 114)" />
                                    <line x1="46" y1="55" x2="60" y2="104" stroke="#8b6330" stroke-width="4" />
                                </g>
                            </svg>
                        </div>
                    </div>
                </section>

                <section
                    class="rounded-[24px] border border-slate-200 bg-white px-5 py-4 shadow-[0_20px_60px_rgba(0,0,0,0.16)]">
                    <div v-if="page.props.flash?.success"
                        class="mb-3 rounded-lg border border-emerald-200 bg-emerald-100 px-4 py-2.5 text-sm text-emerald-700">
                        {{ page.props.flash.success }}
                    </div>

                    <div v-if="page.props.flash?.error"
                        class="mb-3 rounded-lg border border-red-200 bg-red-100 px-4 py-2.5 text-sm text-red-600">
                        {{ page.props.flash.error }}
                    </div>

                    <div class="mb-5">
                        <p class="text-xs font-medium text-slate-500">User Access</p>
                        <h2 class="mt-1 text-[20px] font-bold text-slate-900">
                            Form Login
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Silahkan Login.
                        </p>
                    </div>

                    <form class="space-y-4" @submit.prevent="submit">
                        <div>
                            <div class="group relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                    <Mail class="h-4 w-4" />
                                </span>

                                <input v-model="form.email" type="email" autocomplete="username"
                                    class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm text-slate-800 outline-none transition focus:border-cyan-300 focus:bg-white focus:ring-4 focus:ring-cyan-100"
                                    placeholder="Masukan Email Admin" />
                            </div>

                            <p v-if="form.errors.email" class="mt-2 text-xs text-red-500">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div>
                            <div class="group relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-cyan-700">
                                    <LockKeyhole class="h-4 w-4" />
                                </span>

                                <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password"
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
                        </div>

                        <div class="flex items-center justify-between gap-3 rounded-2xl bg-slate-50 px-4 py-3">
                            <label class="flex items-center gap-3 text-sm text-slate-700">
                                <input v-model="form.remember" type="checkbox"
                                    class="rounded border-slate-300 text-cyan-700 focus:ring-cyan-500" />
                                Ingat saya
                            </label>

                            <div class="inline-flex items-center gap-2 text-xs font-medium text-slate-500">
                                <LoaderCircle v-if="form.processing" class="h-3.5 w-3.5 animate-spin" />
                                {{ form.processing ? 'Memproses...' : '' }}
                            </div>
                        </div>

                        <button type="submit"
                            class="inline-flex h-11 w-full items-center justify-center rounded-2xl bg-gradient-to-r from-[#0f6f9d] to-[#146c8f] px-5 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(8,66,104,0.28)] transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="form.processing">
                            Submit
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

                        <a v-if="googleLoginUrl" :href="googleLoginUrl"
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
                            Login dengan Google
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
                            Login dengan Google
                        </button>

                        <p class="pt-1 text-center text-sm text-slate-500">
                            Belum punya akun?
                            <Link :href="route('register')"
                                class="font-semibold text-cyan-700 transition hover:text-cyan-800">
                                Daftar sekarang
                            </Link>
                        </p>
                    </form>
                </section>
            </div>
        </div>
    </AuthLayout>
</template>