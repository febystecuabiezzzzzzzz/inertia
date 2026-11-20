<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { ArrowDown, ArrowUp, ArrowUpDown, BookOpen, ExternalLink, GraduationCap, Pencil, Plus, Search, Trash2, X } from '@lucide/vue';

const props = defineProps({
    module: { type: String, required: true },
    title: { type: String, required: true },
    items: { type: Object, required: true },
    filters: { type: Object, required: true },
    selectedItem: { type: Object, default: null },
});

const page = usePage();
const isEbook = computed(() => props.module === 'ebooks');
const routeName = computed(() => isEbook.value ? 'ebooks' : 'tutorial-sets');
const icon = computed(() => isEbook.value ? BookOpen : GraduationCap);
const search = ref(props.filters.search || '');
const form = useForm({ title: '', description: '', category: '', cover_url: '', ebook_url: '', material_url: '' });
const showForm = ref(false);
const editingItem = ref(null);
const deletingItem = ref(null);
const formErrors = computed(() => page.props.errors || {});
const primaryUrlField = computed(() => isEbook.value ? 'ebook_url' : 'material_url');
const primaryUrlLabel = computed(() => isEbook.value ? 'Tautan ebook' : 'URL materi');

watch(() => props.filters.search, (value) => { search.value = value || ''; });

const blankForm = () => ({ title: '', description: '', category: '', cover_url: '', ebook_url: '', material_url: '' });
const openCreate = () => {
    editingItem.value = null;
    form.defaults(blankForm());
    form.reset();
    form.clearErrors();
    showForm.value = true;
};
const openEdit = (item) => {
    editingItem.value = item;
    form.defaults(blankForm());
    form.title = item.title;
    form.description = item.description || '';
    form.category = item.category || '';
    form.cover_url = item.cover_url || '';
    form.ebook_url = item.ebook_url || '';
    form.material_url = item.material_url || '';
    form.clearErrors();
    showForm.value = true;
};
const saveItem = () => {
    const options = { preserveScroll: true, onSuccess: () => { showForm.value = false; form.reset(); } };
    const url = route(`${routeName.value}.${editingItem.value ? 'update' : 'store'}`, editingItem.value?.id);
    editingItem.value ? form.put(url, options) : form.post(url, options);
};
const openDetails = (item) => router.get(route(`${routeName.value}.show`, item.id), {}, { preserveState: true, preserveScroll: true });
const closeDetails = () => router.get(route(`${routeName.value}.index`), {}, { preserveState: true, preserveScroll: true });
const removeItem = () => router.delete(route(`${routeName.value}.destroy`, deletingItem.value.id), { preserveScroll: true, onSuccess: () => { deletingItem.value = null; } });
const submitSearch = () => router.get(route(`${routeName.value}.index`), { search: search.value || undefined }, { preserveState: true, preserveScroll: true });
const sortBy = (column) => {
    const direction = props.filters.sort === column && props.filters.direction === 'asc' ? 'desc' : 'asc';
    router.get(route(`${routeName.value}.index`), { search: search.value || undefined, sort: column, direction }, { preserveState: true, preserveScroll: true });
};
const paginationLabel = (label) => label.replace('&laquo;', '‹').replace('&raquo;', '›');
const formatDate = (date) => new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(date));
</script>

