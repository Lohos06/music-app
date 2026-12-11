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
                    :href="route('playlists.index')"
                    :class="[route().current('playlists.index') ? 'text-blue-500' : '']">
                    Playlists
                </Link></li>
                <li><Link 
                    :href="route('apikeys.index')"
                    :class="[route().current('apikeys.index') ? 'text-blue-500' : '']">
                    Clés API
                </Link></li>
                <li><Link 
                        v-if="!$page.props.auth.user"
                        :href="route('login')"
                        class="rounded-md px-3 py-2 text-sm font-medium">
                        Login
                </Link></li>
                <li><Link
                        v-if="$page.props.auth.user"
                        :href="route('logout')"
                        method="post"
                        class="rounded-md px-3 py-2 text-sm font-medium">
                        Logout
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