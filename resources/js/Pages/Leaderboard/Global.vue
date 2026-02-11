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
        <div class="py-12 px-4 max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-5xl font-black text-white neon-text mb-3">
                    GLOBAL LEADERBOARD
                </h1>
                <p class="text-gray-400 text-lg">
                    Top warriors battle for glory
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
