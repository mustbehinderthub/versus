<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    existingImages: {
        type: Array,
        default: () => [],
    },
    maxImages: {
        type: Number,
        default: 5,
    },
    uploadUrl: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['uploaded']);
const previews = ref(props.existingImages.map(img => typeof img === 'string' ? img : img.image_url));
const files = ref([]);
const uploading = ref(false);
const progress = ref(0);
const dragOver = ref(false);
const fileInput = ref(null);

function handleFiles(newFiles) {
    const remaining = props.maxImages - previews.value.length;
    const filesToAdd = Array.from(newFiles).slice(0, remaining);

    filesToAdd.forEach((file) => {
        files.value.push(file);
        const reader = new FileReader();
        reader.onload = (e) => {
            previews.value.push(e.target.result);
        };
        reader.readAsDataURL(file);
    });
}

function onDrop(e) {
    dragOver.value = false;
    handleFiles(e.dataTransfer.files);
}

function onFileChange(e) {
    handleFiles(e.target.files);
}

function removeImage(index) {
    previews.value.splice(index, 1);
    if (index >= props.existingImages.length) {
        files.value.splice(index - props.existingImages.length, 1);
    }
}

async function upload() {
    if (files.value.length === 0) return;
    uploading.value = true;

    for (let i = 0; i < files.value.length; i++) {
        progress.value = Math.round((i / files.value.length) * 100);
        await new Promise((resolve, reject) => {
            router.post(props.uploadUrl, { image: files.value[i] }, {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: resolve,
                onError: reject,
            });
        });
    }

    uploading.value = false;
    files.value = [];
    progress.value = 0;
    emit('uploaded');
}
</script>

<template>
    <div class="space-y-4">
        <div
            class="border-2 border-dashed rounded-xl p-6 text-center transition-colors cursor-pointer"
            :class="dragOver ? 'border-violet-500 bg-violet-500/10' : 'border-gray-600 hover:border-gray-500'"
            @dragover.prevent="dragOver = true"
            @dragleave="dragOver = false"
            @drop.prevent="onDrop"
            @click="fileInput?.click()"
        >
            <input
                ref="fileInput"
                type="file"
                accept="image/*"
                multiple
                class="hidden"
                @change="onFileChange"
            />
            <svg class="mx-auto h-10 w-10 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p class="mt-2 text-sm text-gray-400">
                Drag and drop images or click to browse
            </p>
            <p class="text-xs text-gray-500 mt-1">
                {{ previews.length }} / {{ maxImages }} images
            </p>
        </div>

        <div v-if="previews.length > 0" class="flex gap-3 flex-wrap">
            <div
                v-for="(src, i) in previews"
                :key="i"
                class="relative group"
            >
                <img :src="src" class="w-20 h-20 object-cover rounded-lg" />
                <button
                    type="button"
                    class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 rounded-full text-white text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
                    @click.stop="removeImage(i)"
                >
                    x
                </button>
            </div>
        </div>

        <div v-if="uploading" class="w-full bg-gray-700 rounded-full h-2">
            <div
                class="bg-violet-600 h-2 rounded-full transition-all duration-300"
                :style="{ width: progress + '%' }"
            />
        </div>

        <button
            v-if="files.length > 0"
            type="button"
            class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-50"
            :disabled="uploading"
            @click="upload"
        >
            {{ uploading ? 'Uploading...' : 'Upload Images' }}
        </button>
    </div>
</template>
