<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    links: PaginationLink[];
}

defineProps<Props>();
</script>

<template>
    <div v-if="links.length > 3" class="flex items-center justify-center space-x-1">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                :class="[
                    'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                    link.active ? 'bg-blue-600 text-white dark:bg-blue-500' : 'border border-border text-muted-foreground hover:bg-muted',
                ]"
                v-html="link.label"
            />
            <span
                v-else
                :class="[
                    'rounded-md px-3 py-2 text-sm font-medium',
                    link.active ? 'bg-blue-600 text-white dark:bg-blue-500' : 'cursor-not-allowed text-muted-foreground/50',
                ]"
                v-html="link.label"
            />
        </template>
    </div>
</template>
