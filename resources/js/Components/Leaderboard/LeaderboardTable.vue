<script setup>
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import gsap from 'gsap';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';

const props = defineProps({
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

const rankRefs = ref([]);
const entryRefs = ref([]);

// Normalize entry - global leaderboard sends User objects directly,
// category leaderboard sends CategoryEntry objects with a user relation
function getUser(entry) {
    return entry.user || entry;
}

function getScore(entry) {
    return entry.score ?? entry.total_score ?? 0;
}

function getRankIcon(rank) {
    if (rank === 1) return '🥇';
    if (rank === 2) return '🥈';
    if (rank === 3) return '🥉';
    return '';
}

function isTopThree(rank) {
    return rank >= 1 && rank <= 3;
}

function getTopThreeClasses(rank) {
    if (rank === 1) {
        return 'top-rank-1';
    }
    if (rank === 2) {
        return 'top-rank-2';
    }
    if (rank === 3) {
        return 'top-rank-3';
    }
    return '';
}

function isCurrentUser(entry) {
    const userId = props.currentUserId || authUserId;
    return userId && userId === getUser(entry)?.id;
}

onMounted(() => {
    // Animate rank numbers counting up
    rankRefs.value.forEach((el, index) => {
        if (el) {
            const rank = props.entries[index]?.rank || 0;
            gsap.from(el, {
                textContent: 0,
                duration: 1,
                ease: 'power2.out',
                snap: { textContent: 1 },
                delay: index * 0.05,
            });
        }
    });

    // Staggered entrance animation for entries
    gsap.from(entryRefs.value, {
        opacity: 0,
        y: 30,
        duration: 0.6,
        stagger: 0.08,
        ease: 'power3.out',
    });
});
</script>

<template>
    <div class="space-y-6">
        <!-- Top 3 Special Cards -->
        <div v-if="entries.length > 0" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <template v-for="(entry, index) in entries.slice(0, 3)" :key="entry.rank">
                <div
                    :ref="el => entryRefs[index] = el"
                    class="relative glass rounded-2xl p-6 transition-all duration-300"
                    :class="[
                        getTopThreeClasses(entry.rank),
                        isCurrentUser(entry) ? 'neon-border' : '',
                        entry.rank === 1 ? 'md:col-span-3' : '',
                    ]"
                >
                    <!-- Animated Border for Top 3 -->
                    <div class="absolute inset-0 rounded-2xl overflow-hidden pointer-events-none">
                        <div
                            v-if="entry.rank === 1"
                            class="absolute inset-0 animate-border-gold"
                            style="background: linear-gradient(90deg, transparent, #fbbf24, #eab308, transparent); background-size: 200% 100%;"
                        ></div>
                        <div
                            v-else-if="entry.rank === 2"
                            class="absolute inset-0 animate-border-silver"
                            style="background: linear-gradient(90deg, transparent, #d1d5db, #9ca3af, transparent); background-size: 200% 100%;"
                        ></div>
                        <div
                            v-else-if="entry.rank === 3"
                            class="absolute inset-0 animate-border-bronze"
                            style="background: linear-gradient(90deg, transparent, #d97706, #f59e0b, transparent); background-size: 200% 100%;"
                        ></div>
                    </div>

                    <!-- Content -->
                    <div class="relative z-10" :class="entry.rank === 1 ? 'flex items-center gap-8' : 'text-center'">
                        <!-- Rank and Medal -->
                        <div :class="entry.rank === 1 ? 'text-left' : 'text-center mb-4'">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <span class="text-5xl">{{ getRankIcon(entry.rank) }}</span>
                            </div>
                            <div
                                :ref="el => rankRefs[index] = el"
                                class="text-2xl font-black"
                                :class="{
                                    'text-amber-400': entry.rank === 1,
                                    'text-gray-300': entry.rank === 2,
                                    'text-amber-600': entry.rank === 3,
                                }"
                            >
                                #{{ entry.rank }}
                            </div>
                        </div>

                        <!-- Avatar -->
                        <div :class="entry.rank === 1 ? '' : 'mb-4'">
                            <img
                                :src="getUser(entry)?.avatar_url || '/images/default-avatar.svg'"
                                :alt="getUser(entry)?.name"
                                class="rounded-full object-cover border-4 mx-auto"
                                :class="{
                                    'w-32 h-32 border-amber-400': entry.rank === 1,
                                    'w-24 h-24 border-gray-300': entry.rank === 2,
                                    'w-24 h-24 border-amber-600': entry.rank === 3,
                                }"
                            />
                        </div>

                        <!-- User Info -->
                        <div :class="entry.rank === 1 ? 'flex-1' : ''">
                            <div
                                class="font-black text-white mb-1"
                                :class="entry.rank === 1 ? 'text-3xl' : 'text-xl'"
                            >
                                {{ getUser(entry)?.name }}
                            </div>
                            <div
                                v-if="getUser(entry)?.username"
                                class="text-gray-400 mb-3"
                                :class="entry.rank === 1 ? 'text-lg' : 'text-sm'"
                            >
                                @{{ getUser(entry)?.username }}
                            </div>

                            <div class="flex items-center justify-center gap-4 mb-3" :class="entry.rank === 1 ? 'justify-start' : ''">
                                <LevelBadge
                                    :level="getUser(entry)?.level || 1"
                                    :xp="getScore(entry)"
                                    :size="entry.rank === 1 ? 'md' : 'sm'"
                                />
                            </div>

                            <div
                                class="font-black"
                                :class="{
                                    'text-4xl text-amber-400': entry.rank === 1,
                                    'text-2xl text-gray-300': entry.rank === 2,
                                    'text-2xl text-amber-600': entry.rank === 3,
                                }"
                            >
                                {{ getScore(entry)?.toLocaleString() }}
                                <span class="text-sm font-normal text-gray-400 ml-1">points</span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Remaining Entries (Rank 4+) -->
        <div v-if="entries.length > 3" class="space-y-2">
            <div
                v-for="(entry, index) in entries.slice(3)"
                :key="entry.rank"
                :ref="el => entryRefs[index + 3] = el"
                class="flex items-center gap-4 px-6 py-4 glass rounded-xl transition-all duration-300 hover:scale-[1.02]"
                :class="isCurrentUser(entry) ? 'neon-border' : ''"
            >
                <!-- Rank -->
                <div
                    :ref="el => rankRefs[index + 3] = el"
                    class="w-12 text-center font-black text-2xl text-gray-400"
                >
                    {{ entry.rank }}
                </div>

                <!-- Avatar -->
                <img
                    :src="getUser(entry)?.avatar_url || '/images/default-avatar.svg'"
                    :alt="getUser(entry)?.name"
                    class="w-14 h-14 rounded-full object-cover border-2 border-gray-600"
                />

                <!-- User Info -->
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-white text-lg truncate">
                        {{ getUser(entry)?.name }}
                    </div>
                    <div v-if="getUser(entry)?.username" class="text-sm text-gray-400">
                        @{{ getUser(entry)?.username }}
                    </div>
                </div>

                <!-- Level Badge -->
                <LevelBadge
                    :level="getUser(entry)?.level || 1"
                    :xp="getScore(entry)"
                    size="sm"
                />

                <!-- Score -->
                <div class="text-right min-w-[120px]">
                    <div class="font-black text-white text-xl">
                        {{ getScore(entry)?.toLocaleString() }}
                    </div>
                    <div class="text-xs text-gray-500">points</div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="entries.length === 0" class="py-20 text-center">
            <div class="text-6xl mb-4">🏆</div>
            <div class="text-xl text-gray-400 mb-2">No entries yet</div>
            <div class="text-gray-500">Start battling to claim your spot!</div>
        </div>
    </div>
</template>

<style scoped>
/* Top Rank Animated Borders */
.top-rank-1::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 1rem;
    padding: 2px;
    background: linear-gradient(90deg, #fbbf24, #eab308, #fbbf24);
    background-size: 200% 100%;
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    animation: border-gold 3s linear infinite;
    pointer-events: none;
}

.top-rank-2::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 1rem;
    padding: 2px;
    background: linear-gradient(90deg, #d1d5db, #9ca3af, #d1d5db);
    background-size: 200% 100%;
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    animation: border-silver 3s linear infinite;
    pointer-events: none;
}

.top-rank-3::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 1rem;
    padding: 2px;
    background: linear-gradient(90deg, #d97706, #f59e0b, #d97706);
    background-size: 200% 100%;
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    animation: border-bronze 3s linear infinite;
    pointer-events: none;
}

@keyframes border-gold {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@keyframes border-silver {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@keyframes border-bronze {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}
</style>
