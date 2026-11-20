<script setup>
import { Link } from '@inertiajs/vue3';
import { Layers3, ShieldCheck, Sparkles } from '@lucide/vue';
</script>

<template>
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-50 px-4 py-12 sm:px-6">
        <div class="pointer-events-none absolute -left-40 -top-36 h-[32rem] w-[32rem] rounded-full bg-blue-100/60 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-28 h-[30rem] w-[30rem] rounded-full bg-indigo-100/60 blur-3xl"></div>
        <div class="relative w-full max-w-md">
            <div class="mb-7 text-center">
                <Link href="/" class="inline-flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/20"><Layers3 :size="21" /></span>
                    <span class="text-xl font-bold tracking-tight text-slate-900">Nexa<span class="text-blue-600">desk</span></span>
                </Link>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
                <slot />
            </div>
            <div class="mt-5 flex items-center justify-center gap-2 text-[11px] text-slate-500"><ShieldCheck :size="14" class="text-emerald-600" /> Sesi Anda dilindungi dengan aman <Sparkles :size="12" class="text-blue-500" /></div>
            <p class="mt-5 text-center text-[11px] text-slate-400">© {{ new Date().getFullYear() }} Nexadesk workspace</p>
        </div>
    </div>
</template>
