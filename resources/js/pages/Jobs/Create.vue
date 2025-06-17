<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

interface Customer {
    id: number;
    name: string;
    company?: string;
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
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Jobs', href: '/jobs' },
    { title: 'Schedule Job', href: '/jobs/create' },
];

const form = useForm({
    customer_id: '',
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

                        <!-- Job Location -->
                        <div>
                            <h3 class="text-md mb-3 font-medium text-gray-900">Job Location</h3>
                            <div class="space-y-4">
                                <div>
                                    <label for="job_address" class="mb-1 block text-sm font-medium text-gray-700"> Street Address * </label>
                                    <input
                                        id="job_address"
                                        v-model="form.job_address"
                                        type="text"
                                        required
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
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
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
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
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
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
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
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
