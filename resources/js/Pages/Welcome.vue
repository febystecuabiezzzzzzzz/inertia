<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { ArrowRight, BookOpen, ChartNoAxesCombined, Check, FileText, Layers3, Menu, ShieldCheck, Sparkles, X } from '@lucide/vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const mobileMenuOpen = ref(false);
</script>

<template>
    <Head title="Workspace manajemen konten" />
    <div class="min-h-screen overflow-hidden bg-white text-slate-900">
        <header class="relative z-10 border-b border-slate-100 bg-white/90 backdrop-blur">
            <nav class="relative mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="#" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20"><Layers3 :size="20" /></span>
                    <span class="text-lg font-bold tracking-tight">Nexa<span class="text-blue-600">desk</span></span>
                </a>
                <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="#home" class="hover:text-blue-600">Home</a><a href="#features" class="hover:text-blue-600">Features</a><a href="#about" class="hover:text-blue-600">About</a><a href="#contact" class="hover:text-blue-600">Contact</a>
                </div>
                <div v-if="canLogin" class="flex items-center gap-3">
                    <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-sm font-semibold text-slate-700 hover:text-blue-600">Dashboard</Link>
                    <template v-else>
                        <Link :href="route('login')" class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:inline-flex">Log in</Link>
                        <Link v-if="canRegister" :href="route('register')" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Get started</Link>
                    </template>
                </div>
                <button class="ml-1 grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-slate-600 md:hidden" :aria-label="mobileMenuOpen ? 'Tutup menu' : 'Buka menu'" :aria-expanded="mobileMenuOpen" @click="mobileMenuOpen = !mobileMenuOpen"><X v-if="mobileMenuOpen" :size="19" /><Menu v-else :size="19" /></button>
                <div v-if="mobileMenuOpen" class="absolute inset-x-0 top-full z-30 border-b border-slate-200 bg-white px-5 py-4 shadow-lg md:hidden">
                    <div class="flex flex-col gap-1 text-sm font-medium text-slate-600">
                        <a href="#home" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">Home</a>
                        <a href="#features" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">Features</a>
                        <a href="#about" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">About</a>
                        <a href="#contact" @click="mobileMenuOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">Contact</a>
                        <Link v-if="canLogin && !$page.props.auth.user" :href="route('login')" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">Login</Link>
                    </div>
                </div>
            </nav>
        </header>

        <main>
            <section id="home" class="relative isolate">
                <div class="absolute -right-24 -top-24 -z-10 h-96 w-96 rounded-full bg-blue-100/60 blur-3xl"></div>
                <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 pb-20 pt-16 sm:px-8 sm:pt-24 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16 lg:pb-28">
                    <div>
                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700"><Sparkles :size="14" /> Satu workspace untuk semua ide</div>
                        <h1 class="max-w-xl text-4xl font-bold leading-[1.12] tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">Kelola konten dengan lebih <span class="text-blue-600">terarah.</span></h1>
                        <p class="mt-6 max-w-lg text-base leading-7 text-slate-600 sm:text-lg">Ruang kerja sederhana untuk mengatur post, ebook, dan materi tutorial Anda. Semua tertata, mudah dicari, dan siap berkembang bersama tim.</p>
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <Link :href="$page.props.auth.user ? route('dashboard') : (canRegister ? route('register') : route('login'))" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">Mulai sekarang <ArrowRight :size="17" /></Link>
                            <a href="#features" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Jelajahi fitur</a>
                        </div>
                        <div class="mt-8 flex items-center gap-5 text-xs font-medium text-slate-500"><span class="flex items-center gap-1.5"><Check :size="15" class="text-emerald-600" /> Aman dan privat</span><span class="flex items-center gap-1.5"><Check :size="15" class="text-emerald-600" /> Mudah digunakan</span></div>
                    </div>

                    <div class="relative mx-auto w-full max-w-2xl">
                        <div class="absolute -inset-5 -z-10 rounded-[2rem] bg-blue-50"></div>
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10">
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div class="flex items-center gap-3"><div class="grid h-9 w-9 place-items-center rounded-lg bg-blue-600 text-white"><Layers3 :size="17" /></div><div><p class="text-sm font-bold text-slate-800">Workspace</p><p class="text-[11px] text-slate-500">Ringkasan konten</p></div></div><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Aktif</span></div>
                            <div class="grid grid-cols-3 gap-3 p-5">
                                <div v-for="item in [{ label: 'Posts', value: 'Kelola', icon: FileText, color: 'bg-blue-50 text-blue-600' }, { label: 'Ebook', value: 'Susun', icon: BookOpen, color: 'bg-violet-50 text-violet-600' }, { label: 'Tutorial', value: 'Atur', icon: ChartNoAxesCombined, color: 'bg-emerald-50 text-emerald-600' }]" :key="item.label" class="rounded-xl border border-slate-100 p-3 sm:p-4">
                                    <div :class="['mb-3 grid h-8 w-8 place-items-center rounded-lg', item.color]"><component :is="item.icon" :size="16" /></div><p class="text-[11px] text-slate-500">{{ item.label }}</p><p class="mt-1 text-sm font-bold text-slate-800">{{ item.value }}</p>
                                </div>
                            </div>
                            <div class="px-5 pb-5">
                                <div class="mb-3 flex items-center justify-between"><p class="text-xs font-bold text-slate-800">Aktivitas terbaru</p><span class="text-[10px] font-medium text-slate-400">Workspace Anda</span></div>
                                <div class="space-y-2.5">
                                    <div v-for="(row, i) in [{ title: 'Konten tersusun rapi', type: 'Posts', icon: FileText }, { title: 'Materi belajar terpusat', type: 'Ebook', icon: BookOpen }, { title: 'Progres tetap terpantau', type: 'Tutorial', icon: ChartNoAxesCombined }]" :key="row.type" class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2.5"><div class="grid h-8 w-8 place-items-center rounded-lg bg-white text-slate-500"><component :is="row.icon" :size="15" /></div><p class="flex-1 text-xs font-semibold text-slate-700">{{ row.title }}</p><span class="rounded-full bg-white px-2 py-1 text-[9px] font-medium text-slate-500">{{ row.type }}</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-5 -left-5 hidden items-center gap-3 rounded-xl border border-slate-100 bg-white px-4 py-3 shadow-lg sm:flex"><div class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-50 text-emerald-600"><ShieldCheck :size="19" /></div><div><p class="text-xs font-bold text-slate-800">Data terlindungi</p><p class="text-[10px] text-slate-500">Dikelola dengan aman</p></div></div>
                    </div>
                </div>
            </section>

            <section id="features" class="border-y border-slate-100 bg-slate-50/70 py-20 sm:py-24">
                <div class="mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="mx-auto max-w-2xl text-center"><p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Dibuat untuk fokus</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Semua yang Anda butuhkan, tanpa kerumitan</h2><p class="mt-4 text-sm leading-6 text-slate-600 sm:text-base">Kelola aset konten dari satu tempat dengan alur kerja yang jelas dan cepat.</p></div>
                    <div class="mt-12 grid gap-5 md:grid-cols-3">
                        <article v-for="feature in [{ icon: FileText, title: 'Manajemen post', text: 'Buat, cari, dan perbarui konten tulisan dengan mudah.' }, { icon: BookOpen, title: 'Pusat ebook', text: 'Simpan katalog bacaan, kategori, dan tautan materi Anda.' }, { icon: ChartNoAxesCombined, title: 'Koleksi tutorial', text: 'Atur materi belajar agar mudah ditemukan kembali.' }]" :key="feature.title" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"><div class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-blue-600"><component :is="feature.icon" :size="21" /></div><h3 class="mt-5 font-bold text-slate-900">{{ feature.title }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ feature.text }}</p></article>
                    </div>
                </div>
            </section>

            <section id="about" class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-20 sm:px-8 md:grid-cols-2">
                <div><p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">Lebih tertata</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Kurangi yang berulang. Fokus pada hal penting.</h2><p class="mt-4 max-w-lg text-sm leading-7 text-slate-600">Nexadesk membantu Anda menyimpan konten dalam workspace yang terorganisir, dengan akses akun pribadi dan alat pencarian yang praktis.</p></div>
                <div class="grid grid-cols-2 gap-4"><div class="rounded-2xl bg-blue-600 p-6 text-white"><p class="text-3xl font-bold">3</p><p class="mt-1 text-sm text-blue-100">modul konten terintegrasi</p></div><div class="rounded-2xl border border-slate-200 bg-white p-6"><p class="text-3xl font-bold text-slate-900">1</p><p class="mt-1 text-sm text-slate-500">workspace untuk pengelolaan Anda</p></div></div>
            </section>
        </main>
        <footer id="contact" class="border-t border-slate-100 bg-slate-950 text-slate-300"><div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 sm:px-8 md:flex-row md:items-center md:justify-between"><a href="#" class="flex items-center gap-2 font-bold text-white"><span class="grid h-8 w-8 place-items-center rounded-lg bg-blue-600"><Layers3 :size="16" /></span>Nexadesk</a><p class="text-xs text-slate-400">Workspace yang lebih rapi untuk konten Anda.</p><div class="flex gap-5 text-xs"><a href="#features" class="hover:text-white">Features</a><a href="#about" class="hover:text-white">About</a><a href="#contact" class="hover:text-white">Contact</a></div></div></footer>
    </div>
</template>
