<template>
    <NavBar />
    <main class="pt-20">
        <h1 class="text-3xl font-bold mb-4">
            <slot name="title" />
        </h1>
        <div>
            <slot name="action" />
        </div>
        <slot name="content" />
    </main>
</template>

<script>
import NavBar from '../Components/NavBar.vue';

export default {
    name: 'MusicLayout',
    components: {
        NavBar
    }
}
</script>