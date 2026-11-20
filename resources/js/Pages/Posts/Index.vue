<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { ArrowDown, ArrowUp, ArrowUpDown, CalendarDays, Eye, FileText, Pencil, Plus, Search, Trash2, X } from '@lucide/vue';

const props = defineProps({
    posts: { type: Object, required: true },
    filters: { type: Object, required: true },
    selectedPost: { type: Object, default: null },
});

const page = usePage();
const search = ref(props.filters.search || '');
const showForm = ref(false);
const editingPost = ref(null);
const deletingPost = ref(null);
const form = useForm({ title: '', content: '' });
const errors = computed(() => page.props.errors || {});

watch(() => props.filters.search, (value) => { search.value = value || ''; });

const openCreate = () => {
    editingPost.value = null;
    form.reset();
    form.clearErrors();
    showForm.value = true;
};

const openEdit = (post) => {
    editingPost.value = post;
    form.title = post.title;
    form.content = post.content;
    form.clearErrors();
    showForm.value = true;
};

const savePost = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            showForm.value = false;
            form.reset();
        },
    };

    if (editingPost.value) {
        form.put(route('posts.update', editingPost.value.id), options);
    } else {
        form.post(route('posts.store'), options);
    }
};

const openDetails = (post) => router.get(route('posts.show', post.id), {}, { preserveState: true, preserveScroll: true });
const closeDetails = () => router.get(route('posts.index'), {}, { preserveState: true, preserveScroll: true });

const confirmDelete = () => {
    router.delete(route('posts.destroy', deletingPost.value.id), {
        preserveScroll: true,
        onSuccess: () => { deletingPost.value = null; },
    });
};

const sortBy = (column) => {
    const direction = props.filters.sort === column && props.filters.direction === 'asc' ? 'desc' : 'asc';
    router.get(route('posts.index'), { search: search.value || undefined, sort: column, direction }, { preserveState: true, preserveScroll: true });
};

const submitSearch = () => router.get(route('posts.index'), { search: search.value || undefined }, { preserveState: true, preserveScroll: true });
const paginationLabel = (label) => label.replace('&laquo;', '‹').replace('&raquo;', '›');
const formatDate = (date) => new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(date));
</script>

