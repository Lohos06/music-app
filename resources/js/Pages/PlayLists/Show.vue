<template>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="mb-8">
            <p class="text-sm font-medium text-indigo-600 mb-1">BIBLIOTHÈQUE MUSICALE</p>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ playlist.title }}</h1>
            <p class="text-gray-500 mt-2">Créée par {{ playlist.users.name }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Morceaux</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ playlist.tracks.length }} morceaux dans cette playlist</p>
                </div>
                <div class="flex items-center gap-3">
                    <PreviousTrackButton @click="previousTrack" />
                    <PlayPauseButton
                        :is-playing="isPlaying"
                        @click="togglePlaylist"/>
                    <NextTrackButton @click="nextTrack" />
                </div>
            </div>
            <div v-if="playlist.tracks.length" class="flex flex-col gap-3">
                <Track
                    v-for="track in playlist.tracks"
                    :key="track.uuid"
                    :track="track"
                    @play="handlePlay"
                />
            </div>

            <div v-else class="text-center py-10 text-gray-500">
                Cette playlist ne contient aucun morceau pour le moment.
            </div>
        </div>
    </div>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue'
    import { player } from '@/player.js';
    import PreviousTrackButton from '@/Components/PreviousTrackButton.vue';
    import PlayPauseButton from '@/Components/PlayPauseButton.vue';
    import NextTrackButton from '@/Components/NextTrackButton.vue';

    export default {
        name : 'Show',
        layout: MusicLayout,
        props: {
            playlist: Object,
        },
        components: {
            Track,
            PreviousTrackButton,
            PlayPauseButton,
            NextTrackButton
        },
        inject: ['currentTrackUuid', 'isPlaying', 'playTrack', 'nextTrack', 'previousTrack', 'togglePlaylist', 'handlePlay'],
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