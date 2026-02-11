import { ref } from 'vue';

export function useScoreAnimation() {
    const displayScore = ref(0);
    const isAnimating = ref(false);

    function animateScore(fromScore, toScore, duration = 1000) {
        isAnimating.value = true;
        displayScore.value = fromScore;
        const diff = toScore - fromScore;
        const startTime = performance.now();

        function step(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            displayScore.value = Math.round(fromScore + diff * progress);
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                displayScore.value = toScore;
                isAnimating.value = false;
            }
        }

        requestAnimationFrame(step);
    }

    return { displayScore, isAnimating, animateScore };
}
