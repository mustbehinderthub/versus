<script setup>
import { usePage } from '@inertiajs/vue3';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';

defineProps({
    entries: {
        type: Array,
        required: true,
    },
    currentUserId: {
        type: Number,
        default: null,
    },
});

const page = usePage();
const authUserId = page.props.auth?.user?.id;

function rankClass(rank) {
    if (rank === 1) return 'text-yellow-400';
    if (rank === 2) return 'text-gray-300';
    if (rank === 3) return 'text-amber-600';
    return 'text-gray-400';
}

function rankIcon(rank) {
    if (rank === 1) return '🥇';
    if (rank === 2) return '🥈';
    if (rank === 3) return '🥉';
    return rank;
}

// Normalize entry - global leaderboard sends User objects directly,
// category leaderboard sends CategoryEntry objects with a user relation
function getUser(entry) {
    return entry.user || entry;
}

function getScore(entry) {
    return entry.score ?? entry.total_score ?? 0;
}
</script>

<template>
    <div class="overflow-hidden rounded-xl bg-gray-800">
        <div
            v-for="entry in entries"
            :key="entry.rank"
            class="flex items-center gap-4 px-4 py-3 border-b border-gray-700/50 last:border-0 transition-colors"
            :class="(currentUserId || authUserId) === getUser(entry)?.id ? 'bg-violet-900/30' : 'hover:bg-gray-750'"
        >
            <div class="w-10 text-center font-bold text-lg" :class="rankClass(entry.rank)">
                {{ rankIcon(entry.rank) }}
            </div>

            <img
                :src="getUser(entry)?.avatar_url || '/images/default-avatar.png'"
                :alt="getUser(entry)?.name"
                class="w-10 h-10 rounded-full object-cover border border-gray-600"
            />

            <div class="flex-1 min-w-0">
                <div class="font-semibold text-white truncate">{{ getUser(entry)?.name }}</div>
                <div v-if="getUser(entry)?.username" class="text-xs text-gray-400">@{{ getUser(entry)?.username }}</div>
            </div>

            <LevelBadge :level="getUser(entry)?.level || 1" :xp="getScore(entry)" size="sm" />

            <div class="text-right">
                <div class="font-bold text-white">{{ getScore(entry)?.toLocaleString() }}</div>
                <div class="text-xs text-gray-500">points</div>
            </div>
        </div>

        <div v-if="entries.length === 0" class="py-12 text-center text-gray-500">
            No entries yet. Start battling to claim your spot!
        </div>
    </div>
</template>
