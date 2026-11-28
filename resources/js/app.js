
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.createIcons = createIcons;

Alpine.start();

function renderLucideIcons() {
    createIcons({
        icons,
        attrs: {
            'stroke-width': 1.8,
        },
    });
}

document.addEventListener('DOMContentLoaded', renderLucideIcons);
document.addEventListener('livewire:navigated', renderLucideIcons);
