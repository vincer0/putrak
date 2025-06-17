<script setup lang="ts">
import Card from './Card.vue';

interface Props {
    title: string;
    value: number | string;
    icon: string;
    iconColor: 'blue' | 'yellow' | 'green' | 'purple' | 'red';
}

const props = defineProps<Props>();

const iconColorClasses = {
    blue: 'bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400',
    yellow: 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400',
    green: 'bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400',
    purple: 'bg-purple-100 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400',
    red: 'bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400',
};
</script>

<template>
    <Card>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-muted-foreground">{{ title }}</p>
                <p class="text-3xl font-bold text-foreground">{{ value }}</p>
            </div>
            <div :class="['rounded-full p-3', iconColorClasses[iconColor]]">
                <div v-html="icon" class="h-6 w-6"></div>
            </div>
        </div>
    </Card>
</template>
