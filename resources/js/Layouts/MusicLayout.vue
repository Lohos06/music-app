<template>
    <NavBar />
    <main class="pt-20">
        <slot />
    </main>
</template>

<script>
import NavBar from '../Components/NavBar.vue';
import { computed } from 'vue';
import { player } from '@/player.js';

export default {
    name: 'MusicLayout',
    components: {
        NavBar
    },
    data() {
        return {
            player,
            audio: null,
            currentTrackUuid: null,
            currentIndex: 0,
            isPlaying: false
        };
    },
    provide() {
        return {
            currentTrackUuid: computed(() => this.currentTrackUuid),
            isPlaying: computed(() => this.isPlaying),
            playTrack: this.playTrack,
            nextTrack: this.nextTrack,
            previousTrack: this.previousTrack,
            togglePlaylist: this.togglePlaylist,
            handlePlay: this.handlePlay
        };
    },
    methods: {
        initAudio () {
            this.audio = new Audio();
            this.audio.addEventListener('ended', () => {
                this.nextTrack();
            });
        },
        play() {
            this.audio.play()
                .then(() => {
                    this.isPlaying = true;
                })
                .catch(error => {
                    console.error('Erreur de lecture :', error);
                    this.isPlaying = false;
                });
        },
        playTrack(index) {
            const track = this.player.tracks[index];
            if (!track) return;
            const link = '/storage/' + track.music;

            if (!this.audio) {
                this.initAudio();
            }else {
                this.audio.pause();
            }
            this.audio.src = link;

            this.currentIndex = index;
            this.currentTrackUuid = track.uuid;

            this.play();
        },
        nextTrack() {
            if (this.player.tracks.length === 0) return;
            if (this.audio === null) return;
            if (this.currentTrackUuid === null) return;
            const nextIndex = (this.currentIndex + 1) % this.player.tracks.length;
            this.playTrack(nextIndex);
        },
        previousTrack() {
            if (this.player.tracks.length === 0) return;
            if (this.audio === null) return;
            if (this.currentTrackUuid === null) return;

            const previousIndex =
                (this.currentIndex - 1 + this.player.tracks.length)
                % this.player.tracks.length;

            this.playTrack(previousIndex);
        },
        playPlaylist() {
            if (this.player.tracks.length === 0) return;
            this.playTrack(0);
        },
        togglePlaylist() {
            if (!this.audio || this.currentTrackUuid === null) {
                this.playPlaylist();
                return;
            }
            if (this.isPlaying) {
                this.audio.pause();
                this.isPlaying = false;
                return;
            }
            this.play()
        },
        handlePlay(track) {
            const index = player.tracks.findIndex(
                t => t.uuid === track.uuid
            );

            if (index === -1) return;

            if (this.currentTrackUuid === track.uuid) {
                this.togglePlaylist();
            } else {
                this.playTrack(index);
            }
        },
    }
}
</script>