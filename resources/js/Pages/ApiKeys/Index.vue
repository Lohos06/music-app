<template>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm font-medium text-indigo-600 mb-1">PARAMÈTRES DU COMPTE</p>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Clés API</h1>
                <p class="text-gray-500 mt-2">Gérez les clés API associées à votre compte.</p>
            </div>
            <Link
                :href="route('apikeys.create')"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                + Créer une clé
            </Link>
        </div>

        <div
            v-if="newApiKey"
            class="mb-6 p-5 bg-indigo-50 border border-indigo-200 rounded-xl">
            <div class="flex items-center gap-2 mb-2">
                <h2 class="font-semibold text-indigo-900">Votre nouvelle clé API</h2>
            </div>
            <p class="text-sm text-indigo-700 mb-3">Copiez et conservez cette clé en lieu sûr. Elle ne sera plus affichée.</p>
            <div class="bg-white border border-indigo-200 rounded-lg p-3">
                <p class="font-mono text-sm break-all text-gray-800">{{ newApiKey }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Vos clés API</h2>
                <p class="text-sm text-gray-500 mt-1">{{ apikeys.length }} clé(s) enregistrée(s)</p>
            </div>
            <div v-if="apikeys.length === 0" class="p-10 text-center">
                <h3 class="font-medium text-gray-800 mb-1">Aucune clé API</h3>
                <p class="text-sm text-gray-500">Vous n'avez pas encore créé de clé API.</p>
            </div>
            <div v-else class="divide-y divide-gray-100">
                <ApiKey
                    v-for="apikey in apikeys"
                    :key="apikey.uuid"
                    :apikey="apikey"/>
            </div>
        </div>
    </div>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue'
import ApiKey from '@/Components/ApiKey.vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()

export default {
    name: 'Index',
    layout: MusicLayout,

    components: {
        Link,
        ApiKey
    },

    props: {
        apikeys: Array
    },

    data() {
        return {
            newApiKey: page.props.flash.newApiKey,
            timeout: null
        }
    },

    mounted() {
        if (this.newApiKey) {
            this.timeout = setTimeout(() => {
                this.newApiKey = null
            }, 10000)
        }
    },

    beforeUnmount() {
        clearTimeout(this.timeout)
    }
}
</script>
```