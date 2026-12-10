import { createIcons, icons } from 'lucide';

window.lucide = {
    createIcons: (options = {}) => createIcons({ icons, ...options }),
};

document.addEventListener('DOMContentLoaded', () => {
    window.lucide.createIcons();
});
