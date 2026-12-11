<template>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm font-medium text-indigo-600 mb-1">BIBLIOTHÈQUE MUSICALE</p>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Mes musiques</h1>
                <p class="text-gray-500 mt-2">Retrouvez et écoutez vos morceaux préférés.</p>
            </div>
            <Link
                v-if="isAdmin"
                :href="route('tracks.create')"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 text-white font-medium rounded-xl shadow-sm hover:bg-indigo-700 hover:shadow-md transition-all">
                <span class="text-lg">+</span>
                Créer une musique
            </Link>
        </div>

        <div class="relative mb-8">
            <input
                v-model="search"
                type="search"
                placeholder="Rechercher une musique ou un artiste..."
                class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl shadow-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition">
        </div>

        <div v-if="filteredTracks.length" class="flex flex-col gap-3">
            <Track
                v-for="track in filteredTracks"
                :key="track.uuid"
                :track="track"
                :is-admin="isAdmin"
                @play="handlePlay"/>
        </div>

        <div
            v-else
            class="flex flex-col items-center justify-center py-16 px-6 bg-white border border-gray-200 rounded-2xl text-center">
            <span class="text-4xl mb-4">🎵</span>
            <h2 class="text-lg font-semibold text-gray-800">Aucune musique trouvée</h2>
            <p class="text-gray-500 mt-2">Essayez avec un autre titre ou nom d'artiste.</p>
        </div>
    </div>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    import { Link } from '@inertiajs/vue3';
    import { player } from '@/player.js';
    export default { 
        name:'Index',  
        layout: MusicLayout, 
        props: {
            tracks: Array,
            isAdmin: Boolean
        },
        inject: ['currentTrackUuid', 'isPlaying', 'playTrack', 'togglePlaylist', 'handlePlay'],
        components: {
            Track,
            Link
        },
        data() {
            return {
                search: ''
            }
        },
        computed: {
            filteredTracks() {
                return this.tracks.filter(
                    track => 
                    track.title.toLowerCase().includes(this.search.toLowerCase()) 
                    || track.artist.toLowerCase().includes(this.search.toLowerCase())
                );
            }
        },
        watch: {
            tracks: {
                immediate: true,
                handler(tracks) {
                    player.tracks = tracks;
                }
            }
        },
    }

</script>