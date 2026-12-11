<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.transform(data => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Connexion" />

    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-6 py-10">
        <div class="w-full max-w-md">

            <!-- En-tête -->
            <div class="text-center mb-8">
                <p class="text-sm font-medium text-indigo-600 mb-2">
                    BIBLIOTHÈQUE MUSICALE
                </p>

                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
                    Connexion
                </h1>

                <p class="text-gray-500 mt-2">
                    Connectez-vous pour retrouver vos musiques.
                </p>
            </div>

            <!-- Formulaire -->
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8">

                <div v-if="status" class="mb-5 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="flex flex-col gap-5">

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse email
                        </label>

                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="exemple@email.com"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                        >

                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Mot de passe
                        </label>

                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Votre mot de passe"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                        >

                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Options -->
                    <div class="flex items-center justify-between gap-3">

                        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            >
                            Se souvenir de moi
                        </label>

                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm text-indigo-600 hover:text-indigo-700 hover:underline"
                        >
                            Mot de passe oublié ?
                        </Link>

                    </div>

                    <!-- Bouton -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 bg-indigo-600 text-white font-medium rounded-xl shadow-sm hover:bg-indigo-700 hover:shadow-md disabled:opacity-50 transition-all"
                    >
                        {{ form.processing ? 'Connexion...' : 'Se connecter' }}
                    </button>

                </form>
            </div>

        </div>
    </div>
</template>