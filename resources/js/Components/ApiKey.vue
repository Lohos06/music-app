<template>
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 hover:bg-gray-50 transition">

        <!-- Informations -->
        <div class="min-w-0">
            <h3 class="font-medium text-gray-900">
                {{ apikey.name }}
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Créée le {{ formatDate(apikey.created_at) }}
            </p>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2 ml-4 shrink-0">
            <Link
                :href="route('apikeys.edit', apikey.uuid)"
                class="px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100 transition"
            >
                Modifier
            </Link>

            <button
                @click="destroy"
                class="px-3 py-2 text-sm text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition"
            >
                Supprimer
            </button>
        </div>

    </div>
</template>

<script>
import { Link, router } from '@inertiajs/vue3'

export default {
    name: 'ApiKey',

    components: {
        Link
    },

    props: {
        apikey: Object
    },

    methods: {
        formatDate(date) {
            return new Date(date).toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            })
        },

        destroy() {
            if (confirm('Voulez-vous vraiment supprimer cette clé API ?')) {
                router.delete(route('apikeys.destroy', this.apikey.uuid))
            }
        }
    }
}
</script>