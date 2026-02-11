<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';
import { useLevelSystem } from '@/Composables/useLevelSystem';
import { computed } from 'vue';

const props = defineProps({
    profileUser: {
        type: Object,
        required: true,
    },
    rank: {
        type: Number,
        default: null,
    },
});

const { progressToNextLevel } = useLevelSystem();

const xpProgress = computed(() => {
    return Math.round(progressToNextLevel(props.profileUser.total_xp || 0, props.profileUser.level || 1) * 100);
});

const categoryEntries = computed(() => props.profileUser.category_entries || []);

const galleryIndex = computed({
    get: () => 0,
    set: () => {},
});
</script>

<template>
    <Head :title="profileUser.name + ' - Profile'" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-3xl mx-auto space-y-6">
            <!-- Header -->
            <div class="bg-gray-800 rounded-2xl p-6 text-center">
                <img
                    :src="profileUser.avatar_url || '/images/default-avatar.png'"
                    :alt="profileUser.name"
                    class="w-24 h-24 rounded-full mx-auto object-cover border-4 border-violet-600"
                />
                <h1 class="text-2xl font-bold text-white mt-4">{{ profileUser.name }}</h1>
                <p v-if="profileUser.username" class="text-gray-400">@{{ profileUser.username }}</p>

                <div class="flex justify-center mt-4">
                    <LevelBadge :level="profileUser.level || 1" :xp="profileUser.total_xp || 0" size="lg" />
                </div>

                <div class="mt-3">
                    <div class="w-48 mx-auto bg-gray-700 rounded-full h-2">
                        <div
                            class="bg-gradient-to-r from-violet-500 to-pink-500 h-2 rounded-full transition-all"
                            :style="{ width: xpProgress + '%' }"
                        />
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ xpProgress }}% to next level</div>
                </div>

                <p v-if="profileUser.bio" class="text-gray-300 mt-4 text-sm max-w-md mx-auto">{{ profileUser.bio }}</p>
            </div>

            <!-- Gallery -->
            <div v-if="profileUser.images && profileUser.images.length > 0" class="bg-gray-800 rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-4">Gallery</h2>
                <div class="flex gap-3 overflow-x-auto pb-2 snap-x">
                    <img
                        v-for="(img, i) in profileUser.images"
                        :key="i"
                        :src="img.image_url"
                        :alt="profileUser.name + ' photo ' + (i + 1)"
                        class="w-48 h-48 object-cover rounded-xl flex-shrink-0 snap-start"
                    />
                </div>
            </div>

            <!-- Category Entries -->
            <div v-if="categoryEntries.length > 0" class="bg-gray-800 rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-4">Categories</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div
                        v-for="entry in categoryEntries"
                        :key="entry.id"
                        class="bg-gray-900 rounded-xl p-4"
                    >
                        <div class="font-semibold text-white">{{ entry.category?.name }}</div>
                        <div class="text-sm text-violet-400 font-bold mt-1">{{ entry.score?.toLocaleString() }} pts</div>
                    </div>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="bg-gray-800 rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-4">Stats</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-900 rounded-xl p-4 text-center">
                        <div class="text-xl font-bold text-white">{{ profileUser.total_score?.toLocaleString() || 0 }}</div>
                        <div class="text-xs text-gray-500">Total Score</div>
                    </div>
                    <div class="bg-gray-900 rounded-xl p-4 text-center">
                        <div class="text-xl font-bold text-white">{{ profileUser.battles_count || 0 }}</div>
                        <div class="text-xs text-gray-500">Battles</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
