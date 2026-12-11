
<template>
    <PlaylistForm
        title="Modifier une playlist"
        submit-label="Enregistrer les modifications"
        :tracks="tracks"
        :playlist="playlist"
        :selected-tracks="selectedTracks"
        mode="edit"/>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue'
import PlaylistForm from '@/Components/PlaylistForm.vue'

export default {
    name: 'Edit',
    layout: MusicLayout,

    components: { PlaylistForm },

    props: {
        playlist: Object,
        tracks: Array,
        selectedTracks: Array,
    },
}
</script>
