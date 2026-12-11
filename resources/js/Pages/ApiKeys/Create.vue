<template>
    <ApiKeyForm
        title="Créer une clé API"
        submit-label="Créer la clé"
        mode="create"
    />
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'
    import ApiKeyForm from '@/Components/ApiKeyForm.vue'

    export default {
        name: 'Create',
        layout: MusicLayout,

        components: { ApiKeyForm }
    }
</script>