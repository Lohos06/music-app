<template>
    <MusicLayout>
        <template #title>Mes musiques</template>
        <template #content>
            <ul>
                <li v-for="track in tracks" :key="track.id">
                    {{ track.title }} - {{ track.artist }}
                </li>
            </ul>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    export default {    
        name:'Index',
        props: {
            tracks: Array
        },
        components: {
            MusicLayout
        }
    }

</script>