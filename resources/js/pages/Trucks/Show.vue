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
            return 'text-green-600 bg-green-100';
        case 'maintenance':
            return 'text-yellow-600 bg-yellow-100';
        case 'out_of_service':
            return 'text-red-600 bg-red-100';
        default:
            return 'text-gray-600 bg-gray-100';
    }
};
</script>

<template>
    <Head :title="`Truck - ${truck.truck_number}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ truck.truck_number }}
                    </h1>
                    <p class="text-gray-600">{{ truck.year }} {{ truck.make }} {{ truck.model }}</p>
                </div>

                <div class="px-6 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">License Plate</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ truck.license_plate }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Vehicle Details</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div>{{ truck.year }} {{ truck.make }} {{ truck.model }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tank Capacity</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ truck.tank_capacity.toLocaleString() }} gallons</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Hourly Rate</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span v-if="truck.hourly_rate"> ${{ truck.hourly_rate }}/hr </span>
                                <span v-else class="text-gray-400">Not set</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(truck.status)]">
                                    {{ truck.status.replaceAll('_', ' ').toUpperCase() }}
                                </span>
                            </dd>
                        </div>

                        <div v-if="truck.notes">
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ truck.notes }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
