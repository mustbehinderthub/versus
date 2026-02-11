export function useLevelSystem() {
    function xpForLevel(level) {
        return Math.floor(2100 * (Math.pow(1.05, level) - 1));
    }

    function xpForNextLevel(level) {
        return Math.floor(100 * Math.pow(1.05, level));
    }

    function calculateLevel(totalXp) {
        let level = 0;
        while (xpForLevel(level + 1) <= totalXp) {
            level++;
        }
        return level;
    }

    function progressToNextLevel(totalXp, level) {
        const currentLevelXp = xpForLevel(level);
        const nextLevelXp = xpForLevel(level + 1);
        const range = nextLevelXp - currentLevelXp;
        if (range <= 0) return 0;
        return Math.min(1, Math.max(0, (totalXp - currentLevelXp) / range));
    }

    return { xpForLevel, xpForNextLevel, calculateLevel, progressToNextLevel };
}
