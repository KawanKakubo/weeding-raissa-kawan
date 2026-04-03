<script setup>
import confetti from 'canvas-confetti';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    family: {
        type: Object,
        required: true,
    },
});

const dietaryOptions = [
    { value: 'none', label: 'Nenhuma' },
    { value: 'vegan', label: 'Vegano' },
    { value: 'lactose', label: 'Lactose' },
    { value: 'celiac', label: 'Celiaco' },
];

const form = useForm({
    guests: props.family.guests.map((guest) => ({
        id: guest.id,
        rsvp_status: guest.rsvp_status ?? 'declined',
        dietary_restrictions: guest.dietary_restrictions ?? 'none',
        child_age: guest.child_age ?? null,
    })),
});

const isAttending = (index) => form.guests[index].rsvp_status === 'attending';

const chooseStatus = (index, status) => {
    form.guests[index].rsvp_status = status;

    if (status !== 'attending') {
        form.guests[index].dietary_restrictions = 'none';
        form.guests[index].child_age = null;
    }
};

const submit = () => {
    form.post('/rsvp', {
        preserveScroll: true,
        onSuccess: () => {
            confetti({
                particleCount: 140,
                spread: 95,
                origin: { y: 0.65 },
                disableForReducedMotion: true,
            });
        },
    });
};
</script>

<template>
    <Head title="RSVP" />

    <main class="rsvp-shell">
        <section class="mx-auto w-full max-w-4xl">
            <header class="mb-6">
                <p class="text-xs uppercase tracking-[0.24em] text-[#8b6f54]">RSVP da Família</p>
                <h1 class="mt-2 text-3xl font-semibold text-[#2f241d] sm:text-4xl">
                    {{ family.name ?? 'Confirmação de Presença' }}
                </h1>
                <p class="mt-2 text-sm text-[#6f5a48]">
                    Escolha <strong class="text-[#2f241d]">VOU</strong> ou <strong class="text-[#2f241d]">NÃO VOU</strong>
                    para cada pessoa da família.
                </p>
            </header>

            <form class="space-y-4" @submit.prevent="submit">
                <article v-for="(guest, index) in family.guests" :key="guest.id" class="rsvp-card">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-[#2f241d]">{{ guest.name }}</h2>
                            <p v-if="guest.is_family_head" class="text-xs uppercase tracking-[0.18em] text-[#8b6f54]">
                                Chefe de família
                            </p>
                        </div>

                        <div class="flex w-full gap-2 sm:w-auto">
                            <button
                                type="button"
                                class="flex-1 rounded-xl px-4 py-3 text-sm font-bold tracking-wide text-white transition sm:min-w-36"
                                :class="isAttending(index) ? 'bg-emerald-600 shadow-lg shadow-emerald-600/25' : 'bg-emerald-500 hover:bg-emerald-600'"
                                @click="chooseStatus(index, 'attending')"
                            >
                                VOU
                            </button>

                            <button
                                type="button"
                                class="flex-1 rounded-xl px-4 py-3 text-sm font-bold tracking-wide text-white transition sm:min-w-36"
                                :class="!isAttending(index) ? 'bg-slate-600 shadow-lg shadow-slate-600/20' : 'bg-slate-500 hover:bg-slate-600'"
                                @click="chooseStatus(index, 'declined')"
                            >
                                NÃO VOU
                            </button>
                        </div>
                    </div>

                    <div v-if="isAttending(index)" class="mt-4 grid gap-3 md:grid-cols-2">
                        <label class="text-sm text-[#4d3d30]">
                            <span class="mb-1 block font-medium">Restrição Alimentar (Opcional)</span>
                            <select
                                v-model="form.guests[index].dietary_restrictions"
                                class="w-full rounded-xl border border-[#d8c3a7] bg-white px-3 py-2 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                            >
                                <option v-for="option in dietaryOptions" :key="option.value" :value="option.value">
                                    {{ option.label }}
                                </option>
                            </select>
                        </label>

                        <label class="text-sm text-[#4d3d30]">
                            <span class="mb-1 block font-medium">Idade (somente se for criança)</span>
                            <input
                                v-model.number="form.guests[index].child_age"
                                type="number"
                                min="0"
                                max="17"
                                class="w-full rounded-xl border border-[#d8c3a7] bg-white px-3 py-2 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                                placeholder="Ex: 7"
                            >
                        </label>
                    </div>
                </article>

                <div class="pt-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-2xl bg-[#2f8f4e] px-5 py-4 text-base font-semibold text-white transition hover:bg-[#277744] disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        {{ form.processing ? 'Salvando...' : 'Salvar confirmação' }}
                    </button>
                </div>

                <p v-if="form.recentlySuccessful" class="text-center text-sm font-medium text-emerald-700">
                    RSVP salvo com sucesso!
                </p>

                <p v-if="form.errors.guests" class="text-center text-sm text-red-600">
                    {{ form.errors.guests }}
                </p>
            </form>
        </section>
    </main>
</template>
