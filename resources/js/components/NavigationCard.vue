<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Card from './Card.vue';

interface Props {
    href: string;
    title: string;
    description: string;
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
    <Link :href="href" class="block">
        <Card :hover="true">
            <div class="flex items-center">
                <div :class="['mr-4 rounded-full p-3', iconColorClasses[iconColor]]">
                    <div v-html="icon" class="h-6 w-6"></div>
                </div>
                <div>
                    <h3 class="font-medium text-foreground">{{ title }}</h3>
                    <p class="text-sm text-muted-foreground">{{ description }}</p>
                </div>
            </div>
        </Card>
    </Link>
</template>
