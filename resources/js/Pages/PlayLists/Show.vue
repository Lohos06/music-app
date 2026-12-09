<template>
    <MusicLayout>
        <template #title>
            {{ playlist.title }}
        </template>
        <template #content>
            <div class="bg-white rounded shadow p-4">
                <h2 class="text-lg font-bold mb-2">{{ playlist.title }}</h2>
                <p>Créée par : {{ playlist.users.name }}</p>
                <div class="mt-4">
                    <div>
                        <h3 class="text-md font-semibold mb-2">Tracks:</h3>
                        <button @click="togglePlaylist">
                            {{ isPlaying ? '⏸ Pause' : '▶ Reprendre' }}
                        </button>
                        <button @click="nextTrack">
                            ⏭ Suivant
                        </button>
                    </div>
                    <ul>
                        <li v-for="track in playlist.tracks" :key="track.id">
                            <Track
                                :track="track"
                                @play="handlePlay"
                            />
                        </li>
                    </ul>
                </div>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'
    import Track from '@/Components/Track.vue'

    export default {
        props: {
            playlist: Object,
        },
        components: {
            MusicLayout,
            Track
        },
        methods: {
            handlePlay(track) {
                const index = this.playlist.tracks.findIndex(
                    t => t.uuid === track.uuid
                );
                this.playTrack(index);
            },
            playTrack(index) {
                const track = this.playlist.tracks[index];
                if (!track) return;
                const link = '/storage/' + track.music;

                if (!this.audio) {
                    this.audio = new Audio(link);

                    this.audio.addEventListener('ended', () => {
                        this.nextTrack();
                    });
                }else {
                    this.audio.pause();
                    this.audio.src = link;
                }

                this.currentIndex = index;
                this.currentTrack = track.uuid;

                this.audio.play();
                this.isPlaying = true;
            },
            playPlaylist() {
                if (this.playlist.tracks.length === 0) return;

                this.currentIndex = 0;
                this.playTrack(this.currentIndex);
            },
            nextTrack() {
                const nextIndex = (this.currentIndex + 1) % this.playlist.tracks.length;

                this.playTrack(nextIndex);
            },
            togglePlaylist() {
                if (!this.audio || this.currentTrack === null) {
                    this.playPlaylist();
                    return;
                }

                if (this.isPlaying) {
                    this.audio.pause();
                    this.isPlaying = false;
                } else {
                    this.audio.play();
                    this.isPlaying = true;
                }
            }
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
                currentIndex: 0,
                isPlaying: false
            };
        },
        unmounted() {
            if (this.audio) {
                this.audio.pause();
                this.audio = null;
            }
        }
    };
</script>