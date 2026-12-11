<template>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="mb-8">
            <p class="text-sm font-medium text-indigo-600 mb-1">PARAMÈTRES DU COMPTE</p>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ title }}</h1>
            <p class="text-gray-500 mt-2">Donnez un nom à votre clé API pour pouvoir l'identifier facilement.</p>
        </div>
        <form @submit.prevent="submit" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="mb-6">
                <label for="apikey-name" class="block text-sm font-semibold text-gray-700 mb-2">Nom de la clé API</label>
                <input
                    v-model="form.name"
                    type="text"
                    id="apikey-name"
                    placeholder="Exemple : Mon application"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    required/>
            </div>
            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-lg disabled:opacity-50">
                    {{ form.processing ? 'Enregistrement...' : submitLabel }}
                </button>
            </div>
        </form>
    </div>
</template>

<script>
import { useForm } from '@inertiajs/vue3'

export default {
    name: 'ApiKeyForm',

    props: {
        title: String,
        submitLabel: String,
        apikey: Object,
        mode: String,
    },

    data() {
        return {
            form: useForm({
                name: this.apikey?.name ?? '',
            })
        }
    },

    methods: {
        submit() {
            if (this.mode === 'edit') {
                this.form.put(route('apikeys.update', this.apikey.uuid))
            } else {
                this.form.post(route('apikeys.store'))
            }
        }
    }
}
</script>