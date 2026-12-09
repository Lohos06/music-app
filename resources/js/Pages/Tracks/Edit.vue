<template>
    <div class="flex flex-col gap-4">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ track.title }}</h1>
            <Link :href="route('tracks.edit', track.id)" class="text-blue-500">Modifier</Link>
        </div>
        <p class="text-gray-600">{{ track.artist }}</p>
        <audio controls :src="track.audio_url" class="w-full"></audio>
    </div>
</template>

<script>
    export default {
        name: 'Edit',
        props: {
            track: Object
        }
    }
</script>