<script setup>
import { computed, onBeforeUnmount, ref } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import DefaultLayout from '@/Layouts/DefaultLayout.vue'

const page = usePage()
const user = computed(() => page.props.auth?.user || null)

const preview = ref(user.value?.avatar ? `/storage/${user.value.avatar}` : null)
const objectUrl = ref(null)

const profileForm = useForm({
    _method: 'patch',
    name: user.value?.name || '',
    email: user.value?.email || '',
    phone: user.value?.phone || '',
    avatar: null,
})

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const deleteForm = useForm({
    password: '',
})

const onAvatarChange = (event) => {
    const file = event.target.files?.[0] || null
    profileForm.avatar = file

    if (objectUrl.value) {
        URL.revokeObjectURL(objectUrl.value)
        objectUrl.value = null
    }

    if (file) {
        objectUrl.value = URL.createObjectURL(file)
        preview.value = objectUrl.value
        return
    }

    preview.value = user.value?.avatar ? `/storage/${user.value.avatar}` : null
}

const submitProfile = () => {
    profileForm.post(route('profile.update'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            profileForm.clearErrors()
            profileForm.reset('avatar')
        },
    })
}

const submitPassword = () => {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset()
        },
    })
}

const submitDelete = () => {
    if (!confirm('Yakin ingin menghapus akun?')) return

    deleteForm.delete(route('profile.destroy'), {
        preserveScroll: true,
    })
}

onBeforeUnmount(() => {
    if (objectUrl.value) {
        URL.revokeObjectURL(objectUrl.value)
    }
})
</script>

<template>

    <Head title="Profil" />

    <DefaultLayout>
        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="text-sm font-semibold text-primary-600">Profil</p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">Kelola akun kamu</h1>
            </div>

            <div class="grid gap-6">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900">Informasi Profil</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Perbarui nama, email, nomor HP, dan avatar akun.
                    </p>

                    <form class="mt-6 space-y-5" @submit.prevent="submitProfile">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <div
                                class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-3xl bg-gray-100 text-sm text-gray-400">
                                <img v-if="preview" :src="preview" alt="Avatar" class="h-full w-full object-cover" />
                                <span v-else>Avatar</span>
                            </div>

                            <div class="flex-1">
                                <label class="mb-2 block text-sm font-semibold text-gray-900">
                                    Upload Avatar
                                </label>
                                <input type="file" accept="image/*" class="block w-full text-sm text-gray-600"
                                    @change="onAvatarChange" />
                                <p v-if="profileForm.errors.avatar" class="mt-2 text-xs text-red-500">
                                    {{ profileForm.errors.avatar }}
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Nama</label>
                                <input v-model="profileForm.name" type="text"
                                    class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                                <p v-if="profileForm.errors.name" class="mt-2 text-xs text-red-500">
                                    {{ profileForm.errors.name }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">Nomor HP</label>
                                <input v-model="profileForm.phone" type="text"
                                    class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                                <p v-if="profileForm.errors.phone" class="mt-2 text-xs text-red-500">
                                    {{ profileForm.errors.phone }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">Email</label>
                            <input v-model="profileForm.email" type="email"
                                class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            <p v-if="profileForm.errors.email" class="mt-2 text-xs text-red-500">
                                {{ profileForm.errors.email }}
                            </p>
                        </div>

                        <button type="submit"
                            class="inline-flex h-12 items-center rounded-xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="profileForm.processing">
                            {{ profileForm.processing ? 'Menyimpan...' : 'Simpan Profil' }}
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900">Ubah Password</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Gunakan password yang kuat untuk keamanan akun.
                    </p>

                    <form class="mt-6 space-y-5" @submit.prevent="submitPassword">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">
                                Password Saat Ini
                            </label>
                            <input v-model="passwordForm.current_password" type="password"
                                class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                            <p v-if="passwordForm.errors.current_password" class="mt-2 text-xs text-red-500">
                                {{ passwordForm.errors.current_password }}
                            </p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">
                                    Password Baru
                                </label>
                                <input v-model="passwordForm.password" type="password"
                                    class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                                <p v-if="passwordForm.errors.password" class="mt-2 text-xs text-red-500">
                                    {{ passwordForm.errors.password }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-900">
                                    Konfirmasi Password
                                </label>
                                <input v-model="passwordForm.password_confirmation" type="password"
                                    class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-100" />
                                <p v-if="passwordForm.errors.password_confirmation" class="mt-2 text-xs text-red-500">
                                    {{ passwordForm.errors.password_confirmation }}
                                </p>
                            </div>
                        </div>

                        <button type="submit"
                            class="inline-flex h-12 items-center rounded-xl bg-primary-600 px-5 text-sm font-semibold text-white transition hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="passwordForm.processing">
                            {{ passwordForm.processing ? 'Menyimpan...' : 'Simpan Password' }}
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-red-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-red-600">Hapus Akun</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Tindakan ini tidak bisa dibatalkan. Semua data akun akan dihapus permanen.
                    </p>

                    <form class="mt-6 space-y-5" @submit.prevent="submitDelete">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-900">
                                Masukkan Password
                            </label>
                            <input v-model="deleteForm.password" type="password"
                                class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-100" />
                            <p v-if="deleteForm.errors.password" class="mt-2 text-xs text-red-500">
                                {{ deleteForm.errors.password }}
                            </p>
                        </div>

                        <button type="submit"
                            class="inline-flex h-12 items-center rounded-xl bg-red-600 px-5 text-sm font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
                            :disabled="deleteForm.processing">
                            {{ deleteForm.processing ? 'Memproses...' : 'Hapus Akun' }}
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </DefaultLayout>
</template>