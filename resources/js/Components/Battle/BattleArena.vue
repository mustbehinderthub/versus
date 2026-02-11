<script setup>
import { ref, watch } from 'vue';
import ProfileCard from './ProfileCard.vue';
import SwipeableCard from './SwipeableCard.vue';
import VersusDisplay from './VersusDisplay.vue';

const props = defineProps({
    contestantA: {
        type: Object,
        required: true,
    },
    contestantB: {
        type: Object,
        required: true,
    },
    type: {
        type: String,
        default: 'profile',
    },
});

const emit = defineEmits(['vote']);
const selectedId = ref(null);

watch(() => [props.contestantA?.id, props.contestantB?.id], () => {
    selectedId.value = null;
});

function vote(winnerId) {
    if (selectedId.value) return;

    selectedId.value = winnerId;

    // Haptic feedback for mobile devices
    if (navigator.vibrate) {
        navigator.vibrate([50]);
    }

    emit('vote', winnerId);
}

function handleButtonClick(event, winnerId) {
    // Add ripple effect
    const button = event.currentTarget;
    button.classList.add('ripple');
    setTimeout(() => {
        button.classList.remove('ripple');
    }, 600);

    vote(winnerId);
}

function getFirstName(fullName) {
    return fullName?.split(' ')[0] || '';
}
</script>

<template>
    <div>
        <!-- Desktop: 3D perspective layout -->
        <div class="hidden md:flex items-stretch gap-8" style="perspective: 1200px">
            <!-- Left Contestant -->
            <div class="flex-1 flex flex-col" style="transform: rotateY(3deg); transform-style: preserve-3d;">
                <ProfileCard
                    :user="contestantA"
                    :type="type"
                    :selected="selectedId === contestantA.id"
                />
                <button
                    @click="(e) => handleButtonClick(e, contestantA.id)"
                    class="mt-4 w-full py-4 rounded-2xl font-bold text-lg transition-all duration-300 relative overflow-hidden"
                    :class="[
                        selectedId === contestantA.id
                            ? 'golden-glow ring-2 ring-amber-400 bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-500 text-gray-900'
                            : selectedId
                                ? 'opacity-50 cursor-not-allowed bg-gradient-to-r from-violet-600 to-pink-600 text-white'
                                : 'bg-gradient-to-r from-violet-600 to-pink-600 text-white hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/50'
                    ]"
                    :disabled="!!selectedId"
                >
                    <span v-if="selectedId === contestantA.id">
                        WINNER!
                    </span>
                    <span v-else-if="!selectedId" class="group-hover:hidden">
                        VOTE
                    </span>
                    <span v-else-if="!selectedId" class="hidden group-hover:inline">
                        CHOOSE {{ getFirstName(contestantA.name).toUpperCase() }}
                    </span>
                    <span v-else>
                        VOTE
                    </span>
                </button>
            </div>

            <!-- VS Display -->
            <div class="flex items-center justify-center">
                <VersusDisplay />
            </div>

            <!-- Right Contestant -->
            <div class="flex-1 flex flex-col" style="transform: rotateY(-3deg); transform-style: preserve-3d;">
                <ProfileCard
                    :user="contestantB"
                    :type="type"
                    :selected="selectedId === contestantB.id"
                />
                <button
                    @click="(e) => handleButtonClick(e, contestantB.id)"
                    class="mt-4 w-full py-4 rounded-2xl font-bold text-lg transition-all duration-300 relative overflow-hidden"
                    :class="[
                        selectedId === contestantB.id
                            ? 'golden-glow ring-2 ring-amber-400 bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-500 text-gray-900'
                            : selectedId
                                ? 'opacity-50 cursor-not-allowed bg-gradient-to-r from-violet-600 to-pink-600 text-white'
                                : 'bg-gradient-to-r from-violet-600 to-pink-600 text-white hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/50'
                    ]"
                    :disabled="!!selectedId"
                >
                    <span v-if="selectedId === contestantB.id">
                        WINNER!
                    </span>
                    <span v-else-if="!selectedId" class="group-hover:hidden">
                        VOTE
                    </span>
                    <span v-else-if="!selectedId" class="hidden group-hover:inline">
                        CHOOSE {{ getFirstName(contestantB.name).toUpperCase() }}
                    </span>
                    <span v-else>
                        VOTE
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile: stacked with swipe -->
        <div class="md:hidden space-y-4">
            <!-- Contestant A -->
            <div>
                <SwipeableCard
                    :user="contestantA"
                    :type="type"
                    @swipe-right="vote(contestantA.id)"
                />
                <button
                    @click="(e) => handleButtonClick(e, contestantA.id)"
                    class="mt-3 w-full py-3 rounded-2xl font-bold text-lg transition-all duration-300 relative overflow-hidden"
                    :class="[
                        selectedId === contestantA.id
                            ? 'golden-glow ring-2 ring-amber-400 bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-500 text-gray-900'
                            : selectedId
                                ? 'opacity-50 cursor-not-allowed bg-gradient-to-r from-violet-600 to-pink-600 text-white'
                                : 'bg-gradient-to-r from-violet-600 to-pink-600 text-white active:scale-95'
                    ]"
                    :disabled="!!selectedId"
                >
                    <span v-if="selectedId === contestantA.id">
                        WINNER!
                    </span>
                    <span v-else>
                        Choose {{ getFirstName(contestantA.name) }}
                    </span>
                </button>
            </div>

            <!-- VS Display -->
            <div class="flex justify-center">
                <VersusDisplay />
            </div>

            <!-- Contestant B -->
            <div>
                <SwipeableCard
                    :user="contestantB"
                    :type="type"
                    @swipe-right="vote(contestantB.id)"
                />
                <button
                    @click="(e) => handleButtonClick(e, contestantB.id)"
                    class="mt-3 w-full py-3 rounded-2xl font-bold text-lg transition-all duration-300 relative overflow-hidden"
                    :class="[
                        selectedId === contestantB.id
                            ? 'golden-glow ring-2 ring-amber-400 bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-500 text-gray-900'
                            : selectedId
                                ? 'opacity-50 cursor-not-allowed bg-gradient-to-r from-violet-600 to-pink-600 text-white'
                                : 'bg-gradient-to-r from-violet-600 to-pink-600 text-white active:scale-95'
                    ]"
                    :disabled="!!selectedId"
                >
                    <span v-if="selectedId === contestantB.id">
                        WINNER!
                    </span>
                    <span v-else>
                        Choose {{ getFirstName(contestantB.name) }}
                    </span>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.golden-glow {
    animation: golden-pulse 2s ease-in-out infinite;
}

