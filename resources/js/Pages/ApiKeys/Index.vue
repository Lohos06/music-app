```vue
<template>
    <div class="max-w-5xl mx-auto px-6 py-10">

        <!-- En-tête -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Clés API
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Gérez les clés API associées à votre compte.
                </p>
            </div>

            <Link
                :href="route('apikeys.create')"
                class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700 transition"
            >
                + Créer une clé
            </Link>
        </div>

        <!-- Nouvelle clé -->
        <div
            v-if="newApiKey"
            class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg"
        >
            <p class="font-medium text-green-800 mb-2">
                Votre nouvelle clé API
            </p>

            <p class="font-mono text-sm break-all text-green-900">
                {{ newApiKey }}
            </p>

            <p class="text-xs text-green-700 mt-2">
                Copiez cette clé maintenant, elle ne sera plus affichée.
            </p>
        </div>

        <!-- Liste des clés -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm">

            <div class="px-5 py-4 border-b border-gray-200">
                <h2 class="font-semibold text-gray-800">
                    Vos clés ({{ apikeys.length }})
                </h2>
            </div>

            <div v-if="apikeys.length === 0" class="p-8 text-center">
                <p class="text-gray-500">
                    Vous n'avez pas encore créé de clé API.
                </p>
            </div>

            <ApiKey
                v-for="apikey in apikeys"
                :key="apikey.uuid"
                :apikey="apikey"
            />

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