<template>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm font-medium text-indigo-600 mb-1">BIBLIOTHÈQUE MUSICALE</p>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Mes playlists</h1>
                <p class="text-gray-500 mt-2">Organisez vos morceaux dans vos propres collections.</p>
            </div>
            <Link
                :href="route('playlists.create')"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 text-white font-medium rounded-xl shadow-sm hover:bg-indigo-700 hover:shadow-md transition-all">
                <span class="text-lg">+</span>
                Créer une playlist
            </Link>
        </div>

        <div v-if="playlists.length" class="flex flex-col gap-3">
            <Playlist
                v-for="playlist in playlists"
                :key="playlist.uuid"
                :playlist="playlist"/>
        </div>

        <div
            v-else
            class="flex flex-col items-center justify-center py-16 px-6 bg-white border border-gray-200 rounded-2xl text-center">
            <span class="text-4xl mb-4">🎵</span>
            <h2 class="text-lg font-semibold text-gray-800">Aucune playlist</h2>
            <p class="text-gray-500 mt-2">Créez votre première playlist pour organiser vos morceaux.</p>
        </div>
    </div>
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