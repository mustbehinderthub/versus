import { ref, onMounted, onUnmounted } from 'vue';

export function usePwa() {
    const canInstall = ref(false);
    let deferredPrompt = null;

    function handleBeforeInstall(e) {
        e.preventDefault();
        deferredPrompt = e;
        canInstall.value = true;
    }

    async function promptInstall() {
        if (!deferredPrompt) return false;
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        deferredPrompt = null;
        canInstall.value = false;
        return outcome === 'accepted';
    }

    onMounted(() => {
        window.addEventListener('beforeinstallprompt', handleBeforeInstall);
    });

    onUnmounted(() => {
        window.removeEventListener('beforeinstallprompt', handleBeforeInstall);
    });

    return { canInstall, promptInstall };
}
