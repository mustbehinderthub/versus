import confetti from 'canvas-confetti';

export function useConfetti() {
    function fireConfetti(options = {}) {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { x: 0.5, y: 0.5 },
            ...options,
        });
    }

    function fireStarBurst(x, y) {
        confetti({
            particleCount: 30,
            spread: 60,
            shapes: ['star'],
            origin: { x, y },
            colors: ['#7c3aed', '#a78bfa', '#c084fc', '#e879f9'],
        });
    }

    return { fireConfetti, fireStarBurst };
}
