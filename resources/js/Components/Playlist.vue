<template>
    <div class="bg-white rounded shadow p-4">
        <h2 class="text-lg font-bold mb-2">{{ playlist.title }}</h2>
        <p>Créée par : {{ playlist.users.name }}</p>
        <div class="mt-4">
            <Link :href="route('playlists.show', playlist.uuid)" class="px-4 py-2 bg-green-500 text-white rounded mr-2">
                Voir
            </Link>
            <Link :href="route('playlists.edit', playlist.uuid)" class="px-4 py-2 bg-blue-500 text-white rounded mr-2">
                Modifier
            </Link>
            <Link
                :href="route('playlists.destroy', playlist.uuid)"
                method="delete"
                as="button"
                class="px-4 py-2 bg-red-500 text-white rounded"
            >
                Supprimer
            </Link>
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