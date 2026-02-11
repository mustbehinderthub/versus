<script setup>
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';

const page = usePage();
const isAuthenticated = computed(() => !!page.props.auth?.user);

onMounted(() => {
    if (isAuthenticated.value) {
        router.visit(route('dashboard'));
    }
});
</script>

<template>
    <Head title="Home" />

    <div class="min-h-screen bg-gray-900 flex flex-col items-center justify-center px-4">
        <div class="text-center max-w-2xl mx-auto">
            <h1 class="text-7xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-500 to-pink-500 mb-4 select-none">
                VERSUS
            </h1>

            <div class="my-8">
                <span class="inline-block text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-pink-400 animate-pulse-glow select-none">
                    VS
                </span>
            </div>

            <p class="text-xl md:text-2xl text-gray-300 mb-10">
                Choose the best. Earn your rank.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <Link
                    :href="route('login')"
                    class="px-8 py-3 bg-violet-600 hover:bg-violet-700 text-white font-bold text-lg rounded-xl transition-colors shadow-lg shadow-violet-600/30"
                >
                    Start Battling
                </Link>
                <Link
                    :href="route('register')"
                    class="px-8 py-3 border-2 border-violet-600 text-violet-400 hover:bg-violet-600/10 font-bold text-lg rounded-xl transition-colors"
                >
                    Sign Up
                </Link>
            </div>
        </div>

        <div class="absolute bottom-8 text-gray-600 text-sm">
            Battle. Vote. Rise.
        </div>
    </div>
</template>
