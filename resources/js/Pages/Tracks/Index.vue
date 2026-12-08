<template>
    <MusicLayout>
        <template #title>Mes musiques</template>
        <template #content>
            <Track 
                v-for="track in tracks" 
                :key="track.uuid" 
                :track="track" 
            />
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    export default {    
        name:'Index',
        props: {
            tracks: Array
        },
        components: {
            MusicLayout,
            Track
        }
    }

</script>