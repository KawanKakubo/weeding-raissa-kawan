<script setup>
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';

const props = defineProps({
    families: {
        type: Array,
        required: true,
    },
});

const page = usePage();

const flashSuccess = computed(() => page.props.flash?.success ?? null);
const adminName = computed(() => page.props.auth?.admin?.name ?? 'Admin');

const familyForm = useForm({
    name: '',
    guests: [
        {
            name: '',
            phone: '',
            is_family_head: true,
            rsvp_status: 'pending',
            dietary_restrictions: 'none',
            child_age: null,
        },
    ],
});

const addGuestForms = reactive({});
const guestForms = reactive({});
const familyNameForms = reactive({});

const ensureForms = () => {
    for (const family of props.families) {
        if (!familyNameForms[family.id]) {
            familyNameForms[family.id] = useForm({
                name: family.name,
            });
        }

        if (!addGuestForms[family.id]) {
            addGuestForms[family.id] = useForm({
                name: '',
                phone: '',
                is_family_head: false,
                rsvp_status: 'pending',
                dietary_restrictions: 'none',
                child_age: null,
            });
        }

        for (const guest of family.guests) {
            if (!guestForms[guest.id]) {
                guestForms[guest.id] = useForm({
                    name: guest.name,
                    phone: guest.phone ?? '',
                    is_family_head: !!guest.is_family_head,
                    rsvp_status: guest.rsvp_status,
                    dietary_restrictions: guest.dietary_restrictions ?? 'none',
                    child_age: guest.child_age,
                });
            }
        }
    }
};

ensureForms();

const addDraftGuest = () => {
    familyForm.guests.push({
        name: '',
        phone: '',
        is_family_head: false,
        rsvp_status: 'pending',
        dietary_restrictions: 'none',
        child_age: null,
    });
};

const removeDraftGuest = (index) => {
    if (familyForm.guests.length === 1) return;

    familyForm.guests.splice(index, 1);
};

const submitFamily = () => {
    familyForm.post('/admin/families', {
        preserveScroll: true,
        onSuccess: () => {
            familyForm.reset();
            familyForm.name = '';
            familyForm.guests = [
                {
                    name: '',
                    phone: '',
                    is_family_head: true,
                    rsvp_status: 'pending',
                    dietary_restrictions: 'none',
                    child_age: null,
                },
            ];
        },
    });
};

const submitAddGuest = (familyId) => {
    const form = addGuestForms[familyId];
    form.post(`/admin/families/${familyId}/guests`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            form.rsvp_status = 'pending';
            form.dietary_restrictions = 'none';
        },
    });
};

const saveFamilyName = (familyId) => {
    familyNameForms[familyId].put(`/admin/families/${familyId}`, {
        preserveScroll: true,
    });
};

const removeFamily = (familyId) => {
    if (!confirm('Deseja remover a familia inteira? Todos os convidados dela serao excluidos.')) return;

    router.delete(`/admin/families/${familyId}`, {
        preserveScroll: true,
    });
};

const saveGuest = (guestId) => {
    guestForms[guestId].put(`/admin/guests/${guestId}`, {
        preserveScroll: true,
    });
};

const removeGuest = (guestId) => {
    if (!confirm('Deseja remover este convidado?')) return;

    router.delete(`/admin/guests/${guestId}`, {
        preserveScroll: true,
    });
};

const regenerateToken = (guestId) => {
    router.post(`/admin/guests/${guestId}/token`, {}, { preserveScroll: true });
};

const statusOptions = [
    { value: 'pending', label: 'Pendente' },
    { value: 'attending', label: 'VOU' },
    { value: 'declined', label: 'NAO VOU' },
];

const dietOptions = [
    { value: 'none', label: 'Nenhuma' },
    { value: 'vegan', label: 'Vegano' },
    { value: 'lactose', label: 'Lactose' },
    { value: 'celiac', label: 'Celiaco' },
];

const logout = () => {
    router.post('/admin/logout');
};
</script>

