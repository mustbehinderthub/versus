<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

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
};

function getIcon(slug) {
    return categoryIcons[slug] || '⚔️';
}
</script>

<template>
    <Head title="Categories" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-white mb-6">Browse Categories</h1>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div
                    v-for="category in categories"
                    :key="category.id"
                    class="bg-gray-800 rounded-2xl p-5 border border-gray-700 hover:border-violet-600 transition-colors"
                >
                    <div class="text-4xl mb-3">{{ getIcon(category.slug) }}</div>
                    <h3 class="font-bold text-white text-lg">{{ category.name }}</h3>
                    <p v-if="category.description" class="text-sm text-gray-400 mt-1 line-clamp-2">{{ category.description }}</p>

                    <div class="mt-3 flex items-center justify-between text-sm">
                        <span class="text-gray-500">{{ category.entries_count || 0 }} entries</span>
                    </div>

                    <div v-if="category.top_player" class="mt-3 flex items-center gap-2 bg-gray-900 rounded-lg p-2">
                        <img
                            :src="category.top_player.avatar_url || '/images/default-avatar.png'"
                            class="w-6 h-6 rounded-full"
                        />
                        <span class="text-xs text-gray-400 truncate">{{ category.top_player.name }}</span>
                        <span class="text-xs text-amber-400 ml-auto">#1</span>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <Link
                            :href="route('battle.show', { type: 'category', category_id: category.id })"
                            class="flex-1 text-center py-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            Enter
                        </Link>
                        <Link
                            :href="route('leaderboard.category', { category: category.slug })"
                            class="py-2 px-3 bg-gray-700 hover:bg-gray-600 text-white text-sm rounded-lg transition-colors"
                        >
                            Ranks
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
