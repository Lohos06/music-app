<template #track>
    <div
        class="group flex items-center gap-5 p-4 rounded-xl border shadow-sm transition-all duration-200"
        :class="currentTrackUuid === track.uuid && isPlaying
            ? 'bg-indigo-50 border-indigo-400 shadow-md'
            : 'bg-white border-gray-200 hover:shadow-md hover:border-gray-300'">
        <div class="relative shrink-0">
            <img
                :src="'/storage/' + track.image"
                :alt="track.title"
                class="w-16 h-16 rounded-lg object-cover shadow-sm">
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <h2 class="font-semibold text-gray-900 truncate text-base">{{ track.title }}</h2>
                <span
                    v-if="currentTrackUuid === track.uuid && isPlaying"
                    class="shrink-0 text-xs font-medium text-indigo-600">
                    En lecture
                </span>
            </div>
            <p class="text-sm text-gray-500 truncate mt-1">{{ track.artist }}</p>
            <p class="text-xs text-gray-400 mt-2">{{ track.plays_count }} écoutes</p>
        </div>
        <PlayPauseButton
            :is-playing="currentTrackUuid === track.uuid && isPlaying"
            @click="play"/>
        <template v-if="isAdmin">
            <Link :href="route('tracks.edit', { track: track })">Modifier</Link>
            <Link
                as="button"
                preserve-scroll
                class="text-red-600 hover:text-red-800"
                @click.prevent="confirmDelete">
                Supprimer
            </Link>
        </template>
    </div>
</template>

<script>
    import { Link, router  } from '@inertiajs/vue3';
    import PlayPauseButton from '@/Components/PlayPauseButton.vue';

    export default {
        name: 'Track',
        emits: ['play'],
        inject: ['currentTrackUuid', 'isPlaying'],
        props: {
            track: Object,
            isAdmin: Boolean
        },
        components: {
            Link,
            PlayPauseButton
        },
        methods: {
            play() {
                this.$emit('play', this.track);
            },
            confirmDelete() {
                if (confirm('Voulez-vous vraiment supprimer cette musique ?')) {
                    router.delete(route('tracks.destroy', { track: this.track }));
                }
            }
        }
    }
</script>