<template>
    <Head title="Admin - Cadastro de Convidados" />

    <main class="rsvp-shell">
        <section class="mx-auto max-w-7xl space-y-6">
            <header class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e1cfb1] bg-white/85 p-4 shadow-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#8b6f54]">Painel Administrativo</p>
                    <h1 class="mt-1 text-2xl font-semibold text-[#2f241d]">Cadastro Dinamico de Familias e Convidados</h1>
                    <p class="text-sm text-[#6d5846]">Logado como {{ adminName }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="rounded-xl border border-[#cdb595] bg-[#fff8ee] px-4 py-2 text-sm font-semibold text-[#4d3d30] transition hover:bg-[#f8f0e3]"
                        @click="router.get('/admin/dashboard')"
                    >
                        Ver Confirmacoes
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

            <section class="grid gap-5 xl:grid-cols-[1.05fr,1.45fr]">
                <article class="rsvp-card space-y-4">
                    <h2 class="text-lg font-semibold text-[#2f241d]">Cadastrar nova familia</h2>

                    <label class="block text-sm text-[#5a4839]">
                        Nome da familia
                        <input
                            v-model="familyForm.name"
                            type="text"
                            class="mt-1 w-full rounded-xl border border-[#d8c3a7] bg-white px-3 py-2 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                            placeholder="Ex: Familia Almeida"
                        >
                        <p v-if="familyForm.errors.name" class="mt-1 text-xs text-red-600">{{ familyForm.errors.name }}</p>
                    </label>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-[#4e3d2f]">Membros da familia</p>
                            <button
                                type="button"
                                class="rounded-lg border border-[#d2b99a] px-3 py-1 text-xs font-medium text-[#5a4636] hover:bg-[#f9f3e8]"
                                @click="addDraftGuest"
                            >
                                + Adicionar membro
                            </button>
                        </div>

                        <div
                            v-for="(member, index) in familyForm.guests"
                            :key="`new-guest-${index}`"
                            class="rounded-xl border border-[#eadcc9] bg-[#fffdf9] p-3"
                        >
                            <div class="grid gap-2 sm:grid-cols-2">
                                <input
                                    v-model="member.name"
                                    type="text"
                                    class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]"
                                    placeholder="Nome"
                                >
                                <input
                                    v-model="member.phone"
                                    type="text"
                                    class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]"
                                    placeholder="Telefone"
                                >
                            </div>

                            <div class="mt-2 grid gap-2 sm:grid-cols-[1fr,1fr,auto]">
                                <select v-model="member.rsvp_status" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]">
                                    <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                                </select>

                                <label class="flex items-center gap-2 rounded-lg border border-[#dcc7aa] px-3 py-2 text-xs font-medium text-[#5a4636]">
                                    <input v-model="member.is_family_head" type="checkbox" class="size-4">
                                    Chefe de familia
                                </label>

                                <button
                                    type="button"
                                    class="rounded-lg border border-[#e8c5c5] px-3 py-2 text-xs font-medium text-[#8b3d3d] hover:bg-[#fff1f1]"
                                    @click="removeDraftGuest(index)"
                                >
                                    Remover
                                </button>
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        :disabled="familyForm.processing"
                        class="w-full rounded-xl bg-[#2f8f4e] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#267442] disabled:opacity-70"
                        @click="submitFamily"
                    >
                        {{ familyForm.processing ? 'Salvando...' : 'Salvar Familia' }}
                    </button>
                </article>

                <article class="space-y-4">
                    <h2 class="text-lg font-semibold text-[#2f241d]">Familias cadastradas</h2>

                    <div v-if="families.length === 0" class="rsvp-card text-sm text-[#6d5846]">
                        Nenhuma familia cadastrada ainda.
                    </div>

                    <div v-for="family in families" :key="family.id" class="rsvp-card space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="w-full max-w-xl">
                                <label class="block text-xs uppercase tracking-[0.12em] text-[#8b6f54]">Nome da família</label>
                                <div class="mt-1 flex flex-wrap items-center gap-2">
                                    <input
                                        v-model="familyNameForms[family.id].name"
                                        type="text"
                                        class="min-w-64 flex-1 rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]"
                                    >
                                    <button
                                        type="button"
                                        class="rounded-lg bg-[#2f8f4e] px-3 py-2 text-xs font-semibold text-white"
                                        @click="saveFamilyName(family.id)"
                                    >
                                        Salvar família
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-lg border border-[#ebc6c6] bg-white px-3 py-2 text-xs font-medium text-[#8b3d3d]"
                                        @click="removeFamily(family.id)"
                                    >
                                        Excluir família
                                    </button>
                                </div>
                                <p class="mt-1 text-xs text-[#7d6651]">{{ family.guests_count }} convidado(s)</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="guest in family.guests"
                                :key="guest.id"
                                class="rounded-xl border border-[#eadcc9] bg-[#fffdf9] p-3"
                            >
                                <div class="grid gap-2 lg:grid-cols-[1.3fr,1fr,150px,160px]">
                                    <input v-model="guestForms[guest.id].name" type="text" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]">
                                    <input v-model="guestForms[guest.id].phone" type="text" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]" placeholder="Telefone">
                                    <select v-model="guestForms[guest.id].rsvp_status" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]">
                                        <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                                    </select>
                                    <label class="flex items-center gap-2 rounded-lg border border-[#dcc7aa] px-3 py-2 text-xs font-medium text-[#5a4636]">
                                        <input v-model="guestForms[guest.id].is_family_head" type="checkbox" class="size-4">
                                        Chefe de familia
                                    </label>
                                </div>

                                <div class="mt-2 grid gap-2 lg:grid-cols-[180px,130px,1fr]">
                                    <select v-model="guestForms[guest.id].dietary_restrictions" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]">
                                        <option v-for="diet in dietOptions" :key="diet.value" :value="diet.value">{{ diet.label }}</option>
                                    </select>
                                    <input v-model.number="guestForms[guest.id].child_age" type="number" min="0" max="17" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]" placeholder="Idade criança">
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" class="rounded-lg bg-[#2f8f4e] px-3 py-2 text-xs font-semibold text-white" @click="saveGuest(guest.id)">Salvar</button>
                                        <button type="button" class="rounded-lg border border-[#d4ba98] bg-white px-3 py-2 text-xs font-medium text-[#4d3d30]" @click="regenerateToken(guest.id)">Gerar Link</button>
                                        <button type="button" class="rounded-lg border border-[#ebc6c6] bg-white px-3 py-2 text-xs font-medium text-[#8b3d3d]" @click="removeGuest(guest.id)">Excluir</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl border border-dashed border-[#dcc7aa] bg-[#fffaf3] p-3">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-[#8b6f54]">Adicionar novo convidado nesta familia</p>
                            <div class="grid gap-2 lg:grid-cols-[1.3fr,1fr,160px,auto]">
                                <input v-model="addGuestForms[family.id].name" type="text" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]" placeholder="Nome">
                                <input v-model="addGuestForms[family.id].phone" type="text" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]" placeholder="Telefone">
                                <select v-model="addGuestForms[family.id].rsvp_status" class="rounded-lg border border-[#dcc7aa] px-3 py-2 text-sm outline-none focus:border-[#9a7b5a]">
                                    <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                                </select>
                                <button type="button" class="rounded-lg bg-[#2f8f4e] px-4 py-2 text-xs font-semibold text-white" @click="submitAddGuest(family.id)">
                                    Adicionar
                                </button>
                            </div>
                            <label class="mt-2 flex items-center gap-2 text-xs text-[#5a4636]">
                                <input v-model="addGuestForms[family.id].is_family_head" type="checkbox" class="size-4">
                                Definir como chefe de familia
                            </label>
                        </div>
                    </div>
                </article>
            </section>
        </section>
    </main>
</template>
