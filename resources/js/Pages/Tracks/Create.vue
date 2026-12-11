<template>
    <div class="max-w-3xl mx-auto px-6 py-10">
        <div class="mb-8">
            <p class="text-sm font-medium text-indigo-600 mb-1">BIBLIOTHÈQUE MUSICALE</p>
            <h1 class="text-3xl font-bold text-gray-900">Ajouter une musique</h1>
            <p class="text-gray-500 mt-2">Ajoutez un nouveau morceau à la bibliothèque.</p>
        </div>
        <TrackForm
            submit-label="Ajouter le morceau"
            mode="create"/>
    </div>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue'
import TrackForm from '@/Components/TrackForm.vue'

export default {
    name: 'Create',
    layout: MusicLayout,

    components: { TrackForm },
}
</script>
