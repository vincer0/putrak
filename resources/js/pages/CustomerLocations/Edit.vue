<template>
    <AppLayout title="Edit Customer Location">
        <template #header>
            <h2 class="text-xl leading-tight font-semibold text-foreground">Edit Customer Location</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden border bg-card shadow-sm sm:rounded-lg">
                    <div class="border-b border-border bg-card p-6">
                        <form @submit.prevent="submitForm" class="space-y-6">
                            <!-- Customer Selection -->
                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label for="customer_id" class="mb-2 block text-sm font-medium text-foreground"> Customer * </label>
                                    <select
                                        id="customer_id"
                                        v-model="form.customer_id"
                                        required
                                        class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                    >
                                        <option value="">Select a customer</option>
                                        <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                                            {{ customer.name }} {{ customer.company ? `(${customer.company})` : '' }}
                                        </option>
                                    </select>
                                    <InputError :message="errors.customer_id" />
                                </div>

                                <div>
                                    <label for="location_type" class="mb-2 block text-sm font-medium text-foreground"> Location Type * </label>
                                    <select
                                        id="location_type"
                                        v-model="form.location_type"
                                        required
                                        class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                    >
                                        <option value="">Select location type</option>
                                        <option v-for="(label, value) in locationTypes" :key="value" :value="value">
                                            {{ label }}
                                        </option>
                                    </select>
                                    <InputError :message="errors.location_type" />
                                </div>
                            </div>

                            <!-- Location Details -->
                            <div>
                                <label for="name" class="mb-2 block text-sm font-medium text-foreground"> Location Name * </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    placeholder="e.g., Main Restaurant Kitchen, Residential Septic Tank"
                                    class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                />
                                <InputError :message="errors.name" />
                            </div>

                            <!-- Address Information -->
                            <div class="rounded-lg bg-muted/50 p-4">
                                <h3 class="mb-4 text-lg font-medium text-foreground">Address Information</h3>

                                <div class="space-y-4">
                                    <div>
                                        <label for="address" class="mb-2 block text-sm font-medium text-foreground"> Street Address * </label>
                                        <input
                                            id="address"
                                            v-model="form.address"
                                            type="text"
                                            required
                                            placeholder="123 Main Street"
                                            class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                        />
                                        <InputError :message="errors.address" />
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                                        <div>
                                            <label for="city" class="mb-2 block text-sm font-medium text-foreground"> City * </label>
                                            <input
                                                id="city"
                                                v-model="form.city"
                                                type="text"
                                                required
                                                placeholder="City"
                                                class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                            />
                                            <InputError :message="errors.city" />
                                        </div>

                                        <div>
                                            <label for="state" class="mb-2 block text-sm font-medium text-foreground"> State * </label>
                                            <input
                                                id="state"
                                                v-model="form.state"
                                                type="text"
                                                required
                                                placeholder="CA"
                                                maxlength="2"
                                                class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                            />
                                            <InputError :message="errors.state" />
                                        </div>

                                        <div>
                                            <label for="zip_code" class="mb-2 block text-sm font-medium text-foreground"> ZIP Code * </label>
                                            <input
                                                id="zip_code"
                                                v-model="form.zip_code"
                                                type="text"
                                                required
                                                placeholder="12345"
                                                class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                            />
                                            <InputError :message="errors.zip_code" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- GPS Coordinates -->
                            <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950/30">
                                <h3 class="mb-4 text-lg font-medium text-foreground">
                                    GPS Coordinates
                                    <span class="text-sm font-normal text-muted-foreground">(Optional but recommended)</span>
                                </h3>

                                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                                    <div>
                                        <label for="latitude" class="mb-2 block text-sm font-medium text-foreground"> Latitude </label>
                                        <input
                                            id="latitude"
                                            v-model="form.latitude"
                                            type="number"
                                            step="any"
                                            placeholder="34.0522"
                                            class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                        />
                                        <InputError :message="errors.latitude" />
                                    </div>

                                    <div>
                                        <label for="longitude" class="mb-2 block text-sm font-medium text-foreground"> Longitude </label>
                                        <input
                                            id="longitude"
                                            v-model="form.longitude"
                                            type="number"
                                            step="any"
                                            placeholder="-118.2437"
                                            class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                        />
                                        <InputError :message="errors.longitude" />
                                    </div>
                                </div>

                                <div class="mt-4 flex space-x-4">
                                    <button
                                        type="button"
                                        @click="getCurrentLocation"
                                        :disabled="gettingLocation"
                                        class="inline-flex items-center rounded-md border border-blue-300 bg-background px-3 py-2 text-sm leading-4 font-medium text-blue-700 shadow-sm hover:bg-blue-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:text-blue-400 dark:hover:bg-blue-950/30"
                                    >
                                        <svg
                                            v-if="gettingLocation"
                                            class="mr-2 -ml-1 h-4 w-4 animate-spin text-blue-700 dark:text-blue-400"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                        >
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path
                                                class="opacity-75"
                                                fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                            ></path>
                                        </svg>
                                        <svg v-else class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                        {{ gettingLocation ? 'Getting Location...' : 'Use Current Location' }}
                                    </button>

                                    <button
                                        type="button"
                                        @click="geocodeAddress"
                                        :disabled="geocoding || !canGeocode"
                                        class="inline-flex items-center rounded-md border border-green-300 bg-background px-3 py-2 text-sm leading-4 font-medium text-green-700 shadow-sm hover:bg-green-50 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:text-green-400 dark:hover:bg-green-950/30"
                                    >
                                        <svg
                                            v-if="geocoding"
                                            class="mr-2 -ml-1 h-4 w-4 animate-spin text-green-700 dark:text-green-400"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                        >
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path
                                                class="opacity-75"
                                                fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                            ></path>
                                        </svg>
                                        <svg v-else class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                            ></path>
                                        </svg>
                                        {{ geocoding ? 'Finding Coordinates...' : 'Find from Address' }}
                                    </button>
                                </div>

                                <p class="mt-2 text-sm text-muted-foreground">
                                    GPS coordinates help drivers find locations efficiently and improve route planning.
                                </p>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label for="notes" class="mb-2 block text-sm font-medium text-foreground"> Service Notes </label>
                                <textarea
                                    id="notes"
                                    v-model="form.notes"
                                    rows="3"
                                    placeholder="Special instructions, access information, service history notes..."
                                    class="block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                ></textarea>
                                <InputError :message="errors.notes" />
                                <p class="mt-1 text-sm text-muted-foreground">Add any relevant information for service technicians</p>
                            </div>

                            <!-- Status -->
                            <div class="flex items-center">
                                <input
                                    id="is_active"
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-input text-blue-600 focus:ring-blue-500"
                                />
                                <label for="is_active" class="ml-2 block text-sm text-foreground">
                                    Location is active and available for scheduling
                                </label>
                            </div>

                            <!-- Form Actions -->
                            <div class="flex items-center justify-end space-x-4 border-t border-border pt-6">
                                <Link
                                    :href="route('customer-locations.index')"
                                    class="inline-flex items-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="processing"
                                    class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                                >
                                    <svg v-if="processing" class="mr-2 -ml-1 h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path
                                            class="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                        ></path>
                                    </svg>
                                    {{ processing ? 'Updating...' : 'Update Location' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Customer {
    id: number;
    name: string;
    company?: string;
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
}

interface Props {
    location: CustomerLocation;
    customers: Customer[];
    locationTypes: Record<string, string>;
}

const props = defineProps<Props>();

const form = useForm({
    customer_id: props.location.customer_id,
    name: props.location.name,
    location_type: props.location.location_type,
    address: props.location.address,
    city: props.location.city,
    state: props.location.state,
    zip_code: props.location.zip_code,
    latitude: props.location.latitude,
    longitude: props.location.longitude,
    notes: props.location.notes || '',
    is_active: props.location.is_active,
});

const processing = ref(false);
const gettingLocation = ref(false);
const geocoding = ref(false);

// Make errors accessible
const errors = computed(() => form.errors);

const canGeocode = computed(() => {
    return form.address && form.city && form.state;
});

const submitForm = () => {
    processing.value = true;
    form.put(route('customer-locations.update', props.location.id), {
        onFinish: () => {
            processing.value = false;
        },
    });
};

const getCurrentLocation = () => {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by this browser.');
        return;
    }

    gettingLocation.value = true;

    navigator.geolocation.getCurrentPosition(
        (position) => {
            form.latitude = Number(position.coords.latitude.toFixed(6));
            form.longitude = Number(position.coords.longitude.toFixed(6));
            gettingLocation.value = false;
        },
        (error) => {
            console.error('Error getting location:', error);
            alert('Unable to get your current location. Please enter coordinates manually.');
            gettingLocation.value = false;
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 300000, // 5 minutes
        },
    );
};

const geocodeAddress = async () => {
    if (!canGeocode.value) return;

    geocoding.value = true;

    try {
        const address = `${form.address}, ${form.city}, ${form.state} ${form.zip_code}`;

        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&limit=1`);
        const data = await response.json();

        if (data.length > 0) {
            form.latitude = Number(parseFloat(data[0].lat).toFixed(6));
            form.longitude = Number(parseFloat(data[0].lon).toFixed(6));
        } else {
            alert('Address not found. Please check the address or enter coordinates manually.');
        }
    } catch (error) {
        console.error('Geocoding error:', error);
        alert('Unable to find coordinates for this address. Please enter them manually.');
    } finally {
        geocoding.value = false;
    }
};
</script>
