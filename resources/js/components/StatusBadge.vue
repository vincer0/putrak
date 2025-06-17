<script setup lang="ts">
interface Props {
    status: string;
    variant?: 'default' | 'small';
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'default',
});

const getStatusColor = (status: string) => {
    switch (status) {
        case 'scheduled':
            return 'text-blue-600 bg-blue-100 dark:text-blue-300 dark:bg-blue-900/30';
        case 'in_progress':
            return 'text-yellow-600 bg-yellow-100 dark:text-yellow-300 dark:bg-yellow-900/30';
        case 'completed':
            return 'text-green-600 bg-green-100 dark:text-green-300 dark:bg-green-900/30';
        case 'cancelled':
            return 'text-red-600 bg-red-100 dark:text-red-300 dark:bg-red-900/30';
        case 'active':
            return 'text-green-600 bg-green-100 dark:text-green-300 dark:bg-green-900/30';
        case 'inactive':
            return 'text-red-600 bg-red-100 dark:text-red-300 dark:bg-red-900/30';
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

const formatStatus = (status: string) => {
    return status.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase());
};
</script>

<template>
    <span :class="['inline-flex items-center rounded-full font-medium', getStatusColor(status), getSizeClasses(variant)]">
        {{ formatStatus(status) }}
    </span>
</template>
