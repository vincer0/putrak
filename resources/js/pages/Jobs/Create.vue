<script setup lang="ts">
import LocationTypeBadge from '@/components/LocationTypeBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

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
}

interface Truck {
    id: number;
    truck_number: string;
    make: string;
    model: string;
}

interface Driver {
    id: number;
    name: string;
}

interface ServiceType {
    id: number;
    name: string;
}

interface Props {
    customers: Customer[];
    trucks: Truck[];
    drivers: Driver[];
    serviceTypes: ServiceType[];
    customer_id?: number;
    customer_location_id?: number;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Jobs', href: '/jobs' },
    { title: 'Schedule Job', href: '/jobs/create' },
];

const form = useForm({
    customer_id: props.customer_id?.toString() || '',
    customer_location_id: props.customer_location_id?.toString() || '',
    truck_id: '',
    driver_id: '',
    service_type_id: '',
    scheduled_date: '',
    scheduled_time: '',
    job_address: '',
    job_city: '',
    job_state: '',
    job_zip: '',
    job_description: '',
    notes: '',
});

const customerLocations = ref<CustomerLocation[]>([]);
const loadingLocations = ref(false);
const useCustomerLocation = ref(!!props.customer_location_id);

// Watch for customer changes to fetch their locations
watch(
    () => form.customer_id,
    async (newCustomerId) => {
        if (newCustomerId) {
            await fetchCustomerLocations(newCustomerId);

            // If we have a pre-selected location, use it
            if (props.customer_location_id && customerLocations.value.find((loc) => loc.id === props.customer_location_id)) {
                form.customer_location_id = props.customer_location_id.toString();
                useCustomerLocation.value = true;
                populateAddressFromLocation();
            }
        } else {
            customerLocations.value = [];
            form.customer_location_id = '';
        }
    },
    { immediate: true },
);

// Watch for location selection changes
watch(
    () => form.customer_location_id,
    () => {
        if (form.customer_location_id && useCustomerLocation.value) {
            populateAddressFromLocation();
        }
    },
);

// Watch for useCustomerLocation toggle
watch(useCustomerLocation, (value) => {
    if (value && form.customer_location_id) {
        populateAddressFromLocation();
    } else if (!value) {
        // Clear address fields when switching to manual entry
        form.job_address = '';
        form.job_city = '';
        form.job_state = '';
        form.job_zip = '';
    }
});

const selectedLocation = computed(() => {
    if (!form.customer_location_id) return null;
    return customerLocations.value.find((loc) => loc.id === parseInt(form.customer_location_id));
});

const hasSelectedLocation = computed(() => {
    return useCustomerLocation.value && selectedLocation.value !== null && selectedLocation.value !== undefined;
});

const fetchCustomerLocations = async (customerId: string) => {
    loadingLocations.value = true;
    try {
        const response = await fetch(`/api/customers/${customerId}/locations`);
        if (response.ok) {
            customerLocations.value = await response.json();
        }
    } catch (error) {
        console.error('Failed to fetch customer locations:', error);
    } finally {
        loadingLocations.value = false;
    }
};

const populateAddressFromLocation = () => {
    const location = selectedLocation.value;
    if (location && useCustomerLocation.value) {
        form.job_address = location.address;
        form.job_city = location.city;
        form.job_state = location.state;
        form.job_zip = location.zip_code;
    }
};

const submit = () => {
    form.post('/jobs');
};
</script>

