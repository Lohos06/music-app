<template>
    <div>
        <div class="flex items-center justify-between w-full">
            <h3>Modifier une Clé Api</h3>
            <button
                type="submit"
                form="create-playlist-form"
                class="px-4 py-2 bg-black text-white rounded"
            >
                Créer
            </button>
        </div>
        <form     
            id="create-playlist-form"
            @submit.prevent="submit"
            class="bg-white rounded shadow p-4"
        >
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">nom de la clé api</label>
                <input v-model="form.name" type="text" id="name" name="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" required>
            </div>
        </form>
    </div>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'
    import { useForm } from '@inertiajs/vue3'

    export default {
        name: 'Edit',
        layout: MusicLayout,

        data() {
            return {
                form: useForm({
                    name: this.apikey.name,
                })
            }
        },
        props: {
            apikey : Object
        },
        methods: {
            submit() {
                this.form.put(route('apikeys.update', this.apikey.uuid))
            }
        }
    }
</script>