<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';
import { useScoreAnimation } from '@/Composables/useScoreAnimation';
import { useLevelSystem } from '@/Composables/useLevelSystem';
import { ref, onMounted, computed } from 'vue';
import gsap from 'gsap';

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
const { progressToNextLevel } = useLevelSystem();

// Refs for animations
const levelDisplay = ref(0);
const xpProgressBar = ref(null);
const statCards = ref([]);
const battleNowButton = ref(null);
const xpDisplay = ref(0);

// Computed values
const xpProgress = computed(() => {
    return progressToNextLevel(props.stats.total_xp, props.stats.level);
});

const xpPercentage = computed(() => {
    return Math.round(xpProgress.value * 100);
});

const rankMedal = computed(() => {
    if (!props.stats.rank) return '';
    if (props.stats.rank === 1) return '🥇';
    if (props.stats.rank === 2) return '🥈';
    if (props.stats.rank === 3) return '🥉';
    return '';
});

const motivationalMessage = computed(() => {
    const level = props.stats.level;
    if (level === 1) return "Welcome, warrior! Your journey begins now.";
    if (level < 5) return "You're gaining power. Keep fighting!";
    if (level < 10) return "Your skills are improving. Don't stop now!";
    if (level < 20) return "A formidable opponent. Push your limits!";
    if (level < 50) return "Elite warrior status achieved. Dominate the arena!";
    return "Legendary combatant. You are unstoppable!";
});

// Format time ago
function formatTimeAgo(timestamp) {
    if (!timestamp) return 'Recently';
    const now = new Date();
    const past = new Date(timestamp);
    const seconds = Math.floor((now - past) / 1000);

    if (seconds < 60) return 'Just now';
    if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`;
    if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`;
    return `${Math.floor(seconds / 86400)}d ago`;
}

// Determine opponent name
function getOpponentName(battle) {
    const currentUserId = window.Laravel?.user?.id;
    if (!currentUserId) {
        return battle.user_b?.name || 'Unknown';
    }
    return battle.user_a?.id === currentUserId
        ? (battle.user_b?.name || 'Unknown')
        : (battle.user_a?.name || 'Unknown');
}

