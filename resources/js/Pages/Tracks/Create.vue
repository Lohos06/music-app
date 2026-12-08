<template>
    <MusicLayout>
        <template #title>Ajouter un Morceau</template>
        <template #content>
            <form @submit.prevent="submit()" class="flex flex-col gap-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="title">Titre</label>
                        <input 
                            id="title" 
                            v-model="form.title" 
                            type="text" 
                            required 
                            :class="{ 'border-red-500': form.errors.title }"
                            class="w-full border rounded px-3 py-2"
                        >
                        <div class="text-red-500 text-sm">{{ form.errors.title }}</div>
                    </div>
                    <div>
                        <label for="artist">Artiste</label>
                        <input id="artist" v-model="form.artist" type="text" required class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div>
                    <label for="music">Fichier audio</label>
                    <input id="music" type="file" accept="audio/*" @input="form.music = $event.target.files[0]" required>
                </div>

                <div>
                    <label for="image">Pochette</label>
                    <input id="image" type="file" accept="image/*" @input="form.image = $event.target.files[0]">
                </div>

                <button type="submit" class="px-4 py-2 bg-black text-white rounded">Ajouter le morceau</button>
            </form>
        </template>
    </MusicLayout>

    {{ form }}
</template>

<script>
    import { useForm } from '@inertiajs/vue3'
    import MusicLayout from '@/Layouts/MusicLayout.vue'

    export default {
        name: 'Create',

        components: {
            MusicLayout
        },

        data() {
            return {
                form: this.$inertia.form({
                    title: '',
                    artist: '',
                    music: null,
                    image: null,
                })
            }
        },

        methods: {
            submit() {
                this.form.post(route('tracks.store'))
            }
        }
    }
</script>