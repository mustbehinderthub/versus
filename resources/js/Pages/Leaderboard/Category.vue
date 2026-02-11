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
        <div class="py-6 px-4 max-w-4xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-white">{{ category?.name }} Leaderboard</h1>
                <p v-if="category?.description" class="text-gray-400 text-sm mt-1">{{ category.description }}</p>
            </div>
            <LeaderboardTable :entries="leaderboard" :current-user-id="currentUserId" />
        </div>
    </AuthenticatedLayout>
</template>
