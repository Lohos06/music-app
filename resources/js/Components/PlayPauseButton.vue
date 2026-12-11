<template>
    <button
        @click="$emit('click')"
        title="Lecture / Pause"
        class="p-3 bg-indigo-600 text-white hover:bg-indigo-700 rounded-full transition-colors">
        <svg v-if="!isPlaying" xmlns="http://www.w3.org/2000/svg"
            width="22" height="22" viewBox="0 0 24 24"
            fill="currentColor">
            <polygon points="6 3 20 12 6 21 6 3"></polygon>
        </svg>
        <svg v-else xmlns="http://www.w3.org/2000/svg"
            width="22" height="22" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round">
            <line x1="10" y1="4" x2="10" y2="20"></line>
            <line x1="16" y1="4" x2="16" y2="20"></line>
        </svg>
    </button>
</template>

<script>
export default {
    props: {
        isPlaying: {
            type: Boolean,
            default: false
        }
    },

    emits: ['click']
}
</script>