<template>
    <Head title="Schedule Job" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="max-w-2xl">
                <h1 class="mb-6 text-2xl font-bold text-gray-900">Schedule New Job</h1>

                <form @submit.prevent="submit" class="rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-lg font-medium text-gray-900">Job Information</h2>
                    </div>

                    <div class="space-y-6 px-6 py-4">
                        <!-- Customer Selection -->
                        <div>
                            <label for="customer_id" class="mb-1 block text-sm font-medium text-gray-700"> Customer * </label>
                            <select
                                id="customer_id"
                                v-model="form.customer_id"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.customer_id }"
                            >
                                <option value="">Select a customer</option>
                                <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                                    {{ customer.company || customer.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.customer_id" class="mt-1 text-sm text-red-600">{{ form.errors.customer_id }}</p>
                        </div>

                        <!-- Customer Location Selection -->
                        <div v-if="form.customer_id" class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <h3 class="text-md font-medium text-gray-900">Service Location</h3>
                                <div class="flex items-center space-x-2">
                                    <input
                                        id="use_customer_location"
                                        v-model="useCustomerLocation"
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    <label for="use_customer_location" class="text-sm text-gray-700"> Use saved customer location </label>
                                </div>
                            </div>

                            <div v-if="useCustomerLocation" class="rounded-lg bg-blue-50 p-4">
                                <div v-if="loadingLocations" class="text-sm text-gray-600">Loading customer locations...</div>
                                <div v-else-if="customerLocations.length === 0" class="text-sm text-gray-600">
                                    No saved locations found for this customer.
                                    <button type="button" @click="useCustomerLocation = false" class="ml-2 text-blue-600 hover:text-blue-800">
                                        Enter address manually
                                    </button>
                                </div>
                                <div v-else>
                                    <label for="customer_location_id" class="mb-2 block text-sm font-medium text-gray-700"> Select Location * </label>
                                    <select
                                        id="customer_location_id"
                                        v-model="form.customer_location_id"
                                        required
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                        :class="{ 'border-red-500': form.errors.customer_location_id }"
                                    >
                                        <option value="">Select a location</option>
                                        <option v-for="location in customerLocations" :key="location.id" :value="location.id">
                                            {{ location.name }} ({{ location.address }})
                                        </option>
                                    </select>
                                    <p v-if="form.errors.customer_location_id" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.customer_location_id }}
                                    </p>

                                    <!-- Selected Location Details -->
                                    <div v-if="selectedLocation" class="mt-3 rounded border bg-white p-3">
                                        <div class="mb-2 flex items-center justify-between">
                                            <h4 class="font-medium text-gray-900">{{ selectedLocation.name }}</h4>
                                            <LocationTypeBadge :type="selectedLocation.location_type" variant="small" />
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <div>{{ selectedLocation.address }}</div>
                                            <div>{{ selectedLocation.city }}, {{ selectedLocation.state }} {{ selectedLocation.zip_code }}</div>
                                            <div v-if="selectedLocation.latitude && selectedLocation.longitude" class="mt-1 flex items-center">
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
                                                GPS: {{ Number(selectedLocation.latitude).toFixed(6) }},
                                                {{ Number(selectedLocation.longitude).toFixed(6) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Service Type -->
                        <div>
                            <label for="service_type_id" class="mb-1 block text-sm font-medium text-gray-700"> Service Type * </label>
                            <select
                                id="service_type_id"
                                v-model="form.service_type_id"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.service_type_id }"
                            >
                                <option value="">Select a service type</option>
                                <option v-for="serviceType in serviceTypes" :key="serviceType.id" :value="serviceType.id">
                                    {{ serviceType.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.service_type_id" class="mt-1 text-sm text-red-600">{{ form.errors.service_type_id }}</p>
                        </div>

                        <!-- Truck and Driver Assignment -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="truck_id" class="mb-1 block text-sm font-medium text-gray-700"> Truck * </label>
                                <select
                                    id="truck_id"
                                    v-model="form.truck_id"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.truck_id }"
                                >
                                    <option value="">Select a truck</option>
                                    <option v-for="truck in trucks" :key="truck.id" :value="truck.id">
                                        {{ truck.truck_number }} - {{ truck.make }} {{ truck.model }}
                                    </option>
                                </select>
                                <p v-if="form.errors.truck_id" class="mt-1 text-sm text-red-600">{{ form.errors.truck_id }}</p>
                            </div>

                            <div>
                                <label for="driver_id" class="mb-1 block text-sm font-medium text-gray-700"> Driver * </label>
                                <select
                                    id="driver_id"
                                    v-model="form.driver_id"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.driver_id }"
                                >
                                    <option value="">Select a driver</option>
                                    <option v-for="driver in drivers" :key="driver.id" :value="driver.id">
                                        {{ driver.name }}
                                    </option>
                                </select>
                                <p v-if="form.errors.driver_id" class="mt-1 text-sm text-red-600">{{ form.errors.driver_id }}</p>
                            </div>
                        </div>

                        <!-- Schedule -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="scheduled_date" class="mb-1 block text-sm font-medium text-gray-700"> Scheduled Date * </label>
                                <input
                                    id="scheduled_date"
                                    v-model="form.scheduled_date"
                                    type="date"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.scheduled_date }"
                                />
                                <p v-if="form.errors.scheduled_date" class="mt-1 text-sm text-red-600">{{ form.errors.scheduled_date }}</p>
                            </div>

                            <div>
                                <label for="scheduled_time" class="mb-1 block text-sm font-medium text-gray-700"> Scheduled Time * </label>
                                <input
                                    id="scheduled_time"
                                    v-model="form.scheduled_time"
                                    type="time"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.scheduled_time }"
                                />
                                <p v-if="form.errors.scheduled_time" class="mt-1 text-sm text-red-600">{{ form.errors.scheduled_time }}</p>
                            </div>
                        </div>

                        <!-- Job Location (Manual Entry) -->
                        <div v-if="!hasSelectedLocation">
                            <div class="mb-3 flex items-center justify-between">
                                <h3 class="text-md font-medium text-gray-900">Job Location</h3>
                                <span v-if="!form.customer_id" class="text-sm text-gray-500"> Select a customer first to use saved locations </span>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label for="job_address" class="mb-1 block text-sm font-medium text-gray-700"> Street Address * </label>
                                    <input
                                        id="job_address"
                                        v-model="form.job_address"
                                        type="text"
                                        required
                                        :disabled="hasSelectedLocation"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100"
                                        :class="{ 'border-red-500': form.errors.job_address }"
                                    />
                                    <p v-if="form.errors.job_address" class="mt-1 text-sm text-red-600">{{ form.errors.job_address }}</p>
                                </div>

                                <div class="grid grid-cols-6 gap-4">
                                    <div class="col-span-3">
                                        <label for="job_city" class="mb-1 block text-sm font-medium text-gray-700"> City * </label>
                                        <input
                                            id="job_city"
                                            v-model="form.job_city"
                                            type="text"
                                            required
                                            :disabled="hasSelectedLocation"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100"
                                            :class="{ 'border-red-500': form.errors.job_city }"
                                        />
                                        <p v-if="form.errors.job_city" class="mt-1 text-sm text-red-600">{{ form.errors.job_city }}</p>
                                    </div>

                                    <div class="col-span-2">
                                        <label for="job_state" class="mb-1 block text-sm font-medium text-gray-700"> State * </label>
                                        <input
                                            id="job_state"
                                            v-model="form.job_state"
                                            type="text"
                                            required
                                            maxlength="2"
                                            :disabled="hasSelectedLocation"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100"
                                            :class="{ 'border-red-500': form.errors.job_state }"
                                        />
                                        <p v-if="form.errors.job_state" class="mt-1 text-sm text-red-600">{{ form.errors.job_state }}</p>
                                    </div>

                                    <div class="col-span-1">
                                        <label for="job_zip" class="mb-1 block text-sm font-medium text-gray-700"> ZIP * </label>
                                        <input
                                            id="job_zip"
                                            v-model="form.job_zip"
                                            type="text"
                                            required
                                            :disabled="hasSelectedLocation"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100"
                                            :class="{ 'border-red-500': form.errors.job_zip }"
                                        />
                                        <p v-if="form.errors.job_zip" class="mt-1 text-sm text-red-600">{{ form.errors.job_zip }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div>
                            <label for="job_description" class="mb-1 block text-sm font-medium text-gray-700"> Job Description * </label>
                            <textarea
                                id="job_description"
                                v-model="form.job_description"
                                rows="4"
                                required
                                placeholder="Describe the work to be performed..."
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.job_description }"
                            ></textarea>
                            <p v-if="form.errors.job_description" class="mt-1 text-sm text-red-600">{{ form.errors.job_description }}</p>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="mb-1 block text-sm font-medium text-gray-700"> Additional Notes </label>
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="3"
                                placeholder="Any additional notes or special instructions..."
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.notes }"
                            ></textarea>
                            <p v-if="form.errors.notes" class="mt-1 text-sm text-red-600">{{ form.errors.notes }}</p>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 border-t border-gray-200 px-6 py-4">
                        <button
                            type="button"
                            @click="$inertia.visit('/jobs')"
                            class="rounded-lg bg-gray-100 px-4 py-2 font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Scheduling...' : 'Schedule Job' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
