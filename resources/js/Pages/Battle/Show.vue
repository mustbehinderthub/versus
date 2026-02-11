<script setup>
import { ref, computed, watch, onMounted, nextTick } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import gsap from 'gsap';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BattleArena from '@/Components/Battle/BattleArena.vue';
import { useConfetti } from '@/Composables/useConfetti';

const props = defineProps({
    matchup: Object,
    battleType: String,
    category: Object,
});

const page = usePage();

// Animation refs
const showOverlay = ref(true);
const isReady = ref(false);
const matchmakingText = ref(null);
const leftCard = ref(null);
const rightCard = ref(null);
const vsDisplay = ref(null);
const battleContainer = ref(null);

// Battle state
const streak = ref(0);
const voting = ref(false);
const scorePopup = ref(null);
const shakeScreen = ref(false);

// Computed
const hasMatchup = computed(() =>
    props.matchup?.battle &&
    props.matchup?.contestantA &&
    props.matchup?.contestantB
);

const battleTitle = computed(() => {
    if (props.battleType === 'category' && props.category) {
        return props.category.name;
    }
    return props.battleType === 'profile' ? 'Profile Battle' : 'Battle Arena';
});

const streakEmoji = computed(() => {
    if (streak.value >= 10) return '🔥🔥🔥';
    if (streak.value >= 5) return '🔥🔥';
    if (streak.value >= 3) return '🔥';
    return '';
});

// Confetti composable
const { fireConfetti } = useConfetti();

// GSAP Matchmaking Animation
function playMatchmakingAnimation() {
    if (!hasMatchup.value) {
        showOverlay.value = false;
        isReady.value = true;
        return;
    }

    showOverlay.value = true;
    isReady.value = false;

    nextTick(() => {
        const tl = gsap.timeline();

        // Reset positions
        gsap.set([leftCard.value, rightCard.value, vsDisplay.value], { opacity: 0 });

        // 0ms: "FINDING OPPONENT..." pulsing
        tl.to(matchmakingText.value, {
            scale: 1.1,
            duration: 0.4,
            repeat: 1,
            yoyo: true,
            ease: 'power2.inOut',
        }, 0);

        // 800ms: Change text to "MATCH FOUND!" with bounce
        tl.call(() => {
            if (matchmakingText.value) {
                matchmakingText.value.textContent = 'MATCH FOUND!';
            }
        }, null, 0.8);

        tl.fromTo(matchmakingText.value,
            { scale: 1 },
            {
                scale: 1.3,
                duration: 0.3,
                ease: 'back.out(3)',
            }, 0.8);

        // 1200ms: Left card slides in from left
        tl.fromTo(leftCard.value,
            { x: '-100vw', opacity: 0 },
            {
                x: 0,
                opacity: 1,
                duration: 0.6,
                ease: 'elastic.out(1, 0.5)',
            }, 1.2);

        // 1400ms: Right card slides in from right
        tl.fromTo(rightCard.value,
            { x: '100vw', opacity: 0 },
            {
                x: 0,
                opacity: 1,
                duration: 0.6,
                ease: 'elastic.out(1, 0.5)',
            }, 1.4);

        // 1800ms: VS display scales with bounce
        tl.fromTo(vsDisplay.value,
            { scale: 0, opacity: 0 },
            {
                scale: 1,
                opacity: 1,
                duration: 0.5,
                ease: 'back.out(2)',
            }, 1.8);

        // 2200ms: Fade out overlay and enable interaction
        tl.to(showOverlay.value ? {} : {}, {
            duration: 0.3,
            onStart: () => {
                gsap.to('.matchmaking-overlay', {
                    opacity: 0,
                    duration: 0.3,
                    onComplete: () => {
                        showOverlay.value = false;
                        isReady.value = true;
                    }
                });
            }
        }, 2.2);
    });
}

// Vote handler
function onVote(winnerId) {
    if (voting.value || !isReady.value) return;

    voting.value = true;
    streak.value++;

    const battleId = props.matchup.battle.id;

    router.post(route('battle.vote'), {
        battle_id: battleId,
        winner_id: winnerId,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Fire confetti
            fireConfetti();

            // Check for score deltas
            const flash = page.props.flash;
            if (flash?.score_deltas) {
                const delta = flash.score_deltas[winnerId] || 2;
                showScorePopup(delta);
            }

            // Check for level up
            if (flash?.level_changed) {
                // Handle level up notification (could integrate LevelUpModal here)
                console.log('Level up!', flash.level_changed);
            }

            // Screen shake effect
            triggerScreenShake();
        },
        onFinish: () => {
            voting.value = false;
        },
        onError: (errors) => {
            console.error('Vote error:', errors);
            voting.value = false;
            streak.value = Math.max(0, streak.value - 1);
        },
    });
}

// Score popup
function showScorePopup(amount) {
    scorePopup.value = {
        amount,
        visible: true,
    };

    setTimeout(() => {
        if (scorePopup.value) {
            scorePopup.value.visible = false;
        }
    }, 2000);
}

// Screen shake
function triggerScreenShake() {
    shakeScreen.value = true;

    if (battleContainer.value) {
        gsap.to(battleContainer.value, {
            x: -10,
            duration: 0.05,
            repeat: 5,
            yoyo: true,
            onComplete: () => {
                gsap.set(battleContainer.value, { x: 0 });
                shakeScreen.value = false;
            }
        });
    }
}

