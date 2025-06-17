<script setup lang="ts">
import Card from './Card.vue';

interface Job {
    id: number;
    job_number: string;
    scheduled_date: string;
    scheduled_time: string;
    status: string;
    customer: {
        name: string;
        company?: string;
    };
    truck: {
        truck_number: string;
        make: string;
        model: string;
    };
    driver: {
        name: string;
    };
    service_type?: {
        name: string;
    };
}

interface Props {
    title: string;
    jobs: Job[];
    emptyMessage: string;
    showServiceType?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showServiceType: false,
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
        default:
            return 'text-gray-600 bg-gray-100 dark:text-gray-300 dark:bg-gray-800';
    }
};
</script>

<template>
    <Card :padding="false">
        <div class="border-b p-6">
            <h3 class="text-lg font-semibold text-foreground">{{ title }}</h3>
        </div>
        <div class="p-6">
            <div v-if="jobs.length === 0" class="py-8 text-center text-muted-foreground">
                {{ emptyMessage }}
            </div>
            <div v-else class="space-y-4">
                <div v-for="job in jobs" :key="job.id" class="flex items-center justify-between rounded-lg border bg-background p-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <p class="font-medium text-foreground">{{ job.job_number }}</p>
                            <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(job.status)]">
                                {{ job.status.replace('_', ' ') }}
                            </span>
                        </div>
                        <p class="text-sm text-muted-foreground">
                            {{ job.customer.company ? job.customer.company : job.customer.name }}
                        </p>
                        <p class="text-sm text-muted-foreground">
                            <template v-if="showServiceType && job.service_type"> {{ job.service_type.name }} • {{ job.scheduled_date }} </template>
                            <template v-else> {{ job.truck.truck_number }} • {{ job.driver.name }} • {{ job.scheduled_time }} </template>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </Card>
</template>
