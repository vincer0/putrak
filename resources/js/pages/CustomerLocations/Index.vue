<template>
    <AppLayout title="Customer Locations">
        <template #header>
            <h2 class="text-xl leading-tight font-semibold text-foreground">Customer Locations</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden border bg-card shadow-sm sm:rounded-lg">
                    <div class="border-b border-border bg-card p-6">
                        <!-- Header with Add Button -->
                        <div class="mb-6 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-foreground">Manage Customer Service Locations</h3>
                                <p class="mt-1 text-sm text-muted-foreground">
                                    View and manage all customer service locations. Each customer can have multiple venues for different services.
                                </p>
                            </div>
                            <Link
                                :href="route('customer-locations.create')"
                                class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                            >
                                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Location
                            </Link>
                        </div>

                        <!-- Filters -->
                        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="block text-sm font-medium text-foreground">Location Type</label>
                                <select
                                    v-model="filters.locationType"
                                    @change="applyFilters"
                                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                >
                                    <option value="">All Types</option>
                                    <option value="septic_tank">Septic Tank</option>
                                    <option value="grease_trap">Grease Trap</option>
                                    <option value="porta_potty">Porta Potty</option>
                                    <option value="industrial">Industrial</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-foreground">Status</label>
                                <select
                                    v-model="filters.status"
                                    @change="applyFilters"
                                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                >
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-foreground">Search</label>
                                <input
                                    v-model="filters.search"
                                    @input="debounceSearch"
                                    type="text"
                                    placeholder="Search locations..."
                                    class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                />
                            </div>
                        </div>

                        <!-- Locations Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-border">
                                <thead class="bg-muted/50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Customer & Location
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Address
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            GPS Coordinates
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border bg-card">
                                    <tr v-for="location in filteredLocations" :key="location.id" class="hover:bg-muted/50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-foreground">
                                                    {{ location.customer.name }}
                                                </div>
                                                <div class="text-sm text-muted-foreground">
                                                    {{ location.name }}
                                                </div>
                                                <div v-if="location.customer.company" class="text-xs text-muted-foreground">
                                                    {{ location.customer.company }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <LocationTypeBadge :type="location.location_type" />
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-foreground">
                                                {{ location.address }}
                                            </div>
                                            <div class="text-sm text-muted-foreground">
                                                {{ location.city }}, {{ location.state }} {{ location.zip_code }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm whitespace-nowrap text-muted-foreground">
                                            <div v-if="location.latitude && location.longitude" class="space-y-1">
                                                <div>{{ Number(location.latitude).toFixed(6) }}</div>
                                                <div>{{ Number(location.longitude).toFixed(6) }}</div>
                                                <button
                                                    @click="openInMaps(location)"
                                                    class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                                >
                                                    View in Maps
                                                </button>
                                            </div>
                                            <div v-else class="text-muted-foreground">No coordinates</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <StatusBadge :status="location.is_active ? 'active' : 'inactive'" />
                                        </td>
                                        <td class="space-x-2 px-6 py-4 text-sm font-medium whitespace-nowrap">
                                            <Link
                                                :href="route('customer-locations.show', location.id)"
                                                class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                                            >
                                                View
                                            </Link>
                                            <Link
                                                :href="route('customer-locations.edit', location.id)"
                                                class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                            >
                                                Edit
                                            </Link>
                                            <button
                                                @click="deleteLocation(location)"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div v-if="locations.links" class="mt-6">
                            <Pagination :links="locations.links" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import LocationTypeBadge from '@/components/LocationTypeBadge.vue';
import Pagination from '@/components/Pagination.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Customer {
    id: number;
    name: string;
    company?: string;
}

interface CustomerLocation {
    id: number;
    name: string;
    location_type: string;
    address: string;
    city: string;
    state: string;
    zip_code: string;
    latitude?: number;
    longitude?: number;
    is_active: boolean;
    customer: Customer;
}

interface LocationsData {
    data: CustomerLocation[];
    links: any[];
}

const props = defineProps<{
    locations: LocationsData;
}>();

const filters = ref({
    locationType: '',
    status: '',
    search: '',
});

let searchTimeout: ReturnType<typeof setTimeout>;

const filteredLocations = computed(() => {
    let filtered = [...(props.locations?.data || [])];

    if (filters.value.locationType) {
        filtered = filtered.filter((location) => location.location_type === filters.value.locationType);
    }

    if (filters.value.status) {
        const isActive = filters.value.status === 'active';
        filtered = filtered.filter((location) => location.is_active === isActive);
    }

    if (filters.value.search) {
        const search = filters.value.search.toLowerCase();
        filtered = filtered.filter(
            (location) =>
                location.name.toLowerCase().includes(search) ||
                location.customer.name.toLowerCase().includes(search) ||
                location.address.toLowerCase().includes(search) ||
                location.city.toLowerCase().includes(search),
        );
    }

    return filtered;
});

const applyFilters = () => {
    router.get(route('customer-locations.index'), filters.value, {
        preserveState: true,
        replace: true,
    });
};

const debounceSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
};

const openInMaps = (location: CustomerLocation) => {
    if (location.latitude && location.longitude) {
        const url = `https://www.google.com/maps?q=${location.latitude},${location.longitude}`;
        window.open(url, '_blank');
    }
};

const deleteLocation = (location: CustomerLocation) => {
    if (confirm(`Are you sure you want to delete "${location.name}"?`)) {
        router.delete(route('customer-locations.destroy', location.id));
    }
};
</script>
