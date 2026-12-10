<template>
        <h1>Playlists</h1>
        <Link :href="route('playlists.create')" class="px-4 py-2 bg-black text-white rounded">
            Créer une playlist
        </Link>
        <template v-for="playlist in playlists" :key="playlist.uuid">
            <Playlist :playlist="playlist" />
        </template>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'
    import { Link } from '@inertiajs/vue3';
    import Playlist from '@/Components/Playlist.vue'

    export default {
        name : 'Index',
        layout:MusicLayout,

        props: {
            playlists: Array,
        },
        components: {
            Link,
            Playlist
        }
    };
</script>