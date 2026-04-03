<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    phone: '',
});

const submit = () => {
    form.post('/login/phone', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Acesso RSVP" />

    <main class="rsvp-shell flex items-center justify-center">
        <section class="w-full max-w-md rounded-3xl border border-[#e4d3b8] bg-white/90 p-6 shadow-lg backdrop-blur sm:p-8">
            <p class="text-xs uppercase tracking-[0.22em] text-[#8b6f54]">Kawan &amp; Raissa Wedding Experience</p>
            <h1 class="mt-3 text-2xl font-semibold text-[#2f241d] sm:text-3xl">Confirme sua presença</h1>
            <p class="mt-2 text-sm text-[#6f5a48]">
                Digite seu celular para entrar rapidamente e responder o RSVP da sua família.
            </p>

            <form class="mt-6 space-y-4" @submit.prevent="submit">
                <div>
                    <label for="phone" class="mb-2 block text-sm font-medium text-[#4d3d30]">Número do celular</label>
                    <input
                        id="phone"
                        v-model="form.phone"
                        type="tel"
                        autocomplete="tel"
                        inputmode="tel"
                        placeholder="(43) 99999-9999"
                        class="w-full rounded-xl border border-[#d8c3a7] bg-white px-4 py-3 text-base outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/25"
                    >
                    <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">{{ form.errors.phone }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-xl bg-[#2f8f4e] px-4 py-3 text-base font-semibold text-white transition hover:bg-[#267442] disabled:cursor-not-allowed disabled:opacity-70"
                >
                    {{ form.processing ? 'Entrando...' : 'Entrar' }}
                </button>
            </form>
        </section>
    </main>
</template>