@keyframes golden-pulse {
    0%, 100% {
        box-shadow: 0 0 20px rgba(251, 191, 36, 0.5),
                    0 0 40px rgba(251, 191, 36, 0.3),
                    0 0 60px rgba(251, 191, 36, 0.2);
    }
    50% {
        box-shadow: 0 0 30px rgba(251, 191, 36, 0.7),
                    0 0 60px rgba(251, 191, 36, 0.5),
                    0 0 90px rgba(251, 191, 36, 0.3);
    }
}

.ripple {
    animation: ripple-effect 0.6s ease-out;
}

@keyframes ripple-effect {
    0% {
        box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.7),
                    0 0 0 0 rgba(139, 92, 246, 0.7);
    }
    50% {
        box-shadow: 0 0 0 15px rgba(139, 92, 246, 0.3),
                    0 0 0 30px rgba(139, 92, 246, 0.1);
    }
    100% {
        box-shadow: 0 0 0 30px rgba(139, 92, 246, 0),
                    0 0 0 60px rgba(139, 92, 246, 0);
    }
}

/* Hover effect for desktop buttons */
@media (min-width: 768px) {
    button:not(:disabled):not(.golden-glow):hover {
        background: linear-gradient(to right, rgb(124, 58, 237), rgb(219, 39, 119));
        box-shadow: 0 20px 40px rgba(139, 92, 246, 0.6),
                    0 0 80px rgba(139, 92, 246, 0.4);
    }

    button:not(:disabled):not(.golden-glow):active {
        transform: scale(0.98);
    }
}
</style>
