
<template>
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md hover:border-gray-300 transition-all duration-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-lg font-semibold text-gray-900 truncate">{{ playlist.title }}</h2>
                <p class="text-sm text-gray-500 mt-1">Créée par {{ playlist.users.name }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <Link
                    :href="route('playlists.show', playlist.uuid)"
                    class="px-4 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                    Voir
                </Link>
                <Link
                    :href="route('playlists.edit', playlist.uuid)"
                    class="px-4 py-2 text-sm font-medium border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Modifier
                </Link>
                <Link
                    :href="route('playlists.destroy', playlist.uuid)"
                    method="delete"
                    as="button"
                    class="px-4 py-2 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                    Supprimer
                </Link>
            </div>
        </div>
    </div>
</template>


<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        props: {
            playlist: Object,
        },
        components: {
            Link
        }
    };
</script>