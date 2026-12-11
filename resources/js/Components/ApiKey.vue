
<template>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-6 py-5 hover:bg-gray-50 transition-colors">
        <div class="min-w-0">
            <h3 class="font-semibold text-gray-900 truncate">{{ apikey.name }}</h3>
            <p class="text-sm text-gray-500 mt-1">Créée le {{ formatDate(apikey.created_at) }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <Link
                :href="route('apikeys.edit', apikey.uuid)"
                class="px-4 py-2 text-sm font-medium border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors">
                Modifier
            </Link>
            <button
                type="button"
                @click="destroy"
                class="px-4 py-2 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 transition-colors">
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