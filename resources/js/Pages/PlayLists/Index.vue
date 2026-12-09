<template>
    <MusicLayout>
        <template #title>
            Playlists
        </template>
        <template #action>
            <Link :href="route('playlists.create')" class="px-4 py-2 bg-black text-white rounded">
                Créer une playlist
            </Link>
        </template>
        <template #content>
            <template v-for="playlist in playlists" :key="playlist.uuid">
                <Playlist :playlist="playlist" />
            </template>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'
    import { Link } from '@inertiajs/vue3';
    import Playlist from '@/Components/Playlist.vue'

    export default {
        props: {
            playlists: Array,
        },
        components: {
            MusicLayout,
            Link,
            Playlist
        }
    };
</script>