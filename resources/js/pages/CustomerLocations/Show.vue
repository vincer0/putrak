<template>
    <AppLayout title="Customer Location Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl leading-tight font-semibold text-foreground">
                    {{ location.name }}
                </h2>
                <div class="flex space-x-2">
                    <Link
                        :href="route('customer-locations.edit', location.id)"
                        class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        Edit Location
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <!-- Location Overview -->
                <div class="overflow-hidden border bg-card shadow-sm sm:rounded-lg">
                    <div class="border-b border-border bg-card p-6">
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                            <!-- Location Details -->
                            <div class="lg:col-span-2">
                                <h3 class="mb-4 text-lg font-medium text-foreground">Location Information</h3>

                                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <dt class="text-sm font-medium text-muted-foreground">Customer</dt>
                                        <dd class="mt-1 text-sm text-foreground">
                                            <Link
                                                :href="route('customers.show', location.customer.id)"
                                                class="font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                            >
                                                {{ location.customer.name }}
                                            </Link>
                                            <div v-if="location.customer.company" class="text-muted-foreground">
                                                {{ location.customer.company }}
                                            </div>
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-muted-foreground">Location Type</dt>
                                        <dd class="mt-1">
                                            <LocationTypeBadge :type="location.location_type" />
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-muted-foreground">Status</dt>
                                        <dd class="mt-1">
                                            <StatusBadge :status="location.is_active ? 'active' : 'inactive'" />
                                        </dd>
                                    </div>

                                    <div>
                                        <dt class="text-sm font-medium text-muted-foreground">Address</dt>
                                        <dd class="mt-1 text-sm text-foreground">
                                            <div>{{ location.address }}</div>
                                            <div>{{ location.city }}, {{ location.state }} {{ location.zip_code }}</div>
                                        </dd>
                                    </div>

                                    <div v-if="location.latitude && location.longitude" class="sm:col-span-2">
                                        <dt class="text-sm font-medium text-muted-foreground">GPS Coordinates</dt>
                                        <dd class="mt-1 flex items-center space-x-4 text-sm text-foreground">
                                            <span>{{ Number(location.latitude).toFixed(6) }}, {{ Number(location.longitude).toFixed(6) }}</span>
                                            <button
                                                @click="openInMaps"
                                                class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                            >
                                                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                                    ></path>
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                                    ></path>
                                                </svg>
                                                View in Maps
                                            </button>
                                            <button
                                                @click="getDirections"
                                                class="inline-flex items-center text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300"
                                            >
                                                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"
                                                    ></path>
                                                </svg>
                                                Get Directions
                                            </button>
                                        </dd>
                                    </div>

                                    <div v-if="location.notes" class="sm:col-span-2">
                                        <dt class="text-sm font-medium text-muted-foreground">Service Notes</dt>
                                        <dd class="mt-1 text-sm text-foreground">
                                            {{ location.notes }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            <!-- Quick Actions -->
                            <div>
                                <h3 class="mb-4 text-lg font-medium text-foreground">Quick Actions</h3>
                                <div class="space-y-3">
                                    <Link
                                        :href="route('jobs.create', { customer_id: location.customer_id, customer_location_id: location.id })"
                                        class="inline-flex w-full items-center justify-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-green-700 focus:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none active:bg-green-900"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Schedule Service
                                    </Link>

                                    <Link
                                        :href="route('customer-locations.edit', location.id)"
                                        class="inline-flex w-full items-center justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none active:bg-blue-900"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                            ></path>
                                        </svg>
                                        Edit Location
                                    </Link>

                                    <button
                                        v-if="location.latitude && location.longitude"
                                        @click="openInMaps"
                                        class="inline-flex w-full items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                            ></path>
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                            ></path>
                                        </svg>
                                        View on Map
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service History -->
                <div class="overflow-hidden border bg-card shadow-sm sm:rounded-lg">
                    <div class="border-b border-border bg-card p-6">
                        <div class="mb-6 flex items-center justify-between">
                            <h3 class="text-lg font-medium text-foreground">Service History</h3>
                            <Link
                                :href="route('jobs.create', { customer_id: location.customer_id, customer_location_id: location.id })"
                                class="inline-flex items-center rounded-md border border-transparent bg-green-600 px-3 py-2 text-sm leading-4 font-medium text-white hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none"
                            >
                                New Service Job
                            </Link>
                        </div>

                        <div v-if="location.service_jobs && location.service_jobs.length > 0" class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-border">
                                <thead class="bg-muted/50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Job #</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Service Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Service Type
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Truck & Driver
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border bg-card">
                                    <tr v-for="job in location.service_jobs" :key="job.id" class="hover:bg-muted/50">
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap text-blue-600 dark:text-blue-400">
                                            <Link :href="route('jobs.show', job.id)" class="hover:text-blue-800 dark:hover:text-blue-300">
                                                {{ job.job_number }}
                                            </Link>
                                        </td>
                                        <td class="px-6 py-4 text-sm whitespace-nowrap text-foreground">
                                            {{ formatDate(job.scheduled_date) }}
                                        </td>
                                        <td class="px-6 py-4 text-sm whitespace-nowrap text-foreground">
                                            {{ job.service_type?.name || 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm whitespace-nowrap text-foreground">
                                            <div>{{ job.truck?.truck_number || 'N/A' }}</div>
                                            <div class="text-muted-foreground">{{ job.driver?.name || 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <StatusBadge :status="job.status" variant="small" />
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                            <Link
                                                :href="route('jobs.show', job.id)"
                                                class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                                            >
                                                View
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else class="py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                ></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-foreground">No service history</h3>
                            <p class="mt-1 text-sm text-muted-foreground">Get started by scheduling the first service job for this location.</p>
                            <div class="mt-6">
                                <Link
                                    :href="route('jobs.create', { customer_id: location.customer_id, customer_location_id: location.id })"
                                    class="inline-flex items-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none"
                                >
                                    Schedule First Service
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import LocationTypeBadge from '@/components/LocationTypeBadge.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

interface Customer {
    id: number;
    name: string;
    company?: string;
}

interface ServiceJob {
    id: number;
    job_number: string;
    scheduled_date: string;
    status: string;
    service_type?: {
        name: string;
    };
    truck?: {
        truck_number: string;
    };
    driver?: {
        name: string;
    };
}

interface CustomerLocation {
    id: number;
    customer_id: number;
    name: string;
    location_type: string;
    address: string;
    city: string;
    state: string;
    zip_code: string;
    latitude?: number;
    longitude?: number;
    notes?: string;
    is_active: boolean;
    customer: Customer;
    service_jobs?: ServiceJob[];
}

interface Props {
    location: CustomerLocation;
}

const props = defineProps<Props>();

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const openInMaps = () => {
    if (props.location.latitude && props.location.longitude) {
        const url = `https://www.google.com/maps?q=${props.location.latitude},${props.location.longitude}`;
        window.open(url, '_blank');
    }
};

const getDirections = () => {
    if (props.location.latitude && props.location.longitude) {
        const url = `https://www.google.com/maps/dir/?api=1&destination=${props.location.latitude},${props.location.longitude}`;
        window.open(url, '_blank');
    }
};
</script>
