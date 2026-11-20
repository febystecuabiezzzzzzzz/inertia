<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, BookOpen, FileText, GraduationCap, Plus, TrendingUp } from '@lucide/vue';

defineProps({
    stats: { type: Object, required: true },
    recentPosts: { type: Array, default: () => [] },
});

const cards = [
    { key: 'posts', label: 'Total posts', icon: FileText, route: 'posts.index', tone: 'bg-blue-50 text-blue-700' },
    { key: 'ebooks', label: 'Total ebook', icon: BookOpen, route: 'ebooks.index', tone: 'bg-violet-50 text-violet-700' },
    { key: 'tutorials', label: 'Tutorial set', icon: GraduationCap, route: 'tutorial-sets.index', tone: 'bg-emerald-50 text-emerald-700' },
];

const formatDate = (date) => new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(new Date(date));
</script>

<template>
    <Head title="Dashboard" />
    <AuthenticatedLayout>
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><p class="text-sm font-medium text-blue-600">Ringkasan workspace</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Selamat datang kembali, {{ $page.props.auth.user.name.split(' ')[0] }}</h1><p class="mt-2 text-sm text-slate-500">Berikut gambaran konten yang Anda kelola.</p></div>
            <Link :href="route('posts.index')" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"><Plus :size="17" /> Buat konten</Link>
        </div>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <Link v-for="card in cards" :key="card.key" :href="route(card.route)" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between"><span :class="['grid h-11 w-11 place-items-center rounded-xl', card.tone]"><component :is="card.icon" :size="20" /></span><ArrowRight :size="17" class="text-slate-300 transition group-hover:translate-x-1 group-hover:text-blue-600" /></div>
                <p class="mt-5 text-sm font-medium text-slate-500">{{ card.label }}</p><p class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ stats[card.key] }}</p><p class="mt-2 text-xs text-slate-400">Data di akun Anda</p>
            </Link>
        </section>

        <section class="mt-7 grid gap-5 xl:grid-cols-[1.5fr_0.8fr]">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6"><div><h2 class="font-bold text-slate-900">Post terbaru</h2><p class="mt-1 text-xs text-slate-500">Konten terakhir yang Anda tambahkan</p></div><Link :href="route('posts.index')" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat semua <ArrowRight :size="14" /></Link></div>
                <div v-if="recentPosts.length" class="divide-y divide-slate-100">
                    <Link v-for="post in recentPosts" :key="post.id" :href="route('posts.show', post.id)" class="flex items-center gap-3 px-5 py-4 transition hover:bg-slate-50 sm:px-6"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600"><FileText :size="17" /></span><span class="min-w-0 flex-1"><span class="block truncate text-sm font-semibold text-slate-800">{{ post.title }}</span><span class="mt-1 block text-xs text-slate-400">{{ formatDate(post.created_at) }}</span></span><ArrowRight :size="15" class="text-slate-300" /></Link>
                </div>
                <div v-else class="px-6 py-12 text-center"><span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400"><FileText :size="21" /></span><p class="mt-4 text-sm font-semibold text-slate-700">Belum ada post</p><p class="mt-1 text-xs text-slate-500">Post yang Anda buat akan muncul di sini.</p><Link :href="route('posts.index')" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-blue-600">Buat post pertama <ArrowRight :size="14" /></Link></div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-700"><TrendingUp :size="19" /></div><h2 class="mt-4 font-bold text-slate-900">Workspace Anda</h2><p class="mt-2 text-sm leading-6 text-slate-500">Simpan dan rapikan posts, ebook, serta tutorial dalam satu tempat yang aman.</p>
                <div class="mt-5 space-y-3">
                    <Link v-for="item in [{ title: 'Kelola posts', url: 'posts.index', icon: FileText }, { title: 'Tambah ebook', url: 'ebooks.index', icon: BookOpen }, { title: 'Atur tutorial', url: 'tutorial-sets.index', icon: GraduationCap }]" :key="item.url" :href="route(item.url)" class="flex items-center gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-blue-100 hover:bg-blue-50/50"><component :is="item.icon" :size="16" class="text-slate-400" /><span class="flex-1 text-xs font-semibold text-slate-700">{{ item.title }}</span><ArrowRight :size="14" class="text-slate-300" /></Link>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
