<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';
import { useLevelSystem } from '@/Composables/useLevelSystem';
import { computed, onMounted, ref } from 'vue';
import { gsap } from 'gsap';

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

const avatarUrl = computed(() => props.profileUser.avatar_url || '/images/default-avatar.svg');

const rankMedal = computed(() => {
    if (!props.rank) return null;
    if (props.rank === 1) return '🥇';
    if (props.rank === 2) return '🥈';
    if (props.rank === 3) return '🥉';
    return null;
});

const heroRef = ref(null);
const statsRef = ref(null);
const galleryRef = ref(null);
const categoriesRef = ref(null);

onMounted(() => {
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    // Hero entrance
    if (heroRef.value) {
        tl.from(heroRef.value, {
            opacity: 0,
            y: 30,
            duration: 0.6,
        });
    }

    // Stats cards stagger
    if (statsRef.value) {
        const statCards = statsRef.value.querySelectorAll('.stat-card');
        tl.from(statCards, {
            opacity: 0,
            y: 20,
            stagger: 0.1,
            duration: 0.5,
        }, '-=0.3');
    }

    // Gallery section
    if (galleryRef.value) {
        tl.from(galleryRef.value, {
            opacity: 0,
            y: 20,
            duration: 0.5,
        }, '-=0.2');
    }

    // Category cards stagger
    if (categoriesRef.value) {
        const categoryCards = categoriesRef.value.querySelectorAll('.category-card');
        tl.from(categoryCards, {
            opacity: 0,
            scale: 0.9,
            stagger: 0.08,
            duration: 0.4,
        }, '-=0.3');
    }
});
</script>

<template>
    <Head :title="profileUser.name + ' - Profile'" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-4xl mx-auto space-y-6">
            <!-- Hero Header -->
            <div ref="heroRef" class="glass rounded-2xl p-8 text-center relative overflow-hidden">
                <!-- Background gradient effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-violet-600/10 via-transparent to-pink-600/10 pointer-events-none"></div>

                <div class="relative z-10">
                    <!-- Avatar with animated ring -->
                    <div class="inline-block avatar-ring mb-4">
                        <img
                            :src="avatarUrl"
                            :alt="profileUser.name"
                            class="w-28 h-28 rounded-full object-cover border-4 border-gray-900/50"
                        />
                    </div>

                    <!-- Level Badge -->
                    <div class="flex justify-center mb-3">
                        <LevelBadge :level="profileUser.level || 1" :xp="profileUser.total_xp || 0" size="lg" />
                    </div>

                    <!-- XP Progress Bar -->
                    <div class="mb-4">
                        <div class="w-64 mx-auto bg-gray-900/50 rounded-full h-3 overflow-hidden border border-gray-700/50">
                            <div
                                class="bg-gradient-to-r from-violet-500 via-purple-500 to-pink-500 h-full rounded-full transition-all duration-700 relative"
                                :style="{ width: xpProgress + '%' }"
                            >
                                <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                            </div>
                        </div>
                        <div class="text-sm text-violet-400 font-semibold mt-2">
                            {{ xpProgress }}% to next level
                        </div>
                    </div>

                    <!-- Name and Username -->
                    <h1 class="text-3xl font-bold text-white mb-2 neon-text">
                        {{ profileUser.name }}
                    </h1>
                    <p v-if="profileUser.username" class="text-violet-400 text-lg font-medium mb-4">
                        @{{ profileUser.username }}
                    </p>

                    <!-- Bio -->
                    <p v-if="profileUser.bio" class="text-gray-300 text-base max-w-2xl mx-auto leading-relaxed">
                        {{ profileUser.bio }}
                    </p>
                </div>
            </div>

            <!-- Stats Row -->
            <div ref="statsRef" class="grid grid-cols-3 gap-4">
                <!-- Total Score -->
                <div class="glass rounded-xl p-5 text-center stat-card hover:scale-105 transition-transform duration-300 cursor-pointer">
                    <div class="text-3xl font-bold bg-gradient-to-r from-violet-400 to-purple-400 bg-clip-text text-transparent mb-1">
                        {{ profileUser.total_score?.toLocaleString() || 0 }}
                    </div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">
                        Total Score
                    </div>
                </div>

                <!-- Battles -->
                <div class="glass rounded-xl p-5 text-center stat-card hover:scale-105 transition-transform duration-300 cursor-pointer">
                    <div class="text-3xl font-bold bg-gradient-to-r from-pink-400 to-rose-400 bg-clip-text text-transparent mb-1">
                        {{ profileUser.battles_count || 0 }}
                    </div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">
                        Battles
                    </div>
                </div>

                <!-- Global Rank -->
                <div class="glass rounded-xl p-5 text-center stat-card hover:scale-105 transition-transform duration-300 cursor-pointer">
                    <div class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent mb-1">
                        <span v-if="rankMedal" class="mr-1">{{ rankMedal }}</span>
                        <span v-if="rank">#{{ rank.toLocaleString() }}</span>
                        <span v-else>-</span>
                    </div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">
                        Global Rank
                    </div>
                </div>
            </div>

            <!-- Gallery Section -->
            <div
                v-if="profileUser.images && profileUser.images.length > 0"
                ref="galleryRef"
                class="glass rounded-2xl p-6"
            >
                <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-violet-400">✦</span>
                    Gallery
                </h2>
                <div class="flex gap-4 overflow-x-auto pb-3 snap-x snap-mandatory">
                    <img
                        v-for="(img, i) in profileUser.images"
                        :key="i"
                        :src="img.image_url"
                        :alt="profileUser.name + ' photo ' + (i + 1)"
                        class="w-56 h-56 object-cover rounded-xl flex-shrink-0 snap-start hover:scale-105 transition-transform duration-300 border border-violet-500/20 cursor-pointer"
                    />
                </div>
            </div>

            <!-- Category Entries Section -->
            <div
                v-if="categoryEntries.length > 0"
                ref="categoriesRef"
                class="glass rounded-2xl p-6"
            >
                <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <span class="text-pink-400">✦</span>
                    Categories
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div
                        v-for="entry in categoryEntries"
                        :key="entry.id"
                        class="glass-light rounded-xl p-4 category-card hover:scale-105 transition-all duration-300 cursor-pointer border border-violet-500/10 hover:border-violet-500/30"
                    >
                        <div class="font-semibold text-white mb-1">
                            {{ entry.category?.name }}
                        </div>
                        <div class="text-lg font-bold bg-gradient-to-r from-violet-400 to-pink-400 bg-clip-text text-transparent">
                            {{ entry.score?.toLocaleString() }} pts
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.stat-card {
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(139, 92, 246, 0.1), transparent);
    transition: left 0.5s;
}

.stat-card:hover::before {
    left: 100%;
}

.category-card {
    position: relative;
}

.category-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 0.75rem;
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(236, 72, 153, 0.05));
    opacity: 0;
    transition: opacity 0.3s;
}

.category-card:hover::after {
    opacity: 1;
}

/* Smooth scrollbar for gallery */
.overflow-x-auto {
    scrollbar-width: thin;
    scrollbar-color: rgba(139, 92, 246, 0.3) transparent;
}
</style>
