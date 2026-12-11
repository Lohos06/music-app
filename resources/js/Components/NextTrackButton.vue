
<template>
    <button
        @click="$emit('click')"
        title="Suivant"
        class="p-2 text-gray-600 hover:text-indigo-600 hover:bg-gray-100 rounded-full transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
            viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="5 4 15 12 5 20 5 4"></polygon>
            <line x1="19" y1="5" x2="19" y2="19"></line>
        </svg>
    </button>
</template>

<script>
    export default {
        emits: ['click']
    }
</script>
