<template>
    <div>
        <h1>{{ playlist.title }}</h1>
        <div class="bg-white rounded shadow p-4">
            {{ playlist.title }} - {{ playlist.users.name }}
            <div class="mt-4">
                <div>
                    <h3 class="text-md font-semibold mb-2">Tracks:</h3>
                    <button @click="togglePlaylist">
                        {{ isPlaying ? '⏸ Pause' : '▶ Lecture' }}
                    </button>
                    <button @click="nextTrack">
                        ⏭ Suivant
                    </button>
                </div>
                <ul>
                    <li v-for="track in playlist.tracks" :key="track.uuid">
                        <Track
                            :track="track"
                            @play="handlePlay"
                        />
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue'
    import { player } from '@/player.js';

    export default {
        name : 'Show',
        layout: MusicLayout,
        props: {
            playlist: Object,
        },
        components: {
            Track
        },
        inject: ['currentTrackUuid', 'isPlaying', 'playTrack', 'nextTrack', 'togglePlaylist', 'handlePlay'],
        watch: {
            'playlist.tracks': {
                immediate: true,
                handler(tracks) {
                    player.tracks = tracks;
                }
            }
        },
    };
</script>