<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import ImageUploader from '@/Components/Profile/ImageUploader.vue';
import { ref } from 'vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    images: {
        type: Array,
        default: () => [],
    },
    entries: {
        type: Array,
        default: () => [],
    },
});

const user = usePage().props.auth.user;

const versusForm = useForm({
    username: user.username || '',
    bio: user.bio || '',
});

const avatarInput = ref(null);

function submitVersusProfile() {
    versusForm.post(route('profile.updateProfile'), {
        preserveScroll: true,
    });
}

function uploadAvatar(e) {
    const file = e.target.files[0];
    if (!file) return;
    const form = useForm({ avatar: file });
    form.post(route('profile.updateProfile'), {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Edit Profile" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-3xl mx-auto space-y-6">
            <!-- Versus Profile Section -->
            <div class="bg-gray-800 p-6 rounded-2xl">
                <h2 class="text-lg font-bold text-white mb-1">Versus Profile</h2>
                <p class="text-sm text-gray-400 mb-4">Customize your battle profile.</p>

                <!-- Avatar Upload -->
                <div class="flex items-center gap-4 mb-6">
                    <img
                        :src="user.avatar_url || '/images/default-avatar.png'"
                        class="w-20 h-20 rounded-full object-cover border-2 border-violet-600"
                    />
                    <div>
                        <input
                            ref="avatarInput"
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @change="uploadAvatar"
                        />
                        <button
                            type="button"
                            class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium rounded-lg transition-colors"
                            @click="avatarInput?.click()"
                        >
                            Change Avatar
                        </button>
                    </div>
                </div>

                <form @submit.prevent="submitVersusProfile" class="space-y-4">
                    <div>
                        <InputLabel for="username" value="Username" class="text-gray-300" />
                        <TextInput
                            id="username"
                            type="text"
                            class="mt-1 block w-full bg-gray-900 border-gray-700 text-white"
                            v-model="versusForm.username"
                            placeholder="@username"
                        />
                        <InputError class="mt-1" :message="versusForm.errors.username" />
                    </div>

                    <div>
                        <InputLabel for="bio" value="Bio" class="text-gray-300" />
                        <textarea
                            id="bio"
                            v-model="versusForm.bio"
                            rows="3"
                            class="mt-1 block w-full rounded-md bg-gray-900 border-gray-700 text-white shadow-sm focus:border-violet-500 focus:ring-violet-500"
                            placeholder="Tell others about yourself..."
                        />
                        <InputError class="mt-1" :message="versusForm.errors.bio" />
                    </div>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-50"
                        :disabled="versusForm.processing"
                    >
                        Save Profile
                    </button>
                </form>
            </div>

            <!-- Gallery Upload -->
            <div class="bg-gray-800 p-6 rounded-2xl">
                <h2 class="text-lg font-bold text-white mb-1">Photo Gallery</h2>
                <p class="text-sm text-gray-400 mb-4">Upload up to 5 images for your profile.</p>
                <ImageUploader
                    :existing-images="user.images || []"
                    :max-images="5"
                    :upload-url="route('profile.uploadImage')"
                />
            </div>

            <!-- Category Entries -->
            <div v-if="entries && entries.length > 0" class="bg-gray-800 p-6 rounded-2xl">
                <h2 class="text-lg font-bold text-white mb-4">Category Entries</h2>
                <div class="space-y-3">
                    <div
                        v-for="entry in entries"
                        :key="entry.id"
                        class="flex items-center justify-between bg-gray-900 rounded-xl p-4"
                    >
                        <div>
                            <div class="font-semibold text-white">{{ entry.category?.name }}</div>
                            <div class="text-sm text-gray-500">{{ entry.score?.toLocaleString() || 0 }} points</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Standard Breeze Profile Sections (themed dark) -->
            <div class="bg-gray-800 p-6 rounded-2xl">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-xl"
                />
            </div>

            <div class="bg-gray-800 p-6 rounded-2xl">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="bg-gray-800 p-6 rounded-2xl">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
