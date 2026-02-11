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
    <Head title="Battle" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-white mb-6">Choose Your Battle</h1>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <!-- Profile Battle (always first) -->
                <Link
                    :href="route('battle.show', { type: 'profile' })"
                    class="bg-gradient-to-br from-violet-600 to-pink-600 rounded-2xl p-5 text-center hover:scale-105 transition-transform"
                >
                    <div class="text-4xl mb-2">👤</div>
                    <div class="font-bold text-white text-lg">Profile Battle</div>
                    <div class="text-violet-200 text-xs mt-1">Full profile matchup</div>
                </Link>

                <!-- Category cards -->
                <Link
                    v-for="category in categories"
                    :key="category.id"
                    :href="route('battle.show', { type: 'category', category_id: category.id })"
                    class="bg-gray-800 rounded-2xl p-5 text-center hover:bg-gray-750 hover:scale-105 transition-all border border-gray-700"
                >
                    <div class="text-4xl mb-2">{{ getIcon(category.slug) }}</div>
                    <div class="font-bold text-white">{{ category.name }}</div>
                    <div class="text-gray-500 text-xs mt-1">{{ category.entries_count || 0 }} entries</div>
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
