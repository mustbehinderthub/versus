<script setup>
import { computed } from 'vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    type: {
        type: String,
        default: 'profile',
    },
    selected: {
        type: Boolean,
        default: false,
    },
});

const mainImage = computed(() => {
    if (!props.user.images || props.user.images.length === 0) {
        return null;
    }
    const firstImage = props.user.images[0];
    return firstImage?.image_url || firstImage;
});

const avatarUrl = computed(() => {
    return props.user.avatar_url || '/images/default-avatar.svg';
});
</script>

<template>
    <div
        class="glass rounded-2xl overflow-hidden transition-all duration-300"
        :class="{
            'golden-glow ring-2 ring-amber-400': selected
        }"
        @click.stop
    >
        <!-- Main Photo Area -->
        <div class="relative overflow-hidden">
            <div v-if="mainImage" class="aspect-[3/4] w-full overflow-hidden">
                <img
                    :src="mainImage"
                    :alt="user.name"
                    class="w-full h-full object-cover rounded-t-2xl transition-transform duration-300 hover:scale-105"
                />
            </div>
            <div
                v-else
                class="aspect-[3/4] w-full rounded-t-2xl bg-gradient-to-br from-violet-600 via-purple-600 to-pink-600"
            ></div>
        </div>

        <!-- Avatar Section -->
        <div class="relative px-4 -mt-10">
            <div class="flex items-end justify-between">
                <div class="relative">
                    <div class="avatar-ring w-20 h-20 rounded-full flex items-center justify-center">
                        <img
                            :src="avatarUrl"
                            :alt="user.name"
                            class="w-full h-full rounded-full border-4 border-gray-900 object-cover"
                        />
                    </div>
                    <!-- Level Badge -->
                    <div
                        class="absolute -bottom-1 -right-1 bg-violet-600 text-white text-xs font-bold w-7 h-7 rounded-full flex items-center justify-center border-2 border-gray-900 shadow-lg"
                    >
                        {{ user.level || 1 }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="p-4 pt-3">
            <h3 class="text-xl font-bold text-white" style="text-shadow: 0 2px 4px rgba(0,0,0,0.5)">
                {{ user.name }}
            </h3>
            <p v-if="user.username" class="text-sm text-violet-400 mt-0.5">
                @{{ user.username }}
            </p>
            <p v-if="user.bio" class="text-sm text-gray-400 mt-2 line-clamp-2">
                {{ user.bio }}
            </p>
        </div>

        <!-- Winner Overlay -->
        <div
            v-if="selected"
            class="absolute inset-0 flex items-center justify-center pointer-events-none"
        >
            <div
                class="winner-stamp transform -rotate-12 text-6xl font-black text-amber-400 opacity-90 transition-all duration-500"
                style="
                    text-shadow:
                        0 0 10px rgba(251, 191, 36, 0.8),
                        0 0 20px rgba(251, 191, 36, 0.6),
                        3px 3px 0 rgba(0, 0, 0, 0.8),
                        -1px -1px 0 rgba(251, 191, 36, 1),
                        1px -1px 0 rgba(251, 191, 36, 1),
                        -1px 1px 0 rgba(251, 191, 36, 1),
                        1px 1px 0 rgba(251, 191, 36, 1);
                "
            >
                WINNER
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Glass Morphism */
.glass {
    background: rgba(17, 24, 39, 0.7);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
}

/* Golden Glow Effect */
.golden-glow {
    box-shadow:
        0 0 20px rgba(251, 191, 36, 0.4),
        0 0 40px rgba(251, 191, 36, 0.2),
        0 8px 32px 0 rgba(0, 0, 0, 0.37);
    animation: pulse-glow 2s ease-in-out infinite;
}

@keyframes pulse-glow {
    0%, 100% {
        box-shadow:
            0 0 20px rgba(251, 191, 36, 0.4),
            0 0 40px rgba(251, 191, 36, 0.2),
            0 8px 32px 0 rgba(0, 0, 0, 0.37);
    }
    50% {
        box-shadow:
            0 0 30px rgba(251, 191, 36, 0.6),
            0 0 60px rgba(251, 191, 36, 0.3),
            0 8px 32px 0 rgba(0, 0, 0, 0.37);
    }
}

/* Avatar Ring with Animated Gradient */
.avatar-ring {
    position: relative;
    background: linear-gradient(
        45deg,
        #8b5cf6,
        #a855f7,
        #c026d3,
        #d946ef,
        #ec4899,
        #8b5cf6
    );
    background-size: 300% 300%;
    animation: gradient-rotate 3s ease infinite;
    padding: 2px;
}

@keyframes gradient-rotate {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

/* Winner Stamp Animation */
.winner-stamp {
    animation: stamp-in 0.5s cubic-bezier(0.36, 0, 0.66, -0.56) forwards;
}

@keyframes stamp-in {
    0% {
        transform: scale(0) rotate(-12deg);
        opacity: 0;
    }
    50% {
        transform: scale(1.2) rotate(-12deg);
    }
    100% {
        transform: scale(1) rotate(-12deg);
        opacity: 0.9;
    }
}

/* Line Clamp Support (if not using Tailwind plugin) */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
