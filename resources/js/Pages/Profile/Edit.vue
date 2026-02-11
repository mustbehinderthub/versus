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
import { ref, onMounted } from 'vue';
import { gsap } from 'gsap';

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
const sectionsRef = ref([]);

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

onMounted(() => {
    // Subtle stagger animation for sections
    gsap.from('.animate-section', {
        opacity: 0,
        y: 20,
        stagger: 0.1,
        duration: 0.5,
        ease: 'power2.out',
    });
});
</script>

<template>
    <Head title="Edit Profile" />

    <AuthenticatedLayout>
        <div class="py-6 px-4 max-w-4xl mx-auto space-y-6">
            <!-- Versus Profile Section -->
            <div class="glass p-8 rounded-2xl animate-section">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-violet-400">✦</span>
                        Versus Profile
                    </h2>
                    <p class="text-sm text-gray-400">Customize your battle profile and gaming identity.</p>
                </div>

                <!-- Avatar Upload -->
                <div class="flex items-center gap-6 mb-8 pb-8 border-b border-gray-700/50">
                    <div class="avatar-ring">
                        <img
                            :src="user.avatar_url || '/images/default-avatar.svg'"
                            class="w-24 h-24 rounded-full object-cover border-4 border-gray-900/50"
                            :alt="user.name"
                        />
                    </div>
                    <div class="flex-1">
                        <input
                            ref="avatarInput"
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @change="uploadAvatar"
                        />
                        <button
                            type="button"
                            class="px-6 py-3 bg-gradient-to-r from-violet-600 to-pink-600 hover:from-violet-700 hover:to-pink-700 text-white text-sm font-semibold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg"
                            @click="avatarInput?.click()"
                        >
                            Change Avatar
                        </button>
                        <p class="text-xs text-gray-500 mt-2">
                            Upload a profile picture to personalize your gaming profile
                        </p>
                    </div>
                </div>

                <form @submit.prevent="submitVersusProfile" class="space-y-6">
                    <div>
                        <InputLabel for="username" value="Username" class="text-gray-300 font-semibold mb-2" />
                        <TextInput
                            id="username"
                            type="text"
                            class="mt-1 block w-full bg-gray-900/50 border-gray-700/50 text-white focus:border-violet-500 focus:ring-violet-500 rounded-lg"
                            v-model="versusForm.username"
                            placeholder="@username"
                        />
                        <InputError class="mt-2" :message="versusForm.errors.username" />
                    </div>

                    <div>
                        <InputLabel for="bio" value="Bio" class="text-gray-300 font-semibold mb-2" />
                        <textarea
                            id="bio"
                            v-model="versusForm.bio"
                            rows="4"
                            class="mt-1 block w-full rounded-lg bg-gray-900/50 border-gray-700/50 text-white shadow-sm focus:border-violet-500 focus:ring-violet-500 transition-colors"
                            placeholder="Tell others about yourself and your gaming journey..."
                        />
                        <InputError class="mt-2" :message="versusForm.errors.bio" />
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button
                            type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-sm font-semibold rounded-lg transition-all duration-300 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-lg"
                            :disabled="versusForm.processing"
                        >
                            <span v-if="versusForm.processing">Saving...</span>
                            <span v-else>Save Profile</span>
                        </button>
                        <transition
                            enter-active-class="transition-opacity duration-300"
                            leave-active-class="transition-opacity duration-300"
                            enter-from-class="opacity-0"
                            leave-to-class="opacity-0"
                        >
                            <span v-if="versusForm.recentlySuccessful" class="text-sm text-green-400 font-medium">
                                ✓ Saved successfully
                            </span>
                        </transition>
                    </div>
                </form>
            </div>

            <!-- Gallery Upload -->
            <div class="glass p-8 rounded-2xl animate-section">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-pink-400">✦</span>
                        Photo Gallery
                    </h2>
                    <p class="text-sm text-gray-400">Upload up to 5 images to showcase on your profile.</p>
                </div>
                <ImageUploader
                    :existing-images="user.images || []"
                    :max-images="5"
                    :upload-url="route('profile.uploadImage')"
                />
            </div>

            <!-- Category Entries -->
            <div v-if="entries && entries.length > 0" class="glass p-8 rounded-2xl animate-section">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-cyan-400">✦</span>
                        Category Entries
                    </h2>
                    <p class="text-sm text-gray-400">Your current category rankings and scores.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div
                        v-for="entry in entries"
                        :key="entry.id"
                        class="glass-light rounded-xl p-5 hover:scale-105 transition-all duration-300 border border-violet-500/10 hover:border-violet-500/30"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-white text-lg mb-1">
                                    {{ entry.category?.name }}
                                </div>
                                <div class="text-sm text-gray-400">
                                    Current Standing
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold bg-gradient-to-r from-violet-400 to-pink-400 bg-clip-text text-transparent">
                                    {{ entry.score?.toLocaleString() || 0 }}
                                </div>
                                <div class="text-xs text-gray-500">points</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Standard Breeze Profile Sections (Glass themed) -->
            <div class="glass p-8 rounded-2xl animate-section">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-blue-400">✦</span>
                        Account Information
                    </h2>
                    <p class="text-sm text-gray-400">Update your account's profile information and email address.</p>
                </div>
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-2xl"
                />
            </div>

            <div class="glass p-8 rounded-2xl animate-section">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-yellow-400">✦</span>
                        Update Password
                    </h2>
                    <p class="text-sm text-gray-400">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                <UpdatePasswordForm class="max-w-2xl" />
            </div>

            <div class="glass p-8 rounded-2xl animate-section">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white mb-2 flex items-center gap-2">
                        <span class="text-red-400">✦</span>
                        Delete Account
                    </h2>
                    <p class="text-sm text-gray-400">Permanently delete your account and all associated data.</p>
                </div>
                <DeleteUserForm class="max-w-2xl" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Input styling enhancements */
textarea:focus,
input:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.1), 0 0 20px rgba(139, 92, 246, 0.1);
}

/* Hover effect for category entries */
.glass-light:hover {
    background: rgba(15, 15, 35, 0.7);
}

/* Button glow effect on hover */
button[type="submit"]:not(:disabled):hover,
button[type="button"]:hover {
    box-shadow: 0 0 20px rgba(139, 92, 246, 0.4), 0 0 40px rgba(139, 92, 246, 0.2);
}

/* Smooth transitions for all interactive elements */
.glass,
.glass-light {
    transition: all 0.3s ease;
}
</style>
