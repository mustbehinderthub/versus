<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import LeaderboardTable from '@/Components/Leaderboard/LeaderboardTable.vue';

defineProps({
    leaderboard: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const currentUserId = page.props.auth?.user?.id;
</script>

<template>
    <Head title="Global Leaderboard" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-white mb-6">Global Leaderboard</h1>
            <LeaderboardTable :entries="leaderboard" :current-user-id="currentUserId" />
        </div>
    </AuthenticatedLayout>
</template>
