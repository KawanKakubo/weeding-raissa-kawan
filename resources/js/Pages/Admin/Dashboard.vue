<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';

const props = defineProps({
    guests: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    stats: {
        type: Object,
        required: true,
    },
});

const page = usePage();

const adminName = computed(() => page.props.auth?.admin?.name ?? 'Admin');
const flashSuccess = computed(() => page.props.flash?.success ?? null);

const form = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? 'all',
});

const statusLabel = (status) => {
    if (status === 'attending') return 'VOU';
    if (status === 'declined') return 'NAO VOU';

    return 'PENDENTE';
};

const statusClass = (status) => {
    if (status === 'attending') return 'bg-emerald-100 text-emerald-800';
    if (status === 'declined') return 'bg-slate-200 text-slate-700';

    return 'bg-amber-100 text-amber-800';
};

const applyFilters = () => {
    router.get('/admin/dashboard', form, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
};

const goToPage = (url) => {
    if (!url) return;

    router.visit(url, {
        preserveScroll: true,
        preserveState: true,
    });
};

const logout = () => {
    router.post('/admin/logout');
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <main class="rsvp-shell">
        <section class="mx-auto max-w-6xl space-y-5">
            <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#e1cfb1] bg-white/85 p-4 shadow-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#8b6f54]">Painel RSVP</p>
                    <h1 class="mt-1 text-2xl font-semibold text-[#2f241d]">Ola, {{ adminName }}</h1>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        class="rounded-xl border border-[#cdb595] bg-[#fff8ee] px-4 py-2 text-sm font-semibold text-[#4d3d30] transition hover:bg-[#f8f0e3]"
                        @click="router.get('/admin/guests')"
                    >
                        Cadastrar Familias e Convidados
                    </button>
                    <button
                        type="button"
                        class="rounded-xl border border-[#d7bf9f] bg-white px-4 py-2 text-sm font-medium text-[#4d3d30] transition hover:bg-[#f8f2e8]"
                        @click="logout"
                    >
                        Sair
                    </button>
                </div>
            </header>

            <p v-if="flashSuccess" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ flashSuccess }}
            </p>

            <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rsvp-card">
                    <p class="text-xs uppercase tracking-[0.16em] text-[#8b6f54]">Total</p>
                    <p class="mt-2 text-2xl font-semibold text-[#2f241d]">{{ stats.total }}</p>
                </article>
                <article class="rsvp-card">
                    <p class="text-xs uppercase tracking-[0.16em] text-[#8b6f54]">VOU</p>
                    <p class="mt-2 text-2xl font-semibold text-emerald-700">{{ stats.attending }}</p>
                </article>
                <article class="rsvp-card">
                    <p class="text-xs uppercase tracking-[0.16em] text-[#8b6f54]">NAO VOU</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-700">{{ stats.declined }}</p>
                </article>
                <article class="rsvp-card">
                    <p class="text-xs uppercase tracking-[0.16em] text-[#8b6f54]">Pendente</p>
                    <p class="mt-2 text-2xl font-semibold text-amber-700">{{ stats.pending }}</p>
                </article>
            </section>

            <section class="rsvp-card space-y-4">
                <div class="grid gap-3 md:grid-cols-[1fr,220px,120px]">
                    <input
                        v-model="form.search"
                        type="text"
                        placeholder="Buscar por nome, telefone ou familia"
                        class="w-full rounded-xl border border-[#d8c3a7] bg-white px-4 py-2.5 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                        @keydown.enter.prevent="applyFilters"
                    >

                    <select
                        v-model="form.status"
                        class="w-full rounded-xl border border-[#d8c3a7] bg-white px-4 py-2.5 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                    >
                        <option value="all">Todos os status</option>
                        <option value="pending">Pendente</option>
                        <option value="attending">VOU</option>
                        <option value="declined">NAO VOU</option>
                    </select>

                    <button
                        type="button"
                        class="rounded-xl bg-[#2f8f4e] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#267442]"
                        @click="applyFilters"
                    >
                        Filtrar
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#e9dcc8] text-left text-sm">
                        <thead>
                            <tr class="text-xs uppercase tracking-[0.12em] text-[#8b6f54]">
                                <th class="px-3 py-2">Convidado</th>
                                <th class="px-3 py-2">Familia</th>
                                <th class="px-3 py-2">Telefone</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2">Detalhes</th>
                                <th class="px-3 py-2">Atualizado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f0e5d4]">
                            <tr v-for="guest in guests.data" :key="guest.id">
                                <td class="px-3 py-3">
                                    <div class="font-medium text-[#2f241d]">{{ guest.name }}</div>
                                    <div v-if="guest.is_family_head" class="text-xs text-[#8b6f54]">Chefe de familia</div>
                                </td>
                                <td class="px-3 py-3 text-[#5c4a3b]">{{ guest.family_name ?? '-' }}</td>
                                <td class="px-3 py-3 text-[#5c4a3b]">{{ guest.phone ?? '-' }}</td>
                                <td class="px-3 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="statusClass(guest.rsvp_status)">
                                        {{ statusLabel(guest.rsvp_status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-[#5c4a3b]">
                                    <span class="block">{{ guest.dietary_restrictions ?? 'Sem restricao' }}</span>
                                    <span class="block text-xs text-[#8b6f54]">Idade: {{ guest.child_age ?? '-' }}</span>
                                </td>
                                <td class="px-3 py-3 text-[#5c4a3b]">{{ guest.updated_at ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav class="flex flex-wrap gap-2">
                    <button
                        v-for="link in guests.links"
                        :key="`${link.label}-${link.url}`"
                        type="button"
                        class="rounded-lg border px-3 py-1.5 text-sm transition"
                        :class="link.active ? 'border-[#2f8f4e] bg-[#2f8f4e] text-white' : 'border-[#d7bf9f] bg-white text-[#4d3d30] hover:bg-[#f8f2e8]'"
                        :disabled="!link.url"
                        @click="goToPage(link.url)"
                        v-html="link.label"
                    />
                </nav>
            </section>
        </section>
    </main>
</template>