<template>
    <Head title="Posts" />
    <AuthenticatedLayout>
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><div class="flex items-center gap-2 text-xs font-medium text-slate-400"><span>Workspace</span><span>/</span><span class="text-slate-600">Posts</span></div><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Posts</h1><p class="mt-1.5 text-sm text-slate-500">Kelola dan rapikan semua konten tulisan Anda.</p></div>
            <button type="button" @click="openCreate" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"><Plus :size="17" /> Tambah post</button>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div><h2 class="text-sm font-bold text-slate-900">Semua post</h2><p class="mt-1 text-xs text-slate-500">{{ posts.total }} data tersimpan di akun Anda</p></div>
                <form @submit.prevent="submitSearch" class="relative w-full sm:w-72"><Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" /><input v-model="search" type="search" placeholder="Cari judul atau konten..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-xs outline-none transition focus:border-blue-300 focus:bg-white focus:ring-2 focus:ring-blue-100" /></form>
            </div>

            <div v-if="posts.data.length" class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead><tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                        <th class="w-16 px-5 py-3.5">No.</th>
                        <th class="px-5 py-3.5"><button @click="sortBy('title')" class="inline-flex items-center gap-1.5 hover:text-slate-900">Title <component :is="filters.sort === 'title' ? (filters.direction === 'asc' ? ArrowUp : ArrowDown) : ArrowUpDown" :size="13" /></button></th>
                        <th class="max-w-xs px-5 py-3.5">Content</th>
                        <th class="px-5 py-3.5"><button @click="sortBy('created_at')" class="inline-flex items-center gap-1.5 hover:text-slate-900">Created at <component :is="filters.sort === 'created_at' ? (filters.direction === 'asc' ? ArrowUp : ArrowDown) : ArrowUpDown" :size="13" /></button></th>
                        <th class="px-5 py-3.5"><button @click="sortBy('updated_at')" class="inline-flex items-center gap-1.5 hover:text-slate-900">Updated at <component :is="filters.sort === 'updated_at' ? (filters.direction === 'asc' ? ArrowUp : ArrowDown) : ArrowUpDown" :size="13" /></button></th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="(post, index) in posts.data" :key="post.id" class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 text-xs text-slate-400">{{ posts.from + index }}</td>
                            <td class="max-w-[240px] px-5 py-4"><div class="truncate text-sm font-semibold text-slate-800">{{ post.title }}</div></td>
                            <td class="max-w-[300px] px-5 py-4"><p class="truncate text-xs leading-5 text-slate-500">{{ post.content }}</p></td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ formatDate(post.created_at) }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ formatDate(post.updated_at) }}</td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-1">
                                <button @click="openDetails(post)" aria-label="Detail" title="Detail" class="rounded-lg p-2 text-slate-400 transition hover:bg-blue-50 hover:text-blue-600"><Eye :size="16" /></button>
                                <button @click="openEdit(post)" aria-label="Edit" title="Edit" class="rounded-lg p-2 text-slate-400 transition hover:bg-amber-50 hover:text-amber-600"><Pencil :size="15" /></button>
                                <button @click="deletingPost = post" aria-label="Hapus" title="Hapus" class="rounded-lg p-2 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600"><Trash2 :size="15" /></button>
                            </div></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="px-5 py-16 text-center">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 text-slate-400"><FileText :size="24" /></span>
                <h3 class="mt-4 text-sm font-bold text-slate-800">{{ filters.search ? 'Data tidak ditemukan' : 'Belum ada post' }}</h3>
                <p class="mt-1 text-xs text-slate-500">{{ filters.search ? 'Coba kata kunci pencarian lain.' : 'Buat post pertama Anda untuk memulai.' }}</p>
                <button v-if="!filters.search" @click="openCreate" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700"><Plus :size="15" /> Tambah post</button>
                <button v-else @click="search = ''; submitSearch()" class="mt-4 text-xs font-semibold text-blue-600 hover:text-blue-700">Hapus pencarian</button>
            </div>

            <div v-if="posts.links?.length > 3" class="flex flex-col gap-3 border-t border-slate-100 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <p class="text-xs text-slate-500">Menampilkan {{ posts.from }}–{{ posts.to }} dari {{ posts.total }}</p>
                <div class="flex flex-wrap gap-1">
                    <Link v-for="(link, i) in posts.links" :key="i" :href="link.url || '#'" preserve-scroll :class="['min-w-8 rounded-lg px-2.5 py-2 text-center text-xs font-medium transition', link.active ? 'bg-blue-600 text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'cursor-not-allowed text-slate-300']">{{ paginationLabel(link.label) }}</Link>
                </div>
            </div>
        </div>

        <Modal :show="showForm" max-width="2xl" @close="showForm = false">
            <form @submit.prevent="savePost" class="p-6 sm:p-7">
                <div class="flex items-start justify-between"><div><h2 class="text-lg font-bold text-slate-900">{{ editingPost ? 'Edit post' : 'Tambah post' }}</h2><p class="mt-1 text-xs text-slate-500">Lengkapi informasi konten di bawah ini.</p></div><button type="button" @click="showForm = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100"><X :size="18" /></button></div>
                <div class="mt-6 space-y-4">
                    <div><label for="post-title" class="mb-1.5 block text-xs font-semibold text-slate-700">Title <span class="text-rose-500">*</span></label><input id="post-title" v-model="form.title" maxlength="255" required autofocus class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-50" placeholder="Contoh: Memulai dengan Inertia.js" /><p v-if="form.errors.title || errors.title" class="mt-1.5 text-xs text-rose-600">{{ form.errors.title || errors.title }}</p></div>
                    <div><label for="post-content" class="mb-1.5 block text-xs font-semibold text-slate-700">Content <span class="text-rose-500">*</span></label><textarea id="post-content" v-model="form.content" rows="5" maxlength="20000" required class="w-full resize-y rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-50" placeholder="Tulis konten post..." /><p v-if="form.errors.content || errors.content" class="mt-1.5 text-xs text-rose-600">{{ form.errors.content || errors.content }}</p></div>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5"><button type="button" @click="showForm = false" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button><button type="submit" :disabled="form.processing" class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">{{ form.processing ? 'Menyimpan...' : 'Simpan post' }}</button></div>
            </form>
        </Modal>

        <Modal :show="!!selectedPost" max-width="xl" @close="closeDetails">
            <div v-if="selectedPost" class="p-6 sm:p-7">
                <div class="flex items-start justify-between"><div><span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-semibold text-blue-700"><FileText :size="12" /> Post detail</span><h2 class="mt-3 text-xl font-bold text-slate-900">{{ selectedPost.title }}</h2></div><button @click="closeDetails" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100"><X :size="18" /></button></div>
                <p class="mt-5 whitespace-pre-wrap text-sm leading-7 text-slate-600">{{ selectedPost.content }}</p>
                <div class="mt-6 flex flex-wrap gap-4 border-t border-slate-100 pt-4 text-[11px] text-slate-500"><span class="inline-flex items-center gap-1.5"><CalendarDays :size="14" /> Dibuat {{ formatDate(selectedPost.created_at) }}</span><span>Diperbarui {{ formatDate(selectedPost.updated_at) }}</span></div>
                <div class="mt-5 flex justify-end gap-2"><button @click="closeDetails" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Tutup</button><button @click="closeDetails(); openEdit(selectedPost)" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700"><Pencil :size="14" /> Edit post</button></div>
            </div>
        </Modal>

        <Modal :show="!!deletingPost" max-width="md" @close="deletingPost = null">
            <div class="p-6"><div class="grid h-11 w-11 place-items-center rounded-full bg-rose-50 text-rose-600"><Trash2 :size="19" /></div><h2 class="mt-4 text-base font-bold text-slate-900">Hapus post?</h2><p class="mt-2 text-sm leading-6 text-slate-500">Post <strong class="text-slate-700">{{ deletingPost?.title }}</strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p><div class="mt-6 flex justify-end gap-2"><button @click="deletingPost = null" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button><button @click="confirmDelete" class="rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-rose-700">Ya, hapus</button></div></div>
        </Modal>
    </AuthenticatedLayout>
</template>
