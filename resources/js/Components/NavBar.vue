<template>
    <nav class="fixed top-0 w-full bg-white border-b z-20">
        <div class="max-w-screen-xl mx-auto p-4 flex justify-between items-center">

            <Link href="/" class="text-xl font-bold">Mes musiques</Link>
            <ul class="flex gap-6">
                <li><Link 
                    :href="route('tracks.index')"
                    :class="[route().current('tracks.index') ? 'text-blue-500' : '']">
                    Mes Musiques
                </Link></li>
                <li><Link 
                    :href="route('tracks.create')"
                    :class="[route().current('tracks.create') ? 'text-blue-500' : '']">
                    Creer une musique
                </Link></li>
            </ul>

        </div>
    </nav>
</template>

<script>
    import { Link } from '@inertiajs/vue3';
    export default {
        name: 'NavBar',
        components: {
            Link
        }
    }
</script>