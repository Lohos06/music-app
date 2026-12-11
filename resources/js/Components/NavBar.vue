<template>
    <nav class="fixed top-0 w-full bg-white border-b z-20">
        <div class="max-w-screen-xl mx-auto p-4 flex justify-between items-center">
            <Link href="/" class="text-xl font-bold">Musiques</Link>
            <ul class="flex gap-6">
                <li>
                    <Link
                        :href="route('tracks.index')"
                        :class="route().current('tracks.index') ? 'text-blue-500' : ''">
                        Mes Musiques
                    </Link>
                </li>
                <li>
                    <Link
                        :href="route('playlists.index')"
                        :class="route().current('playlists.index') ? 'text-blue-500' : ''">
                        Playlists
                    </Link>
                </li>
                <li>
                    <Link
                        :href="route('apikeys.index')"
                        :class="route().current('apikeys.index') ? 'text-blue-500' : ''">
                        Clés API
                    </Link>
                </li>
                <li v-if="!$page.props.auth.user">
                    <Link
                        :href="route('login')"
                        class="text-base font-normal">
                        Login
                    </Link>
                </li>
                <li v-else>
                    <Link
                        :href="route('logout')"
                        method="post"
                        class="text-base font-normal">
                        Logout
                    </Link>
                </li>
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