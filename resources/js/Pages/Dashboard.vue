<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';
import { useScoreAnimation } from '@/Composables/useScoreAnimation';
import { onMounted } from 'vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({ level: 1, total_score: 0, total_xp: 0, rank: null }),
    },
    recentBattles: {
        type: Array,
        default: () => [],
    },
});

const { displayScore, animateScore } = useScoreAnimation();

onMounted(() => {
    animateScore(0, props.stats.total_score, 1200);
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-4xl mx-auto space-y-6">
            <!-- Level & Stats -->
            <div class="bg-gray-800 rounded-2xl p-6 text-center">
                <div class="flex justify-center mb-4">
                    <LevelBadge :level="stats.level" :xp="stats.total_xp" size="lg" />
                </div>
                <h2 class="text-2xl font-bold text-white">Level {{ stats.level }}</h2>

                <div class="grid grid-cols-3 gap-4 mt-6">
                    <div class="bg-gray-900 rounded-xl p-4">
                        <div class="text-2xl font-bold text-violet-400">{{ displayScore.toLocaleString() }}</div>
                        <div class="text-xs text-gray-500 mt-1">Total Score</div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-4">
                        <div class="text-2xl font-bold text-pink-400">{{ stats.total_xp?.toLocaleString() }}</div>
                        <div class="text-xs text-gray-500 mt-1">Total XP</div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-4">
                        <div class="text-2xl font-bold text-amber-400">#{{ stats.rank || '--' }}</div>
                        <div class="text-xs text-gray-500 mt-1">Global Rank</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-3 gap-3">
                <Link
                    :href="route('battle.index')"
                    class="bg-violet-600 hover:bg-violet-700 text-white font-semibold py-3 rounded-xl text-center transition-colors text-sm"
                >
                    Battle Now
                </Link>
                <Link
                    :href="route('profile.edit')"
                    class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-xl text-center transition-colors text-sm"
                >
                    Edit Profile
                </Link>
                <Link
                    :href="route('leaderboard.global')"
                    class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-xl text-center transition-colors text-sm"
                >
                    Leaderboard
                </Link>
            </div>

            <!-- Recent Battles -->
            <div class="bg-gray-800 rounded-2xl p-6">
                <h3 class="text-lg font-bold text-white mb-4">Recent Battles</h3>

                <div v-if="recentBattles.length > 0" class="space-y-3">
                    <div
                        v-for="battle in recentBattles"
                        :key="battle.id"
                        class="flex items-center gap-3 bg-gray-900 rounded-xl p-3"
                    >
                        <div class="flex -space-x-2">
                            <img
                                :src="battle.user_a?.avatar_url || '/images/default-avatar.png'"
                                class="w-8 h-8 rounded-full border-2 border-gray-800"
                            />
                            <img
                                :src="battle.user_b?.avatar_url || '/images/default-avatar.png'"
                                class="w-8 h-8 rounded-full border-2 border-gray-800"
                            />
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-white truncate">
                                {{ battle.user_a?.name }} vs {{ battle.user_b?.name }}
                            </div>
                            <div class="text-xs text-gray-500">{{ battle.battle_type }}</div>
                        </div>
                        <div class="text-xs text-violet-400 font-semibold">
                            +{{ battle.xp_earned || 10 }} XP
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-8 text-gray-500">
                    <p>No battles yet. Start your first battle!</p>
                    <Link
                        :href="route('battle.index')"
                        class="inline-block mt-3 text-violet-400 hover:text-violet-300 font-medium text-sm"
                    >
                        Go to Battle
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
