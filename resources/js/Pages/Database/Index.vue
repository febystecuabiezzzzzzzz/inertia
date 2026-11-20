<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { CheckCircle2, Database, HardDrive } from '@lucide/vue';

defineProps({
    driver: { type: String, required: true },
    tables: { type: Array, required: true },
});
</script>

<template>
    <Head title="Database" />
    <AuthenticatedLayout>
        <div class="mb-7"><div class="flex items-center gap-2 text-xs font-medium text-slate-400"><span>Workspace</span><span>/</span><span class="text-slate-600">Database</span></div><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Database</h1><p class="mt-1.5 text-sm text-slate-500">Status penyimpanan dan tabel konten yang digunakan workspace Anda.</p></div>
        <div class="grid gap-5 lg:grid-cols-[0.8fr_1.2fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-blue-600"><Database :size="20" /></span>
                <h2 class="mt-5 text-base font-bold text-slate-900">Koneksi database</h2>
                <p class="mt-1 text-xs text-slate-500">Driver aplikasi dikonfigurasi melalui environment Laravel.</p>
                <div class="mt-5 flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3"><span class="flex items-center gap-2 text-xs font-semibold text-emerald-800"><CheckCircle2 :size="16" /> Terhubung</span><span class="rounded-md bg-white px-2 py-1 text-[10px] font-bold uppercase text-slate-600">{{ driver }}</span></div>
                <p class="mt-4 text-[11px] leading-5 text-slate-400">Informasi kredensial dan detail koneksi tidak ditampilkan di halaman ini.</p>
            </section>
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold text-slate-900">Tabel konten</h2><p class="mt-1 text-xs text-slate-500">Data yang tersimpan untuk akun Anda.</p></div>
                <div class="divide-y divide-slate-100">
                    <div v-for="table in tables" :key="table.name" class="flex items-center gap-3 px-5 py-4">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-slate-50 text-slate-500"><HardDrive :size="16" /></span>
                        <div class="min-w-0 flex-1"><p class="text-sm font-semibold text-slate-800">{{ table.label }}</p><p class="mt-0.5 text-[11px] text-slate-400">{{ table.name }}</p></div>
                        <div class="text-right"><p class="text-sm font-bold text-slate-800">{{ table.count }}</p><p :class="['text-[10px] font-medium', table.available ? 'text-emerald-600' : 'text-rose-600']">{{ table.available ? 'Tabel siap' : 'Tidak tersedia' }}</p></div>
                    </div>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
