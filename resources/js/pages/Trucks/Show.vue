<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

interface Truck {
    id: number;
    truck_number: string;
    license_plate: string;
    make: string;
    model: string;
    year: number;
    tank_capacity: number;
    hourly_rate?: number;
    status: string;
    notes?: string;
}

interface Props {
    truck: Truck;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Trucks',
        href: '/trucks',
    },
    {
        title: props.truck.truck_number,
        href: `/trucks/${props.truck.id}`,
    },
];

const getStatusColor = (status: string) => {
    switch (status) {
        case 'active':
            return 'text-green-600 dark:text-green-300 bg-green-100 dark:bg-green-900/30';
        case 'maintenance':
            return 'text-yellow-600 dark:text-yellow-300 bg-yellow-100 dark:bg-yellow-900/30';
        case 'out_of_service':
            return 'text-red-600 dark:text-red-300 bg-red-100 dark:bg-red-900/30';
        default:
            return 'text-muted-foreground bg-muted';
    }
};
</script>

<template>
    <Head :title="`Truck - ${truck.truck_number}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="overflow-hidden rounded-lg border bg-card shadow-sm">
                <div class="border-b border-border px-6 py-4">
                    <h1 class="text-2xl font-bold text-foreground">
                        {{ truck.truck_number }}
                    </h1>
                    <p class="text-muted-foreground">{{ truck.year }} {{ truck.make }} {{ truck.model }}</p>
                </div>

                <div class="px-6 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">License Plate</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                {{ truck.license_plate }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Vehicle Details</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                <div>{{ truck.year }} {{ truck.make }} {{ truck.model }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Tank Capacity</dt>
                            <dd class="mt-1 text-sm text-foreground">{{ truck.tank_capacity.toLocaleString() }} gallons</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Hourly Rate</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                <span v-if="truck.hourly_rate"> ${{ truck.hourly_rate }}/hr </span>
                                <span v-else class="text-muted-foreground">Not set</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Status</dt>
                            <dd class="mt-1">
                                <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(truck.status)]">
                                    {{ truck.status.replaceAll('_', ' ').toUpperCase() }}
                                </span>
                            </dd>
                        </div>

                        <div v-if="truck.notes">
                            <dt class="text-sm font-medium text-muted-foreground">Notes</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                {{ truck.notes }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
