<template>
    <button
        @click="$emit('click')"
        title="Précédent"
        class="p-2 text-gray-600 hover:text-indigo-600 hover:bg-gray-100 rounded-full transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
            viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="19 20 9 12 19 4 19 20"></polygon>
            <line x1="5" y1="19" x2="5" y2="5"></line>
        </svg>
    </button>
</template>

<script>
    export default {
        emits: ['click']
    }
</script>
