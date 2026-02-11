<script setup>
import { ref } from 'vue';
import LevelBadge from '@/Components/Profile/LevelBadge.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    type: {
        type: String,
        default: 'profile',
    },
    isExpanded: {
        type: Boolean,
        default: false,
    },
    selected: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['toggle-expand']);
const showExpanded = ref(props.isExpanded);

function toggleExpand() {
    showExpanded.value = !showExpanded.value;
    emit('toggle-expand', showExpanded.value);
}
</script>

<template>
    <div
        class="relative rounded-2xl bg-gray-800 border-2 transition-all duration-300 cursor-pointer overflow-hidden"
        :class="selected ? 'border-violet-500 ring-2 ring-violet-500/50 shadow-lg shadow-violet-500/20' : 'border-gray-700 hover:border-gray-600'"
        @click.stop="toggleExpand"
    >
        <div class="p-4">
            <div class="flex items-center gap-4">
                <img
                    :src="user.avatar_url || '/images/default-avatar.png'"
                    :alt="user.name"
                    class="w-20 h-20 rounded-full object-cover border-2 border-gray-700"
                />
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-bold text-white truncate">{{ user.name }}</h3>
                    <p v-if="user.username" class="text-sm text-gray-400 truncate">@{{ user.username }}</p>
                    <div class="mt-1">
                        <LevelBadge :level="user.level || 1" :xp="user.score || 0" size="sm" />
                    </div>
                </div>
            </div>

            <div v-if="user.images && user.images.length > 0" class="mt-4">
                <img
                    :src="user.images[0]?.image_url || user.images[0]"
                    :alt="user.name + ' photo'"
                    class="w-full h-48 object-cover rounded-lg"
                />
            </div>
        </div>

        <div
            v-if="showExpanded"
            class="px-4 pb-4 space-y-3 border-t border-gray-700 pt-3"
        >
            <p v-if="user.bio" class="text-sm text-gray-300">{{ user.bio }}</p>

            <div v-if="user.images && user.images.length > 1" class="flex gap-2 overflow-x-auto pb-1">
                <img
                    v-for="(img, i) in user.images.slice(1)"
                    :key="i"
                    :src="img?.image_url || img"
                    :alt="user.name + ' photo ' + (i + 2)"
                    class="w-24 h-24 object-cover rounded-lg flex-shrink-0"
                />
            </div>
        </div>
    </div>
</template>
