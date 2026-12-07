<template>
    <h1>Mes musiques</h1>
    <ul>
        <li v-for="track in tracks" :key="track.id">
            {{ track.title }} - {{ track.artist }}
        </li>
    </ul>
</template>

<script>
    export default {
        name:'Index',
        props: {
            tracks: Array
        }
    }
</script>