<template>
    <Head :title="title" />
    <AuthenticatedLayout>
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><div class="flex items-center gap-2 text-xs font-medium text-slate-400"><span>Workspace</span><span>/</span><span class="text-slate-600">{{ title }}</span></div><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ title }}</h1><p class="mt-1.5 text-sm text-slate-500">Simpan dan temukan kembali materi {{ isEbook ? 'bacaan' : 'belajar' }} Anda.</p></div>
            <button @click="openCreate" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700"><Plus :size="17" /> Tambah {{ isEbook ? 'ebook' : 'tutorial' }}</button>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5"><div><h2 class="text-sm font-bold text-slate-900">Semua {{ title.toLowerCase() }}</h2><p class="mt-1 text-xs text-slate-500">{{ items.total }} data di akun Anda</p></div><form @submit.prevent="submitSearch" class="relative w-full sm:w-72"><Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" /><input v-model="search" type="search" :placeholder="`Cari ${title.toLowerCase()}...`" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-xs outline-none focus:border-blue-300 focus:bg-white focus:ring-2 focus:ring-blue-100" /></form></div>
            <div v-if="items.data.length" class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left">
                    <thead><tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500"><th class="w-14 px-5 py-3.5">No.</th><th class="px-5 py-3.5"><button @click="sortBy('title')" class="inline-flex items-center gap-1.5">Judul <component :is="filters.sort === 'title' ? (filters.direction === 'asc' ? ArrowUp : ArrowDown) : ArrowUpDown" :size="13" /></button></th><th class="px-5 py-3.5">Kategori</th><th class="px-5 py-3.5">Tautan</th><th class="px-5 py-3.5"><button @click="sortBy('created_at')" class="inline-flex items-center gap-1.5">Dibuat <component :is="filters.sort === 'created_at' ? (filters.direction === 'asc' ? ArrowUp : ArrowDown) : ArrowUpDown" :size="13" /></button></th><th class="px-5 py-3.5 text-right">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="(item, index) in items.data" :key="item.id" class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-4 text-xs text-slate-400">{{ items.from + index }}</td>
                            <td class="px-5 py-4"><div class="flex items-center gap-3"><img v-if="isEbook && item.cover_url" :src="item.cover_url" :alt="`Sampul ${item.title}`" class="h-10 w-8 rounded-md border border-slate-200 object-cover" /><span v-else class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600"><component :is="icon" :size="16" /></span><span class="max-w-[240px] truncate text-sm font-semibold text-slate-800">{{ item.title }}</span></div></td>
                            <td class="px-5 py-4"><span v-if="item.category" class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-medium text-slate-600">{{ item.category }}</span><span v-else class="text-xs text-slate-300">—</span></td>
                            <td class="px-5 py-4"><a :href="item[primaryUrlField]" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:text-blue-800"><ExternalLink :size="13" /> Buka materi</a></td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ formatDate(item.created_at) }}</td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-1"><button @click="openDetails(item)" title="Detail" class="rounded-lg p-2 text-slate-400 hover:bg-blue-50 hover:text-blue-600"><component :is="icon" :size="15" /></button><button @click="openEdit(item)" title="Edit" class="rounded-lg p-2 text-slate-400 hover:bg-amber-50 hover:text-amber-600"><Pencil :size="15" /></button><button @click="deletingItem = item" title="Hapus" class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600"><Trash2 :size="15" /></button></div></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="px-5 py-16 text-center"><span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 text-slate-400"><component :is="icon" :size="24" /></span><h3 class="mt-4 text-sm font-bold text-slate-800">{{ filters.search ? 'Data tidak ditemukan' : `Belum ada ${title.toLowerCase()}` }}</h3><p class="mt-1 text-xs text-slate-500">{{ filters.search ? 'Coba kata kunci lain.' : 'Tambahkan materi pertama Anda.' }}</p><button v-if="!filters.search" @click="openCreate" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600"><Plus :size="15" /> Tambah {{ isEbook ? 'ebook' : 'tutorial' }}</button><button v-else @click="search = ''; submitSearch()" class="mt-4 text-xs font-semibold text-blue-600">Hapus pencarian</button></div>
            <div v-if="items.links?.length > 3" class="flex flex-col gap-3 border-t border-slate-100 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-5"><p class="text-xs text-slate-500">Menampilkan {{ items.from }}–{{ items.to }} dari {{ items.total }}</p><div class="flex flex-wrap gap-1"><Link v-for="(link, i) in items.links" :key="i" :href="link.url || '#'" preserve-scroll :class="['min-w-8 rounded-lg px-2.5 py-2 text-center text-xs font-medium', link.active ? 'bg-blue-600 text-white' : link.url ? 'text-slate-600 hover:bg-slate-100' : 'cursor-not-allowed text-slate-300']">{{ paginationLabel(link.label) }}</Link></div></div>
        </div>

        <Modal :show="showForm" max-width="2xl" @close="showForm = false">
            <form @submit.prevent="saveItem" class="p-6 sm:p-7"><div class="flex items-start justify-between"><div><h2 class="text-lg font-bold text-slate-900">{{ editingItem ? `Edit ${title.toLowerCase()}` : `Tambah ${isEbook ? 'ebook' : 'tutorial'}` }}</h2><p class="mt-1 text-xs text-slate-500">Informasi tersimpan ke database akun Anda.</p></div><button type="button" @click="showForm = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100"><X :size="18" /></button></div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2"><label class="mb-1.5 block text-xs font-semibold text-slate-700">Judul <span class="text-rose-500">*</span></label><input v-model="form.title" required maxlength="255" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-50" /><p v-if="form.errors.title || formErrors.title" class="mt-1 text-xs text-rose-600">{{ form.errors.title || formErrors.title }}</p></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-700">Kategori</label><input v-model="form.category" maxlength="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-50" placeholder="Contoh: Desain" /><p v-if="form.errors.category || formErrors.category" class="mt-1 text-xs text-rose-600">{{ form.errors.category || formErrors.category }}</p></div>
                    <div v-if="isEbook"><label class="mb-1.5 block text-xs font-semibold text-slate-700">URL sampul</label><input v-model="form.cover_url" type="url" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-50" placeholder="https://" /><p v-if="form.errors.cover_url || formErrors.cover_url" class="mt-1 text-xs text-rose-600">{{ form.errors.cover_url || formErrors.cover_url }}</p></div>
                    <div :class="isEbook ? 'sm:col-span-2' : 'sm:col-span-1'"><label class="mb-1.5 block text-xs font-semibold text-slate-700">{{ primaryUrlLabel }} <span class="text-rose-500">*</span></label><input v-model="form[primaryUrlField]" type="url" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-50" placeholder="https://" /><p v-if="form.errors[primaryUrlField] || formErrors[primaryUrlField]" class="mt-1 text-xs text-rose-600">{{ form.errors[primaryUrlField] || formErrors[primaryUrlField] }}</p></div>
                    <div class="sm:col-span-2"><label class="mb-1.5 block text-xs font-semibold text-slate-700">Deskripsi</label><textarea v-model="form.description" rows="3" maxlength="5000" class="w-full resize-y rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-50" placeholder="Deskripsi singkat (opsional)" /><p v-if="form.errors.description || formErrors.description" class="mt-1 text-xs text-rose-600">{{ form.errors.description || formErrors.description }}</p></div>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5"><button type="button" @click="showForm = false" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button><button type="submit" :disabled="form.processing" class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 disabled:opacity-60">{{ form.processing ? 'Menyimpan...' : 'Simpan' }}</button></div>
            </form>
        </Modal>

        <Modal :show="!!selectedItem" max-width="xl" @close="closeDetails">
            <div v-if="selectedItem" class="p-6 sm:p-7"><div class="flex items-start justify-between"><div class="flex items-center gap-3"><img v-if="isEbook && selectedItem.cover_url" :src="selectedItem.cover_url" :alt="`Sampul ${selectedItem.title}`" class="h-14 w-11 rounded-lg border border-slate-200 object-cover" /><span v-else class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-blue-600"><component :is="icon" :size="20" /></span><div><p class="text-xs font-medium text-blue-600">{{ title }} detail</p><h2 class="mt-1 text-lg font-bold text-slate-900">{{ selectedItem.title }}</h2></div></div><button @click="closeDetails" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100"><X :size="18" /></button></div>
                <span v-if="selectedItem.category" class="mt-5 inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-medium text-slate-600">{{ selectedItem.category }}</span><p v-if="selectedItem.description" class="mt-4 whitespace-pre-wrap text-sm leading-7 text-slate-600">{{ selectedItem.description }}</p><p v-else class="mt-4 text-sm italic text-slate-400">Belum ada deskripsi.</p><a :href="selectedItem[primaryUrlField]" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-2.5 text-xs font-semibold text-blue-700 hover:bg-blue-100"><ExternalLink :size="15" /> Buka {{ isEbook ? 'ebook' : 'materi' }}</a><div class="mt-6 border-t border-slate-100 pt-4 text-[11px] text-slate-500">Dibuat {{ formatDate(selectedItem.created_at) }} · Diperbarui {{ formatDate(selectedItem.updated_at) }}</div><div class="mt-4 flex justify-end gap-2"><button @click="closeDetails" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Tutup</button><button @click="closeDetails(); openEdit(selectedItem)" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700"><Pencil :size="14" /> Edit</button></div>
            </div>
        </Modal>
        <Modal :show="!!deletingItem" max-width="md" @close="deletingItem = null"><div class="p-6"><div class="grid h-11 w-11 place-items-center rounded-full bg-rose-50 text-rose-600"><Trash2 :size="19" /></div><h2 class="mt-4 text-base font-bold text-slate-900">Hapus {{ isEbook ? 'ebook' : 'tutorial' }}?</h2><p class="mt-2 text-sm text-slate-500"><strong class="text-slate-700">{{ deletingItem?.title }}</strong> akan dihapus permanen.</p><div class="mt-6 flex justify-end gap-2"><button @click="deletingItem = null" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600">Batal</button><button @click="removeItem" class="rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-rose-700">Ya, hapus</button></div></div></Modal>
    </AuthenticatedLayout>
</template>
