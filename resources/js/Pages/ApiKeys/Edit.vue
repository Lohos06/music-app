<template>
    <ApiKeyForm
        title="Modifier une clé API"
        submit-label="Enregistrer les modifications"
        mode="edit"
        :apikey="apikey"
    />
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'
    import ApiKeyForm from '@/Components/ApiKeyForm.vue'

    export default {
        name: 'Edit',
        layout: MusicLayout,

        components: { ApiKeyForm },

        props: {
            apikey: Object,
        },
    }
</script>