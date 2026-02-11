<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import LeaderboardTable from '@/Components/Leaderboard/LeaderboardTable.vue';

defineProps({
    leaderboard: {
        type: Array,
        default: () => [],
    },
    category: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const currentUserId = page.props.auth?.user?.id;
</script>

<template>
    <Head :title="(category?.name || 'Category') + ' Leaderboard'" />

    <AuthenticatedLayout>
        <div class="py-12 px-4 max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-5xl font-black text-white neon-text mb-3">
                    {{ category?.name?.toUpperCase() || 'CATEGORY' }} LEADERBOARD
                </h1>
                <p v-if="category?.description" class="text-gray-400 text-lg">
                    {{ category.description }}
                </p>
            </div>

            <div class="glass rounded-2xl p-6">
                <LeaderboardTable
                    :entries="leaderboard"
                    :current-user-id="currentUserId"
                />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
