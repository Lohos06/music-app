<template>
    <MusicLayout>
        <template #title>
            <div class="flex items-center justify-between w-full">
                <h3>Modifier une playlist</h3>

                <button
                    type="submit"
                    form="edit-playlist-form"
                    class="px-4 py-2 bg-black text-white rounded"
                >
                    Enregistrer
                </button>
            </div>
        </template>

        <template #content>
            <form
                id="edit-playlist-form"
                @submit.prevent="submit"
                class="bg-white rounded shadow p-4"
            >
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 font-bold mb-2">
                        Titre de la playlist
                    </label>

                    <input
                        v-model="form.title"
                        type="text"
                        id="title"
                        class="w-full border border-gray-300 rounded px-3 py-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="search" class="block text-gray-700 font-bold mb-2">
                        Ajouter des musiques
                    </label>

                    <input
                        v-model="search"
                        type="text"
                        id="search"
                        placeholder="Rechercher une musique..."
                        class="w-full border border-gray-300 rounded px-3 py-2"
                    >

                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <div v-if="filteredTracks.length > 0">
                                <div
                                    v-for="track in filteredTracks"
                                    :key="track.uuid"
                                    @click="selectTrack(track)"
                                    class="p-2 hover:bg-gray-100 cursor-pointer"
                                >
                                    {{ track.title }} - {{ track.artist }}
                                </div>
                            </div>
                        </div>

                        <div class="w-1/2">
                            <h3 class="font-bold mb-2">
                                Musiques sélectionnées
                            </h3>

                            <div
                                v-for="track in selectedTracks"
                                :key="track.uuid"
                                class="p-2 flex items-center justify-between border-b"
                            >
                                <span>
                                    {{ track.title }} - {{ track.artist }}
                                </span>

                                <button
                                    type="button"
                                    @click="removeTrack(track)"
                                    class="ml-3 w-8 h-8 flex items-center justify-center rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition"
                                    title="Retirer de la playlist"
                                >
                                    X
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue'
import { useForm } from '@inertiajs/vue3'

export default {
    name: 'Edit',

    components: {
        MusicLayout
    },

    props: {
        playlist: Object,
        tracks: Array,
        selectedTracks: Array,
    },

    data() {
        return {
            form: useForm({
                title: this.playlist.title,
                tracks: this.selectedTracks,
            }),
            search: '',
        }
    },

    computed: {
        filteredTracks() {
            return this.tracks.filter(track =>
                !this.form.tracks.includes(track.uuid) &&
                (
                    track.title.toLowerCase().includes(this.search.toLowerCase()) ||
                    track.artist.toLowerCase().includes(this.search.toLowerCase())
                )
            )
        },

        selectedTracks() {
            return this.tracks.filter(track =>
                this.form.tracks.includes(track.uuid)
            )
        }
    },

    methods: {
        selectTrack(track) {
            if (!this.form.tracks.includes(track.uuid)) {
                this.form.tracks.push(track.uuid)
            }
        },

        removeTrack(track) {
            this.form.tracks = this.form.tracks.filter(
                uuid => uuid !== track.uuid
            )
        },

        submit() {
            this.form.put(route('playlists.update', this.playlist.uuid))
        }
    }
}
</script>