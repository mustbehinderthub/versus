<script setup>
import { onMounted, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import gsap from 'gsap';

defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

const vsElement = ref(null);

const categoryIcons = {
    'profile': '👤',
    'fashion': '👗',
    'fitness': '💪',
    'photography': '📸',
    'art': '🎨',
    'music': '🎵',
    'cooking': '🍳',
    'travel': '✈️',
    'gaming': '🎮',
    'tech': '💻',
    'sports': '⚽',
    'comedy': '😂',
    'beauty': '💄',
    'cutest-dogs': '🐕',
    'best-vacation-pics': '✈️',
    'hottest-selfies': '🔥',
    'funniest-memes': '😂',
    'best-food-photography': '🍳',
    'coolest-pets': '🐾',
    'most-epic-adventures': '⛰️',
    'best-sunset-nature-shots': '🌅',
    'most-aesthetic-workspace': '💻',
    'wildest-party-pics': '🎉',
    'best-couple-pics': '💕',
    'most-creative-outfits': '👗',
};

function getIcon(slug) {
    return categoryIcons[slug] || '⚔️';
}

onMounted(() => {
    if (vsElement.value) {
        gsap.to(vsElement.value, {
            rotation: 360,
            duration: 2,
            repeat: -1,
            ease: 'linear',
        });
    }
});
</script>

<template>
    <Head title="Battle Arena" />

    <AuthenticatedLayout>
        <div class="min-h-screen px-4 py-8 md:px-8">
            <div class="max-w-7xl mx-auto">
                <!-- TOP 60% - PROFILE BATTLE HERO -->
                <div class="mb-12" style="min-height: 60vh;">
                    <Link
                        :href="route('battle.show', { type: 'profile' })"
                        class="block"
                    >
                        <div class="gradient-border rounded-3xl p-8 md:p-12 flex flex-col items-center justify-center" style="min-height: 60vh;">
                            <!-- Mystery Avatars with VS -->
                            <div class="flex items-center justify-center gap-8 md:gap-16 mb-8">
                                <!-- Left Avatar -->
                                <div class="relative group">
                                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center border-4 border-gray-600 shadow-2xl transition-transform duration-300 group-hover:scale-110">
                                        <span class="text-5xl md:text-6xl text-gray-500 font-bold">?</span>
                                    </div>
                                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center shadow-lg">
                                        <span class="text-xs font-bold text-white">1</span>
                                    </div>
                                </div>

                                <!-- VS Text with GSAP Animation -->
                                <div ref="vsElement" class="relative">
                                    <div class="text-6xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-500 to-cyan-500 drop-shadow-2xl">
                                        VS
                                    </div>
                                </div>

                                <!-- Right Avatar -->
                                <div class="relative group">
                                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center border-4 border-gray-600 shadow-2xl transition-transform duration-300 group-hover:scale-110">
                                        <span class="text-5xl md:text-6xl text-gray-500 font-bold">?</span>
                                    </div>
                                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-cyan-500 rounded-full flex items-center justify-center shadow-lg">
                                        <span class="text-xs font-bold text-white">2</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Title -->
                            <h1 class="text-5xl md:text-7xl font-black text-white mb-4 text-center tracking-tight">
                                PROFILE BATTLE
                            </h1>

                            <!-- Subtitle -->
                            <p class="text-xl md:text-2xl text-gray-300 mb-10 text-center font-light tracking-wide">
                                The ultimate showdown
                            </p>

                            <!-- Enter Arena Button -->
                            <button
                                class="relative px-12 py-5 text-2xl font-bold text-white rounded-xl overflow-hidden group transition-all duration-300 hover:scale-105"
                            >
                                <!-- Animated gradient background -->
                                <div class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-cyan-600 animate-pulse"></div>

                                <!-- Neon glow -->
                                <div class="absolute inset-0 bg-gradient-to-r from-pink-500 via-purple-500 to-cyan-500 blur-xl opacity-75 group-hover:opacity-100 transition-opacity"></div>

                                <!-- Button text -->
                                <span class="relative z-10 flex items-center gap-3">
                                    <span>ENTER ARENA</span>
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </Link>
                </div>

                <!-- BOTTOM 40% - CATEGORY BATTLES -->
                <div class="pb-8">
                    <!-- Header with Count Badge -->
                    <div class="flex items-center gap-4 mb-6">
                        <h2 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                            CATEGORY BATTLES
                        </h2>
                        <div class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full">
                            <span class="text-white font-bold text-sm">{{ categories.length }}</span>
                        </div>
                    </div>

                    <!-- Horizontal Scrollable Row -->
                    <div class="relative">
                        <div class="overflow-x-auto pb-4 -mx-4 px-4 md:-mx-8 md:px-8">
                            <div class="flex flex-nowrap gap-6" style="min-width: min-content;">
                                <div
                                    v-for="category in categories"
                                    :key="category.id"
                                    class="flex-shrink-0 w-64"
                                >
                                    <!-- Active Category Card -->
                                    <Link
                                        v-if="category.entries_count > 0"
                                        :href="route('battle.show', { type: 'category', category_id: category.id })"
                                        class="block glass rounded-2xl p-6 hover:scale-105 transition-all duration-300 group"
                                        style="perspective: 1000px;"
                                    >
                                        <div class="transform group-hover:rotateY-2 transition-transform duration-300">
                                            <!-- Icon -->
                                            <div class="text-6xl mb-4 text-center">
                                                {{ getIcon(category.slug) }}
                                            </div>

                                            <!-- Name -->
                                            <h3 class="text-xl font-bold text-white text-center mb-2 leading-tight">
                                                {{ category.name }}
                                            </h3>

                                            <!-- Entry Count -->
                                            <div class="flex items-center justify-center gap-2 text-purple-300">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                                                </svg>
                                                <span class="text-sm font-semibold">{{ category.entries_count }} entries</span>
                                            </div>

                                            <!-- Battle Ready Badge -->
                                            <div class="mt-4 px-3 py-1.5 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full text-center">
                                                <span class="text-xs font-bold text-white uppercase">Battle Ready</span>
                                            </div>
                                        </div>
                                    </Link>

                                    <!-- Locked Category Card -->
                                    <div
                                        v-else
                                        class="glass rounded-2xl p-6 opacity-50 cursor-not-allowed"
                                    >
                                        <div class="relative">
                                            <!-- Icon (grayed) -->
                                            <div class="text-6xl mb-4 text-center grayscale opacity-40">
                                                {{ getIcon(category.slug) }}
                                            </div>

                                            <!-- Padlock Overlay -->
                                            <div class="absolute top-8 left-1/2 transform -translate-x-1/2">
                                                <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center border-2 border-gray-600">
                                                    <svg class="w-6 h-6 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </div>

                                            <!-- Name -->
                                            <h3 class="text-xl font-bold text-gray-500 text-center mb-2 leading-tight">
                                                {{ category.name }}
                                            </h3>

                                            <!-- Coming Soon -->
                                            <div class="mt-4 px-3 py-1.5 bg-gray-800 rounded-full text-center border border-gray-700">
                                                <span class="text-xs font-bold text-gray-500 uppercase">Coming Soon</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Scroll Indicator (optional visual hint) -->
                        <div class="absolute right-0 top-0 bottom-4 w-16 bg-gradient-to-l from-black/50 to-transparent pointer-events-none hidden md:block"></div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Hover tilt effect for cards */
.glass:hover {
    transform: scale(1.05) rotateY(2deg);
}

/* Custom scrollbar for horizontal scroll */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: linear-gradient(90deg, #a855f7, #ec4899);
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(90deg, #9333ea, #db2777);
}
</style>
