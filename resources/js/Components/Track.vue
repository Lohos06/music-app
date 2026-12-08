<template #track>
    <div class="flex items-center gap-4 py-3">
        <img
            :src="track.image"
            :alt="track.title"
            class="w-12 h-12 rounded object-cover"
        >

        <div class="flex-1 min-w-0">
            <h1 class="font-medium truncate">{{ track.title }}</h1>
            <p class="text-sm text-gray-500 truncate">{{ track.artist }}</p>
        </div>

        <audio :src="track.music" controls class="w-48"></audio>

        <span class="text-sm text-gray-500">{{ track.plays_count }} écoutes</span>

        <span class="text-sm text-gray-500">
            {{ track.display ? 'Visible' : 'Masqué' }}
        </span>
    </div>
</template>

<script>
    export default {
        name: 'Track',
        props: {
            track: Object
        }
    }
</script>