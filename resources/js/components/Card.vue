<script setup lang="ts">
interface Props {
    padding?: boolean;
    shadow?: boolean;
    hover?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    padding: true,
    shadow: true,
    hover: false,
});
</script>

<template>
    <div
        :class="[
            'rounded-lg border bg-card',
            {
                'p-6': padding,
                'shadow-sm': shadow,
                'transition-shadow hover:shadow-md': hover,
            },
        ]"
    >
        <slot />
    </div>
</template>
