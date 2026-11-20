<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { ChevronDown, FileText, House, Layers3, LogOut, Menu, Search, X } from '@lucide/vue';

const page = usePage();
const collapsed = ref(false);
const mobileOpen = ref(false);
const profileOpen = ref(false);
const search = ref('');
const user = computed(() => page.props.auth.user);

const links = [
    { label: 'Dashboard', route: 'dashboard', icon: House },
    { label: 'Posts', route: 'posts.index', icon: FileText },
];

const active = (name) => route().current(name) || (name === 'posts.index' && route().current('posts.show'));
const submitSearch = () => {
    if (search.value.trim()) router.get(route('posts.index'), { search: search.value.trim() });
};

watch(() => page.url, () => {
    mobileOpen.value = false;
    profileOpen.value = false;
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800">
        <div v-if="mobileOpen" class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden" @click="mobileOpen = false"></div>
        <aside :class="['fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200 bg-white transition-all duration-200 lg:translate-x-0', mobileOpen ? 'translate-x-0' : '-translate-x-full', collapsed ? 'lg:w-[76px]' : 'lg:w-64']">
            <div class="flex h-[72px] items-center gap-3 border-b border-slate-100 px-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-blue-600 text-white"><Layers3 :size="19" /></span>
                <span v-if="!collapsed" class="text-lg font-bold tracking-tight text-slate-900">Nexa<span class="text-blue-600">desk</span></span>
                <button class="ml-auto rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu" @click="mobileOpen = false"><X :size="18" /></button>
            </div>

            <div class="px-3 pt-6">
                <p v-if="!collapsed" class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Workspace</p>
                <nav class="space-y-1">
                    <Link v-for="item in links" :key="item.route" :href="route(item.route)" :title="collapsed ? item.label : undefined" :class="['group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition', active(item.route) ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900']">
                        <component :is="item.icon" :size="18" :class="active(item.route) ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'" /><span v-if="!collapsed">{{ item.label }}</span>
                    </Link>
                </nav>
            </div>

            <div class="mt-auto border-t border-slate-100 p-3">
                <div v-if="!collapsed" class="mb-3 flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">{{ user?.name?.slice(0, 1)?.toUpperCase() }}</div>
                    <div class="min-w-0"><p class="truncate text-xs font-semibold text-slate-800">{{ user?.name }}</p><p class="truncate text-[10px] text-slate-500">{{ user?.email }}</p></div>
                </div>
                <Link :href="route('logout')" method="post" as="button" :title="collapsed ? 'Logout' : undefined" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-rose-50 hover:text-rose-600"><LogOut :size="18" /><span v-if="!collapsed">Logout</span></Link>
                <button class="hidden w-full items-center justify-center rounded-lg py-2 text-slate-400 hover:bg-slate-100 lg:flex" aria-label="Ciutkan sidebar" @click="collapsed = !collapsed"><span class="text-xs">{{ collapsed ? '›' : '‹' }}</span></button>
            </div>
        </aside>

        <div :class="['min-h-screen transition-all duration-200', collapsed ? 'lg:pl-[76px]' : 'lg:pl-64']">
            <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Buka menu" @click="mobileOpen = true"><Menu :size="20" /></button>
                    <div class="hidden items-center gap-2 text-xs text-slate-400 sm:flex"><span>Workspace</span><span>/</span><span class="font-semibold text-slate-700">{{ $page.props.title || ($page.component === 'Dashboard' ? 'Dashboard' : $page.component.split('/').pop()) }}</span></div>
                    <form class="relative ml-1 hidden w-full max-w-xs md:block" @submit.prevent="submitSearch"><Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" /><input v-model="search" aria-label="Cari posts" placeholder="Cari posts..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs outline-none transition focus:border-blue-300 focus:bg-white focus:ring-2 focus:ring-blue-100" /></form>
                </div>
                <div class="relative">
                    <button class="flex items-center gap-2 rounded-xl p-1.5 pr-2 transition hover:bg-slate-50" @click="profileOpen = !profileOpen">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">{{ user?.name?.slice(0, 1)?.toUpperCase() }}</span>
                        <span class="hidden text-left sm:block"><span class="block max-w-32 truncate text-xs font-semibold text-slate-800">{{ user?.name }}</span><span class="block text-[10px] text-slate-500">Workspace</span></span><ChevronDown :size="15" class="text-slate-400" />
                    </button>
                    <div v-if="profileOpen" class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                        <Link :href="route('profile.edit')" class="block px-4 py-2.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Profile &amp; settings</Link>
                        <Link :href="route('logout')" method="post" as="button" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-xs font-medium text-rose-600 hover:bg-rose-50"><LogOut :size="14" /> Sign out</Link>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1500px] px-4 py-7 sm:px-8 sm:py-9">
                <div v-if="$page.props.flash?.success" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ $page.props.flash.success }}</div>
                <div v-if="$page.props.flash?.error" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800" role="alert">{{ $page.props.flash.error }}</div>
                <slot />
            </main>
        </div>
    </div>
</template>
