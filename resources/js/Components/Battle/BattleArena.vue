<script setup>
import { ref } from 'vue';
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

function vote(winnerId) {
    if (selectedId.value) return;
    selectedId.value = winnerId;
    emit('vote', winnerId);
}
</script>

<template>
    <div>
        <!-- Desktop: side by side -->
        <div class="hidden md:flex items-stretch gap-4">
            <div class="flex-1 flex flex-col">
                <ProfileCard
                    :user="contestantA"
                    :type="type"
                    :selected="selectedId === contestantA.id"
                />
                <button
                    @click="vote(contestantA.id)"
                    class="mt-3 w-full py-3 rounded-xl font-bold text-lg transition-all"
                    :class="selectedId === contestantA.id
                        ? 'bg-violet-500 text-white scale-105 ring-2 ring-violet-400'
                        : 'bg-gray-700 hover:bg-violet-600 text-white hover:scale-105'"
                    :disabled="!!selectedId"
                >
                    Choose
                </button>
            </div>
            <div class="flex items-center">
                <VersusDisplay />
            </div>
            <div class="flex-1 flex flex-col">
                <ProfileCard
                    :user="contestantB"
                    :type="type"
                    :selected="selectedId === contestantB.id"
                />
                <button
                    @click="vote(contestantB.id)"
                    class="mt-3 w-full py-3 rounded-xl font-bold text-lg transition-all"
                    :class="selectedId === contestantB.id
                        ? 'bg-violet-500 text-white scale-105 ring-2 ring-violet-400'
                        : 'bg-gray-700 hover:bg-violet-600 text-white hover:scale-105'"
                    :disabled="!!selectedId"
                >
                    Choose
                </button>
            </div>
        </div>

        <!-- Mobile: stacked with swipe -->
        <div class="md:hidden space-y-3">
            <div>
                <SwipeableCard
                    :user="contestantA"
                    :type="type"
                    @swipe-right="vote(contestantA.id)"
                />
                <button
                    @click="vote(contestantA.id)"
                    class="mt-2 w-full py-3 rounded-xl font-bold transition-all"
                    :class="selectedId === contestantA.id
                        ? 'bg-violet-500 text-white'
                        : 'bg-gray-700 hover:bg-violet-600 text-white'"
                    :disabled="!!selectedId"
                >
                    Choose {{ contestantA.name?.split(' ')[0] }}
                </button>
            </div>
            <VersusDisplay />
            <div>
                <SwipeableCard
                    :user="contestantB"
                    :type="type"
                    @swipe-right="vote(contestantB.id)"
                />
                <button
                    @click="vote(contestantB.id)"
                    class="mt-2 w-full py-3 rounded-xl font-bold transition-all"
                    :class="selectedId === contestantB.id
                        ? 'bg-violet-500 text-white'
                        : 'bg-gray-700 hover:bg-violet-600 text-white'"
                    :disabled="!!selectedId"
                >
                    Choose {{ contestantB.name?.split(' ')[0] }}
                </button>
            </div>
        </div>
    </div>
</template>