// GSAP Animations
onMounted(() => {
    // Animate level count-up
    gsap.to(levelDisplay, {
        value: props.stats.level,
        duration: 1.5,
        ease: 'power2.out',
        onUpdate: function() {
            levelDisplay.value = Math.floor(this.targets()[0].value);
        }
    });

    // Animate XP display
    gsap.to(xpDisplay, {
        value: props.stats.total_xp,
        duration: 1.2,
        ease: 'power2.out',
        onUpdate: function() {
            xpDisplay.value = Math.floor(this.targets()[0].value);
        }
    });

    // Animate total score
    animateScore(0, props.stats.total_score, 1200);

    // Animate XP progress bar
    if (xpProgressBar.value) {
        gsap.fromTo(xpProgressBar.value,
            { width: '0%' },
            {
                width: `${xpPercentage.value}%`,
                duration: 1,
                delay: 0.3,
                ease: 'power2.out'
            }
        );
    }

    // Stagger stat cards entrance
    if (statCards.value.length > 0) {
        gsap.fromTo(statCards.value,
            {
                y: 30,
                opacity: 0,
                scale: 0.95
            },
            {
                y: 0,
                opacity: 1,
                scale: 1,
                duration: 0.6,
                stagger: 0.1,
                ease: 'back.out(1.2)',
                delay: 0.2
            }
        );
    }

    // Battle button pulsing entrance
    if (battleNowButton.value) {
        gsap.fromTo(battleNowButton.value,
            {
                scale: 0.8,
                opacity: 0
            },
            {
                scale: 1,
                opacity: 1,
                duration: 0.8,
                ease: 'elastic.out(1, 0.5)',
                delay: 0.6
            }
        );
    }
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="py-8 px-4 max-w-5xl mx-auto space-y-8">

            <!-- Top: Level Badge & XP Progress -->
            <div class="glass rounded-3xl p-8 text-center relative overflow-hidden">
                <!-- Animated background effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-violet-600/10 via-transparent to-pink-600/10 pointer-events-none"></div>

                <div class="relative z-10">
                    <!-- Large Level Badge -->
                    <div class="flex justify-center mb-6">
                        <LevelBadge :level="stats.level" :xp="stats.total_xp" size="lg" />
                    </div>

                    <!-- Animated Level Display -->
                    <div class="mb-2">
                        <span class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-pink-400 neon-text">
                            LEVEL {{ levelDisplay }}
                        </span>
                    </div>

                    <!-- XP Progress Bar -->
                    <div class="max-w-md mx-auto mt-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-semibold text-violet-300">XP Progress</span>
                            <span class="text-xs font-bold text-pink-300">{{ xpPercentage }}%</span>
                        </div>
                        <div class="relative h-3 bg-gray-900/50 rounded-full overflow-hidden border border-violet-500/30">
                            <!-- Animated progress fill -->
                            <div
                                ref="xpProgressBar"
                                class="absolute inset-y-0 left-0 bg-gradient-to-r from-violet-500 to-pink-500 rounded-full transition-all duration-300"
                                style="width: 0%"
                            >
                                <!-- Shine effect -->
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Row: 3 Glass Morphism Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Score Card -->
                <div ref="statCards" class="glass rounded-2xl p-6 text-center transform transition-all hover:scale-105 hover:shadow-2xl">
                    <div class="text-sm font-semibold text-violet-300 mb-3 uppercase tracking-wider">
                        ✨ Total Score
                    </div>
                    <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-br from-yellow-400 to-orange-500">
                        {{ displayScore.toLocaleString() }}
                    </div>
                    <div class="mt-2 h-1 w-16 mx-auto bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
                </div>

                <!-- Global Rank Card -->
                <div ref="statCards" class="glass rounded-2xl p-6 text-center transform transition-all hover:scale-105 hover:shadow-2xl">
                    <div class="text-sm font-semibold text-pink-300 mb-3 uppercase tracking-wider">
                        Global Rank
                    </div>
                    <div class="flex items-center justify-center gap-2">
                        <span class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-br from-pink-400 to-violet-500">
                            {{ stats.rank ? `#${stats.rank}` : '--' }}
                        </span>
                        <span v-if="rankMedal" class="text-4xl">{{ rankMedal }}</span>
                    </div>
                    <div class="mt-2 h-1 w-16 mx-auto bg-gradient-to-r from-pink-400 to-violet-500 rounded-full"></div>
                </div>

                <!-- Total XP Card -->
                <div ref="statCards" class="glass rounded-2xl p-6 text-center transform transition-all hover:scale-105 hover:shadow-2xl">
                    <div class="text-sm font-semibold text-cyan-300 mb-3 uppercase tracking-wider">
                        ⚡ Total XP
                    </div>
                    <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-br from-cyan-400 to-blue-500">
                        {{ xpDisplay.toLocaleString() }}
                    </div>
                    <div class="mt-2 h-1 w-16 mx-auto bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full"></div>
                </div>
            </div>

            <!-- MASSIVE BATTLE NOW Button -->
            <div class="flex justify-center py-4">
                <Link
                    ref="battleNowButton"
                    :href="route('battle.index')"
                    class="group relative px-16 py-6 text-3xl font-black uppercase tracking-wider text-white bg-gradient-to-r from-violet-600 to-pink-600 rounded-2xl overflow-hidden transform transition-all hover:scale-105 hover:shadow-2xl animate-glow-pulse"
                >
                    <!-- Animated gradient overlay -->
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-600 to-violet-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                    <!-- Shine effect -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>

                    <span class="relative z-10 drop-shadow-lg">⚔️ BATTLE NOW ⚔️</span>
                </Link>
            </div>

            <!-- Recent Battles Section -->
            <div class="glass rounded-3xl p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-pink-400 uppercase tracking-wide">
                        Recent Battles
                    </h3>
                    <div class="h-px flex-1 ml-4 bg-gradient-to-r from-violet-500/50 to-transparent"></div>
                </div>

                <div v-if="recentBattles.length > 0" class="space-y-4">
                    <div
                        v-for="(battle, index) in recentBattles"
                        :key="battle.id"
                        class="glass-light rounded-xl p-4 flex items-center gap-4 hover:bg-violet-500/10 transition-all duration-300 transform hover:translate-x-2"
                        :style="{ animationDelay: `${index * 0.1}s` }"
                    >
                        <!-- Battle Icon -->
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center text-2xl">
                            ⚔️
                        </div>

                        <!-- Battle Info -->
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-white truncate mb-1">
                                You vs <span class="text-violet-400">{{ getOpponentName(battle) }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="text-gray-400 capitalize">{{ battle.battle_type }}</span>
                                <span class="text-gray-600">•</span>
                                <span class="text-gray-400">{{ formatTimeAgo(battle.created_at) }}</span>
                            </div>
                        </div>

                        <!-- XP Earned Badge -->
                        <div class="flex-shrink-0 px-4 py-2 bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500/30 rounded-lg">
                            <div class="text-xs font-semibold text-green-400">
                                +{{ battle.xp_earned || 10 }} XP
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-16">
                    <div class="mb-6">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-gradient-to-br from-violet-500/20 to-pink-500/20 border-2 border-violet-500/30">
                            <span class="text-5xl">⚔️</span>
                        </div>
                    </div>
                    <p class="text-xl font-bold text-gray-300 mb-2">{{ motivationalMessage }}</p>
                    <p class="text-gray-500 mb-6">No battles yet. Time to prove your worth!</p>
                    <Link
                        :href="route('battle.index')"
                        class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-violet-600 to-pink-600 text-white font-bold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300"
                    >
                        <span>🎮</span>
                        <span>Start Your First Battle</span>
                    </Link>
                </div>
            </div>

            <!-- Quick Actions Row (Secondary) -->
            <div class="grid grid-cols-2 gap-4 max-w-md mx-auto">
                <Link
                    :href="route('profile.edit')"
                    class="glass-light rounded-xl py-4 text-center font-semibold text-gray-300 hover:text-white hover:bg-violet-500/10 transition-all duration-300 transform hover:scale-105"
                >
                    👤 Edit Profile
                </Link>
                <Link
                    :href="route('leaderboard.global')"
                    class="glass-light rounded-xl py-4 text-center font-semibold text-gray-300 hover:text-white hover:bg-pink-500/10 transition-all duration-300 transform hover:scale-105"
                >
                    🏆 Leaderboard
                </Link>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
