
<template>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm font-medium text-indigo-600 mb-1">BIBLIOTHÈQUE MUSICALE</p>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ title }}</h1>
                <p class="text-gray-500 mt-2">Composez votre playlist en sélectionnant vos morceaux.</p>
            </div>
        </div>
        <form @submit.prevent="submit" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="mb-6">
                <label for="playlist-title" class="block text-sm font-semibold text-gray-700 mb-2">Titre de la playlist</label>
                <input
                    v-model="form.title"
                    type="text"
                    id="playlist-title"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Nom de votre playlist..."
                    required>
            </div>
            <div class="mb-6">
                <label for="track-search" class="block text-sm font-semibold text-gray-700 mb-2">Ajouter des musiques</label>
                <input
                    v-model="search"
                    type="search"
                    id="track-search"
                    placeholder="Rechercher une musique ou un artiste..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="font-semibold text-gray-900 mb-3">Morceaux disponibles</h2>
                    <div class="border border-gray-200 rounded-lg divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        <button
                            v-for="track in filteredTracks"
                            :key="track.uuid"
                            type="button"
                            @click="toggleTrack(track)"
                            class="w-full text-left p-3 hover:bg-indigo-50 transition-colors">
                            <p class="font-medium text-gray-800">{{ track.title }}</p>
                            <p class="text-sm text-gray-500">{{ track.artist }}</p>
                        </button>
                        <p v-if="filteredTracks.length === 0" class="p-4 text-sm text-gray-500 text-center">Aucun morceau disponible.</p>
                    </div>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900 mb-3">
                        Musiques sélectionnées
                        <span class="text-gray-400 font-normal">({{ selectedTrackList.length }})</span>
                    </h2>
                    <div class="border border-gray-200 rounded-lg divide-y divide-gray-100 max-h-80 overflow-y-auto">
                        <button
                            v-for="track in selectedTrackList"
                            :key="track.uuid"
                            type="button"
                            @click="toggleTrack(track)"
                            class="w-full text-left p-3 hover:bg-red-50 transition-colors"
                        >
                            <p class="font-medium text-gray-800">{{ track.title }}</p>
                            <p class="text-sm text-gray-500">{{ track.artist }}</p>
                        </button>
                        <p v-if="selectedTrackList.length === 0" class="p-4 text-sm text-gray-500 text-center">Aucun morceau sélectionné.</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-end mt-8 pt-6 border-t border-gray-100">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors">
                    {{ form.processing ? 'Enregistrement...' : submitLabel }}
                </button>
            </div>
        </form>
    </div>
</template>

<script>

import { useForm } from '@inertiajs/vue3'

export default {
    name: 'PlaylistForm',

    props: {
        title: String,
        submitLabel: String,
        tracks: Array,
        playlist: Object,
        selectedTracks: Array,
        mode: String,
    },

    data() {
        console.log('SelectedTracks:', this.selectedTracks)
        console.log('Premier morceau:', this.selectedTracks?.[0])
        return {
            search: '',

            form: useForm({
                title: this.playlist?.title ?? '',
                tracks: this.selectedTracks ?? [],
            }),
        }
    },

    computed: {
        filteredTracks() {
            const query = this.search.toLowerCase()

            return this.tracks.filter(track =>
                !this.form.tracks.includes(track.uuid) &&
                (
                    track.title.toLowerCase().includes(query) ||
                    track.artist.toLowerCase().includes(query)
                )
            )
        },

        selectedTrackList() {
            return this.tracks.filter(track =>
                this.form.tracks.includes(track.uuid)
            )
        }
    },

    methods: {
        toggleTrack(track) {
            if (this.form.tracks.includes(track.uuid)) {
                this.form.tracks = this.form.tracks.filter(
                    uuid => uuid !== track.uuid
                )
            } else {
                this.form.tracks.push(track.uuid)
            }
        },

        submit() {
            console.log('Submit appelé')
            console.log('Mode:', this.mode)
            console.log('Form:', this.form.data())

            if (this.mode === 'edit') {
                this.form.put(route('playlists.update', this.playlist.uuid))
            } else {
                this.form.post(route('playlists.store'))
            }
        }
    }
}
</script>
