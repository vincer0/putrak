<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Card from './Card.vue';

interface Props {
    title: string;
    value: number | string;
    icon: string;
    iconColor: 'blue' | 'yellow' | 'green' | 'purple' | 'red';
    buttonText?: string;
    buttonHref?: string;
}

const props = defineProps<Props>();

const iconColorClasses = {
    blue: 'bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400',
    yellow: 'bg-yellow-100 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400',
    green: 'bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400',
    purple: 'bg-purple-100 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400',
    red: 'bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400',
};

const buttonColorClasses = {
    blue: 'text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300',
    yellow: 'text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-300',
    green: 'text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300',
    purple: 'text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300',
    red: 'text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300',
};
</script>

<template>
    <Card>
        <div class="flex flex-col space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-muted-foreground">{{ title }}</p>
                    <p class="text-3xl font-bold text-foreground">{{ value }}</p>
                </div>
                <div :class="['rounded-full p-3', iconColorClasses[iconColor]]">
                    <div v-html="icon" class="h-6 w-6"></div>
                </div>
            </div>
            <div v-if="buttonText && buttonHref" class="mt-3">
                <Link :href="buttonHref" :class="['text-sm font-medium transition-colors', buttonColorClasses[iconColor]]"> {{ buttonText }} → </Link>
            </div>
        </div>
    </Card>
</template>