// Watch for matchup changes
watch(() => props.matchup, (newMatchup, oldMatchup) => {
    // Only replay animation if matchup actually changed
    if (newMatchup?.battle?.id !== oldMatchup?.battle?.id) {
        playMatchmakingAnimation();
    }
}, { deep: true });

// Play animation on mount
onMounted(() => {
    playMatchmakingAnimation();
});
</script>

<template>
    <Head title="Battle" />

    <AuthenticatedLayout>
        <!-- Matchmaking Overlay -->
        <div
            v-show="showOverlay"
            class="matchmaking-overlay fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm"
        >
            <div class="text-center">
                <h2
                    ref="matchmakingText"
                    class="text-4xl md:text-6xl font-bold text-white neon-text tracking-wider"
                >
                    FINDING OPPONENT...
                </h2>
            </div>
        </div>

        <!-- Main Battle Container -->
        <div
            ref="battleContainer"
            class="py-6 px-4 max-w-7xl mx-auto min-h-screen"
            :class="{ 'shake': shakeScreen }"
        >
            <!-- Header Section -->
            <div class="mb-8 text-center space-y-4">
                <!-- Battle Title -->
                <h1 class="text-3xl md:text-4xl font-bold text-white neon-text">
                    {{ battleTitle }}
                </h1>

                <!-- Streak Counter -->
                <div v-if="streak >= 3" class="inline-flex items-center gap-2">
                    <div class="relative">
                        <div
                            class="px-6 py-3 rounded-full bg-gradient-to-r from-orange-500/20 to-red-500/20 border-2 border-orange-500/50 backdrop-blur-sm animate-pulse"
                        >
                            <span class="text-2xl font-bold text-orange-400">
                                {{ streakEmoji }} {{ streak }} STREAK {{ streakEmoji }}
                            </span>
                        </div>
                        <div class="absolute inset-0 rounded-full bg-orange-500/20 blur-xl animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Battle Arena with Card Refs -->
            <template v-if="hasMatchup">
                <div class="relative">
                    <!-- Left Card Wrapper -->
                    <div ref="leftCard" class="absolute inset-0 pointer-events-none">
                        <div class="pointer-events-auto">
                            <!-- This wrapper receives GSAP animation -->
                        </div>
                    </div>

                    <!-- Right Card Wrapper -->
                    <div ref="rightCard" class="absolute inset-0 pointer-events-none">
                        <div class="pointer-events-auto">
                            <!-- This wrapper receives GSAP animation -->
                        </div>
                    </div>

                    <!-- VS Display -->
                    <div
                        ref="vsDisplay"
                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-30 pointer-events-none"
                    >
                        <div class="relative">
                            <div class="text-6xl md:text-8xl font-black text-white neon-text tracking-wider opacity-90">
                                VS
                            </div>
                            <div class="absolute inset-0 blur-2xl bg-purple-500/30"></div>
                        </div>
                    </div>

                    <!-- Actual Battle Arena Component -->
                    <div :style="{ opacity: isReady ? 1 : 0 }" class="transition-opacity duration-300">
                        <BattleArena
                            :contestant-a="matchup.contestantA"
                            :contestant-b="matchup.contestantB"
                            :type="battleType"
                            @vote="onVote"
                        />
                    </div>
                </div>

                <!-- Instructions -->
                <div class="text-center mt-8">
                    <p class="text-gray-400 text-sm md:text-base">
                        Click on your favorite profile to vote
                    </p>
                </div>
            </template>

            <!-- No Matchup Fallback -->
            <div
                v-else
                class="max-w-2xl mx-auto mt-20"
            >
                <div
                    class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900/50 to-gray-800/30 backdrop-blur-xl border border-white/10 p-12 text-center"
                >
                    <!-- Glass morphism effect -->
                    <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent"></div>

                    <div class="relative z-10 space-y-6">
                        <div class="text-8xl opacity-50">⚔️</div>
                        <h2 class="text-3xl md:text-4xl font-bold text-white neon-text">
                            No Opponents Available
                        </h2>
                        <p class="text-gray-400 text-lg max-w-md mx-auto">
                            There are no available battles right now. Check back soon or try a different category!
                        </p>
                        <div class="pt-4">
                            <a
                                :href="route('battle.index')"
                                class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-purple-500/50"
                            >
                                <span>Browse Categories</span>
                                <span class="text-xl">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Score Popup -->
        <Transition
            enter-active-class="transition-all duration-500 ease-out"
            enter-from-class="opacity-0 scale-50 translate-y-10"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition-all duration-500 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-150 -translate-y-20"
        >
            <div
                v-if="scorePopup?.visible"
                class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-50 pointer-events-none"
            >
                <div class="relative">
                    <div class="text-6xl font-black text-green-400 neon-text">
                        +{{ scorePopup.amount }}
                    </div>
                    <div class="absolute inset-0 blur-2xl bg-green-500/50"></div>
                </div>
            </div>
        </Transition>
    </AuthenticatedLayout>
</template>

<style scoped>
.neon-text {
    text-shadow:
        0 0 10px rgba(168, 85, 247, 0.8),
        0 0 20px rgba(168, 85, 247, 0.6),
        0 0 30px rgba(168, 85, 247, 0.4),
        0 0 40px rgba(168, 85, 247, 0.2);
}

.shake {
    animation: shake 0.3s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

/* Glass morphism utilities */
.backdrop-blur-xl {
    backdrop-filter: blur(20px);
}

.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}
</style>
