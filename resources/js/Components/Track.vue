
<template #track>
    <div class="group flex items-center gap-5 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-gray-300 transition-all duration-200">
        <div class="relative shrink-0">
            <img
                :src="'/storage/' + track.image"
                :alt="track.title"
                class="w-16 h-16 rounded-lg object-cover shadow-sm">
        </div>

        <div class="flex-1 min-w-0">
            <h2 class="font-semibold text-gray-900 truncate text-base">{{ track.title }}</h2>
            <p class="text-sm text-gray-500 truncate mt-1">{{ track.artist }}</p>
            <p class="text-xs text-gray-400 mt-2">{{ track.plays_count }} écoutes</p>
        </div>

        <button
            @click="play()"
            :aria-label="currentTrackUuid === track.uuid && isPlaying ? 'Pause' : 'Lecture'"
            class="shrink-0 w-12 h-12 flex items-center justify-center rounded-full bg-indigo-600 text-white shadow-sm hover:bg-indigo-700 hover:scale-110 active:scale-95 transition-all duration-200">
            <svg
                v-if="currentTrackUuid !== track.uuid || !isPlaying"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5 ml-0.5">
                <path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86a1 1 0 0 0-1.5.86Z"/>
            </svg>
            <svg
                v-else
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5">
                <path d="M7 5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H7Zm8 0a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2Z"/>
            </svg>
        </button>

        <template v-if="isAdmin">
            <Link :href="route('tracks.edit', { track: track })">
                Modifier
            </Link>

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
    export default {
        name: 'Track',
        emits: ['play'],
        inject: ['currentTrackUuid', 'isPlaying'],
        props: {
            track: Object,
            isAdmin: Boolean
        },
        components: {
            Link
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