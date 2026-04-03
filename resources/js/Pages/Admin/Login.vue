<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post('/admin/login', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Admin Login" />

    <main class="rsvp-shell flex min-h-dvh items-center justify-center">
        <section class="w-full max-w-md rounded-2xl border border-[#e2cfb2] bg-white/90 p-6 shadow-xl sm:p-8">
            <p class="text-xs uppercase tracking-[0.22em] text-[#8b6f54]">Painel Administrativo</p>
            <h1 class="mt-2 text-2xl font-semibold text-[#2f241d]">Acesso do casal</h1>

            <form class="mt-6 space-y-4" @submit.prevent="submit">
                <label class="block text-sm font-medium text-[#4d3d30]">
                    Email
                    <input
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        class="mt-2 w-full rounded-xl border border-[#d8c3a7] bg-white px-4 py-3 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                        placeholder="kawan@casamento.local"
                    >
                    <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                </label>

                <label class="block text-sm font-medium text-[#4d3d30]">
                    Senha
                    <input
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        class="mt-2 w-full rounded-xl border border-[#d8c3a7] bg-white px-4 py-3 outline-none transition focus:border-[#9a7b5a] focus:ring-2 focus:ring-[#9a7b5a]/20"
                        placeholder="********"
                    >
                    <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
                </label>

                <label class="flex items-center gap-2 text-sm text-[#5d4a3a]">
                    <input v-model="form.remember" type="checkbox" class="size-4 rounded border-[#cdb595] text-[#2f8f4e] focus:ring-[#2f8f4e]/30">
                    Manter conectado
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-xl bg-[#2f8f4e] px-4 py-3 font-semibold text-white transition hover:bg-[#267442] disabled:cursor-not-allowed disabled:opacity-70"
                >
                    {{ form.processing ? 'Entrando...' : 'Entrar no painel' }}
                </button>
            </form>
        </section>
    </main>
</template>
