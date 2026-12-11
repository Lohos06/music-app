
<template>
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 sm:p-8">
        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        required
                        :class="{ 'border-red-500': form.errors.title }"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition">
                    <p v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</p>
                </div>
                <div>
                    <label for="artist" class="block text-sm font-medium text-gray-700 mb-2">Artiste</label>
                    <input
                        id="artist"
                        v-model="form.artist"
                        type="text"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition">
                </div>
            </div>
            <div>
                <label for="music" class="block text-sm font-medium text-gray-700 mb-2">Fichier audio</label>
                <input
                    id="music"
                    type="file"
                    accept="audio/*"
                    @input="form.music = $event.target.files[0]"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100 cursor-pointer">
            </div>
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Pochette
                </label>
                <input
                    id="image"
                    type="file"
                    accept="image/*"
                    @input="form.image = $event.target.files[0]"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100 cursor-pointer">
            </div>
            <div class="pt-4 border-t border-gray-100">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full sm:w-auto px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl shadow-sm hover:bg-indigo-700 disabled:opacity-50 transition-all">
                    {{ form.processing ? 'Enregistrement...' : submitLabel }}
                </button>
            </div>
        </form>
    </div>
</template>

<script>
import { useForm } from '@inertiajs/vue3'

export default {
    name: 'TrackForm',

    props: {
        submitLabel: String,
        track: Object,
        mode: String,
    },

    data() {
        return {
            form: useForm({
                title: this.track?.title ?? '',
                artist: this.track?.artist ?? '',
                music: null,
                image: null,
            })
        }
    },

    methods: {
        submit() {
            if (this.mode === 'edit') {
                this.form.transform(data => ({
                    ...data,
                    _method: 'put',
                })).post(route('tracks.update', this.track.uuid))
            } else {
                this.form.post(route('tracks.store'))
            }
        }
    }
}
</script>
