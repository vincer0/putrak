<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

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
    trucks: {
        data: Truck[];
        links: any[];
        meta: any;
    };
}

const props = defineProps<Props>();

console.log('Trucks data:', props.trucks.data);

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Trucks', href: '/trucks' },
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
    <Head title="Trucks" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Trucks</h1>
                <Link href="/trucks/create" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"> Add New Truck </Link>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Truck Details</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Specifications</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Rate</th>
                                <th class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="truck in trucks.data" :key="truck.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ truck.truck_number }}
                                        </div>
                                        <div class="text-sm text-gray-500">License: {{ truck.license_plate }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm text-gray-900">{{ truck.year }} {{ truck.make }} {{ truck.model }}</div>
                                        <div class="text-sm text-gray-500">{{ truck.tank_capacity.toLocaleString() }} gal capacity</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(truck.status)]">
                                        {{ truck.status.replaceAll('_', ' ').toUpperCase() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                    <span v-if="truck.hourly_rate"> ${{ truck.hourly_rate }}/hr </span>
                                    <span v-else class="text-gray-400">Not set</span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <Link :href="`/trucks/${truck.id}`" class="text-blue-600 hover:text-blue-900"> View </Link>
                                        <Link :href="`/trucks/${truck.id}/edit`" class="text-indigo-600 hover:text-indigo-900"> Edit </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="trucks.data.length === 0" class="py-12 text-center">
                    <div class="text-gray-500">
                        <p class="text-lg font-medium">No trucks found</p>
                        <p class="mt-1">Get started by adding your first truck.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
