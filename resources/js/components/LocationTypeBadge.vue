<script setup lang="ts">
interface Props {
    type: string;
    variant?: 'default' | 'small';
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'default',
});

const getTypeColor = (type: string) => {
    switch (type) {
        case 'septic_tank':
            return 'text-brown-600 bg-brown-100 dark:text-brown-300 dark:bg-brown-900/30';
        case 'grease_trap':
            return 'text-orange-600 bg-orange-100 dark:text-orange-300 dark:bg-orange-900/30';
        case 'porta_potty':
            return 'text-blue-600 bg-blue-100 dark:text-blue-300 dark:bg-blue-900/30';
        case 'industrial':
            return 'text-purple-600 bg-purple-100 dark:text-purple-300 dark:bg-purple-900/30';
        case 'other':
            return 'text-gray-600 bg-gray-100 dark:text-gray-300 dark:bg-gray-800';
        default:
            return 'text-gray-600 bg-gray-100 dark:text-gray-300 dark:bg-gray-800';
    }
};

const getSizeClasses = (variant: string) => {
    switch (variant) {
        case 'small':
            return 'px-2 py-1 text-xs';
        default:
            return 'px-3 py-1 text-sm';
    }
};

const formatType = (type: string) => {
    const formatted = type.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase());
    switch (type) {
        case 'septic_tank':
            return 'Septic Tank';
        case 'grease_trap':
            return 'Grease Trap';
        case 'porta_potty':
            return 'Porta Potty';
        case 'industrial':
            return 'Industrial';
        case 'other':
            return 'Other';
        default:
            return formatted;
    }
};

const getTypeIcon = (type: string) => {
    switch (type) {
        case 'septic_tank':
            return '🏠';
        case 'grease_trap':
            return '🍳';
        case 'porta_potty':
            return '🚽';
        case 'industrial':
            return '🏭';
        case 'other':
            return '📍';
        default:
            return '📍';
    }
};
</script>

<template>
    <span :class="['inline-flex items-center rounded-full font-medium', getTypeColor(type), getSizeClasses(variant)]">
        <span class="mr-1">{{ getTypeIcon(type) }}</span>
        {{ formatType(type) }}
    </span>
</template>
