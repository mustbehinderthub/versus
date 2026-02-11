import { ref, onUnmounted } from 'vue';

export function useSwipe() {
    const swipeDeltaX = ref(0);
    const isSwiping = ref(false);

    let startX = 0;
    let startY = 0;
    let swiping = false;
    let swipeLeftCb = null;
    let swipeRightCb = null;
    let cleanupFns = [];

    function onSwipeLeft(cb) {
        swipeLeftCb = cb;
    }

    function onSwipeRight(cb) {
        swipeRightCb = cb;
    }

    function handlePointerDown(e) {
        startX = e.clientX;
        startY = e.clientY;
        swiping = true;
        isSwiping.value = true;
        swipeDeltaX.value = 0;
    }

    function handlePointerMove(e) {
        if (!swiping) return;
        const dx = e.clientX - startX;
        const dy = Math.abs(e.clientY - startY);
        if (dy > 30) {
            swiping = false;
            isSwiping.value = false;
            swipeDeltaX.value = 0;
            return;
        }
        swipeDeltaX.value = dx;
    }

    function handlePointerUp() {
        if (!swiping) return;
        swiping = false;
        isSwiping.value = false;
        if (swipeDeltaX.value > 50 && swipeRightCb) {
            swipeRightCb();
        } else if (swipeDeltaX.value < -50 && swipeLeftCb) {
            swipeLeftCb();
        }
        swipeDeltaX.value = 0;
    }

    function bind(el) {
        if (!el) return;
        el.addEventListener('pointerdown', handlePointerDown);
        el.addEventListener('pointermove', handlePointerMove);
        el.addEventListener('pointerup', handlePointerUp);
        el.addEventListener('pointercancel', handlePointerUp);
        cleanupFns.push(() => {
            el.removeEventListener('pointerdown', handlePointerDown);
            el.removeEventListener('pointermove', handlePointerMove);
            el.removeEventListener('pointerup', handlePointerUp);
            el.removeEventListener('pointercancel', handlePointerUp);
        });
    }

    onUnmounted(() => {
        cleanupFns.forEach((fn) => fn());
        cleanupFns = [];
    });

    return { onSwipeLeft, onSwipeRight, swipeDeltaX, isSwiping, bind };
}
