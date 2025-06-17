<script setup lang="ts">
interface Props {
    title?: string;
    description?: string;
    spacing?: 'sm' | 'md' | 'lg';
}

const props = withDefaults(defineProps<Props>(), {
    spacing: 'md',
});

const spacingClasses = {
    sm: 'gap-4',
    md: 'gap-6',
    lg: 'gap-8',
};
</script>

<template>
    <div :class="['flex flex-col', spacingClasses[spacing]]">
        <div v-if="title || description" class="space-y-1">
            <h2 v-if="title" class="text-xl font-semibold text-foreground">{{ title }}</h2>
            <p v-if="description" class="text-muted-foreground">{{ description }}</p>
        </div>
        <slot />
    </div>
</template>
