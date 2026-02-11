<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage, Link } from '@inertiajs/vue3';
import BattleArena from '@/Components/Battle/BattleArena.vue';
import ConfettiExplosion from '@/Components/Animation/ConfettiExplosion.vue';
import ScorePopup from '@/Components/Animation/ScorePopup.vue';
import StarBurst from '@/Components/Animation/StarBurst.vue';
import LevelUpModal from '@/Components/Animation/LevelUpModal.vue';

const props = defineProps({
    matchup: Object,
    battleType: String,
    category: Object,
});

const page = usePage();
const hasMatchup = computed(() => props.matchup && props.matchup.battle && props.matchup.contestants?.length === 2);

const streak = ref(0);
const confettiTrigger = ref(0);
const starTrigger = ref(0);
const scorePopups = ref([]);
const showLevelUp = ref(false);
const newLevel = ref(0);
const voting = ref(false);
let popupId = 0;

// Check flash for level change on page load (from redirect after vote)
if (page.props?.flash?.level_changed) {
    newLevel.value = page.props.flash.level_changed;
    showLevelUp.value = true;
}

function onVote(winnerId) {
    if (voting.value) return;
    voting.value = true;
    streak.value++;

    // Submit vote to backend immediately
    const battleId = props.matchup.battle.id;
    const voteUrl = route('battle.vote');

    router.post(voteUrl, {
        battle_id: battleId,
        winner_id: winnerId,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Fire animations after successful vote
            confettiTrigger.value++;
            starTrigger.value++;
            const id = ++popupId;
            scorePopups.value.push({
                id,
                amount: 2,
                position: { x: window.innerWidth / 2 - 30, y: window.innerHeight / 2 },
            });
        },
        onFinish: () => {
            voting.value = false;
        },
        onError: (errors) => {
            console.error('Vote error:', errors);
            voting.value = false;
        },
    });
}

function removePopup(id) {
    scorePopups.value = scorePopups.value.filter((p) => p.id !== id);
}
</script>

<template>
    <Head title="Battle" />

    <AuthenticatedLayout>
        <div class="py-4 px-4 max-w-4xl mx-auto">
            <!-- Category header -->
            <div v-if="category" class="text-center mb-4">
                <h2 class="text-lg font-bold text-white">{{ category.name }}</h2>
            </div>

            <!-- Streak counter -->
            <div v-if="streak > 0" class="text-center mb-4">
                <span class="inline-block bg-violet-600/20 text-violet-400 px-4 py-1 rounded-full text-sm font-bold">
                    Streak: {{ streak }}
                </span>
            </div>

            <!-- Battle Arena (when matchup exists) -->
            <template v-if="hasMatchup">
                <BattleArena
                    :contestant-a="matchup.contestants[0]"
                    :contestant-b="matchup.contestants[1]"
                    :type="battleType"
                    @vote="onVote"
                />

                <div class="text-center mt-6 text-gray-500 text-sm">
                    Tap the profile you prefer or swipe right on mobile
                </div>
            </template>

            <!-- No matchup available -->
            <div v-else class="text-center py-20">
                <div class="text-6xl mb-4">&#9876;</div>
                <h2 class="text-2xl font-bold text-white mb-2">No opponents available</h2>
                <p class="text-gray-400 mb-6">We need more players to start a battle in this category.</p>
                <Link
                    :href="route('battle.index')"
                    class="inline-block px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white font-semibold rounded-xl transition-colors"
                >
                    Try Another Category
                </Link>
            </div>
        </div>

        <!-- Animations -->
        <ConfettiExplosion :trigger="confettiTrigger" />
        <StarBurst :trigger="starTrigger" />

        <ScorePopup
            v-for="popup in scorePopups"
            :key="popup.id"
            :amount="popup.amount"
            :position="popup.position"
            @done="removePopup(popup.id)"
        />

        <LevelUpModal
            v-if="showLevelUp"
            :show="showLevelUp"
            :level="newLevel"
            @close="showLevelUp = false"
        />
    </AuthenticatedLayout>
</template>
