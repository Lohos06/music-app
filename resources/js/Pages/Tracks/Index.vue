// mettre le component track avec les boutons de suppressions de musique et moficiation possible a retirer a l'import
// dans playlist, on doit pas les avoir

<template>
    <div>
        <h1>Mes musiques</h1>
        <Link :href="route('tracks.create')" class="px-4 py-2 bg-black text-white rounded">
        Créer une musique
        </Link>
        <input
            v-model="search"
            type="search"
            placeholder="Rechercher une musique..."
            class="w-full p-2 mb-4 border border-gray-300 rounded-lg"
        >
        <Track 
            v-for="track in filteredTracks" 
            :key="track.uuid" 
            :track="track" 
            @play="handlePlay"
        />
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
            tracks: Array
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