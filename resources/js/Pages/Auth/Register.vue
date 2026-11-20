<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { ArrowRight, Eye, EyeOff, Layers3 } from '@lucide/vue';

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="mb-7">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600"><Layers3 :size="19" /></span>
            <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Buat akun Anda</h1>
            <p class="mt-1.5 text-sm text-slate-500">Mulai kelola konten dalam satu workspace.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="name" value="Nama lengkap" class="!text-xs !font-semibold !text-slate-700" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1.5 block w-full !rounded-xl !border-slate-200 !px-3.5 !py-2.5 !text-sm focus:!border-blue-400 focus:!ring-blue-100"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Alamat email" class="!text-xs !font-semibold !text-slate-700" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1.5 block w-full !rounded-xl !border-slate-200 !px-3.5 !py-2.5 !text-sm focus:!border-blue-400 focus:!ring-blue-100"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Password" class="!text-xs !font-semibold !text-slate-700" />
                <div class="relative mt-1.5">
                    <TextInput id="password" :type="showPassword ? 'text' : 'password'" class="block w-full !rounded-xl !border-slate-200 !px-3.5 !py-2.5 !pr-11 !text-sm focus:!border-blue-400 focus:!ring-blue-100" v-model="form.password" required autocomplete="new-password" />
                    <button type="button" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute inset-y-0 right-0 grid w-10 place-items-center text-slate-400 hover:text-slate-600" @click="showPassword = !showPassword"><EyeOff v-if="showPassword" :size="16" /><Eye v-else :size="16" /></button>
                </div>

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <InputLabel
                    for="password_confirmation"
                    value="Konfirmasi password"
                    class="!text-xs !font-semibold !text-slate-700"
                />

                <div class="relative mt-1.5">
                    <TextInput id="password_confirmation" :type="showPasswordConfirmation ? 'text' : 'password'" class="block w-full !rounded-xl !border-slate-200 !px-3.5 !py-2.5 !pr-11 !text-sm focus:!border-blue-400 focus:!ring-blue-100" v-model="form.password_confirmation" required autocomplete="new-password" />
                    <button type="button" :aria-label="showPasswordConfirmation ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute inset-y-0 right-0 grid w-10 place-items-center text-slate-400 hover:text-slate-600" @click="showPasswordConfirmation = !showPasswordConfirmation"><EyeOff v-if="showPasswordConfirmation" :size="16" /><Eye v-else :size="16" /></button>
                </div>

                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <div class="pt-1">
                <PrimaryButton
                    class="!ms-0 !w-full !justify-center !rounded-xl !bg-blue-600 !py-3 !text-sm !font-semibold hover:!bg-blue-700"
                    :class="{ 'opacity-60': form.processing }"
                    :disabled="form.processing"
                >
                    <span class="inline-flex items-center gap-2">{{ form.processing ? 'Membuat akun...' : 'Buat akun' }} <ArrowRight :size="16" /></span>
                </PrimaryButton>
            </div>
        </form>
        <p class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">Sudah memiliki akun? <Link :href="route('login')" class="font-semibold text-blue-600 hover:text-blue-700">Masuk</Link></p>
    </GuestLayout>
</template>
