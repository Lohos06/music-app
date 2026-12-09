<template>
    <MusicLayout>
        <template #title>Mes musiques</template>
        <template #action>
            <Link :href="route('tracks.create')" class="px-4 py-2 bg-black text-white rounded">
                Créer une musique
            </Link></template>
        <template #content>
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
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    import { Link } from '@inertiajs/vue3';
    export default {    
        name:'Index',
        props: {
            tracks: Array
        },
        components: {
            MusicLayout,
            Track,
            Link
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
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
        methods: {
            handlePlay(track) {

                const link = '/storage/' + track.music;

                if (!this.currentTrack) {
                    this.audio = new Audio(link);
                    this.audio.play();
                } else if (this.currentTrack !== track.uuid) {
                    this.audio.pause();
                    this.audio.src = link;
                    this.audio.play();
                } else if (this.audio.paused) {
                    this.audio.play();
                } else {
                    this.audio.pause();
                }
                    
                this.currentTrack = track.uuid;
            }
        },
        unmounted() {
            if (this.audio) {
                this.audio.pause();
            }
        }
    }

</script>