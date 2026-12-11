
<template>
    <PlaylistForm
        title="Créer une playlist"
        submit-label="Créer la playlist"
        :tracks="tracks"
        mode="create"/>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue'
import PlaylistForm from '@/Components/PlaylistForm.vue'

export default {
    name: 'Create',
    layout: MusicLayout,

    components: { PlaylistForm },

    props: {
        tracks: Array,
    },
}
</script>
