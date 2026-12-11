
<template>
    <div class="max-w-3xl mx-auto px-6 py-10">
        <div class="mb-8">
            <p class="text-sm font-medium text-indigo-600 mb-1">BIBLIOTHÈQUE MUSICALE</p>
            <h1 class="text-3xl font-bold text-gray-900">Modifier une musique</h1>
            <p class="text-gray-500 mt-2">Modifiez les informations de {{ track.title }}.</p>
        </div>
        <TrackForm
            :track="track"
            submit-label="Enregistrer les modifications"
            mode="edit"/>
    </div>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue'
import TrackForm from '@/Components/TrackForm.vue'

export default {
    name: 'Edit',
    layout: MusicLayout,

    components: { TrackForm },

    props: {
        track: Object,
    },
}
</script>
