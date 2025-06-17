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

interface Job {
    id: number;
    job_number: string;
    customer_id: number;
    truck_id: number;
    driver_id: number;
    service_type_id: number;
    scheduled_date: string;
    scheduled_time: string;
    job_address: string;
    job_city: string;
    job_state: string;
    job_zip: string;
    job_description: string;
    status: string;
    gallons_pumped?: number;
    hours_worked?: number;
    total_amount?: number;
    notes?: string;
}

interface Props {
    job: Job;
    customers: Customer[];
    trucks: Truck[];
    drivers: Driver[];
    serviceTypes: ServiceType[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Jobs', href: '/jobs' },
    { title: props.job.job_number, href: `/jobs/${props.job.id}` },
    { title: 'Edit', href: `/jobs/${props.job.id}/edit` },
];

const form = useForm({
    customer_id: props.job.customer_id,
    truck_id: props.job.truck_id,
    driver_id: props.job.driver_id,
    service_type_id: props.job.service_type_id,
    scheduled_date: props.job.scheduled_date,
    scheduled_time: props.job.scheduled_time,
    job_address: props.job.job_address,
    job_city: props.job.job_city,
    job_state: props.job.job_state,
    job_zip: props.job.job_zip,
    job_description: props.job.job_description,
    status: props.job.status,
    gallons_pumped: props.job.gallons_pumped || 0,
    hours_worked: props.job.hours_worked || 0,
    total_amount: props.job.total_amount || 0,
    notes: props.job.notes || '',
});

const statusOptions = [
    { value: 'scheduled', label: 'Scheduled' },
    { value: 'in_progress', label: 'In Progress' },
    { value: 'completed', label: 'Completed' },
    { value: 'cancelled', label: 'Cancelled' },
];

const submit = () => {
    form.put(`/jobs/${props.job.id}`);
};
</script>

<template>
    <Head :title="`Edit Job - ${job.job_number}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="max-w-2xl">
                <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Job</h1>

                <form @submit.prevent="submit" class="rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-lg font-medium text-gray-900">Job Information</h2>
                    </div>

                    <div class="space-y-6 px-6 py-4">
                        <!-- Status -->
                        <div>
                            <label for="status" class="mb-1 block text-sm font-medium text-gray-700"> Status * </label>
                            <select
                                id="status"
                                v-model="form.status"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.status }"
                            >
                                <option v-for="option in statusOptions" :key="option.value" :value="option.value">
                                    {{ option.label }}
                                </option>
                            </select>
                            <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
                        </div>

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
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.job_description }"
                            ></textarea>
                            <p v-if="form.errors.job_description" class="mt-1 text-sm text-red-600">{{ form.errors.job_description }}</p>
                        </div>

                        <!-- Work Summary (for completed jobs) -->
                        <div v-if="form.status === 'completed' || form.status === 'in_progress'">
                            <h3 class="text-md mb-3 font-medium text-gray-900">Work Summary</h3>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div>
                                    <label for="gallons_pumped" class="mb-1 block text-sm font-medium text-gray-700"> Gallons Pumped </label>
                                    <input
                                        id="gallons_pumped"
                                        v-model="form.gallons_pumped"
                                        type="number"
                                        min="0"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                        :class="{ 'border-red-500': form.errors.gallons_pumped }"
                                    />
                                    <p v-if="form.errors.gallons_pumped" class="mt-1 text-sm text-red-600">{{ form.errors.gallons_pumped }}</p>
                                </div>

                                <div>
                                    <label for="hours_worked" class="mb-1 block text-sm font-medium text-gray-700"> Hours Worked </label>
                                    <input
                                        id="hours_worked"
                                        v-model="form.hours_worked"
                                        type="number"
                                        step="0.25"
                                        min="0"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                        :class="{ 'border-red-500': form.errors.hours_worked }"
                                    />
                                    <p v-if="form.errors.hours_worked" class="mt-1 text-sm text-red-600">{{ form.errors.hours_worked }}</p>
                                </div>

                                <div>
                                    <label for="total_amount" class="mb-1 block text-sm font-medium text-gray-700"> Total Amount </label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <span class="text-gray-500 sm:text-sm">$</span>
                                        </div>
                                        <input
                                            id="total_amount"
                                            v-model="form.total_amount"
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            class="w-full rounded-lg border border-gray-300 py-2 pr-3 pl-8 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.total_amount }"
                                        />
                                    </div>
                                    <p v-if="form.errors.total_amount" class="mt-1 text-sm text-red-600">{{ form.errors.total_amount }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="mb-1 block text-sm font-medium text-gray-700"> Additional Notes </label>
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="3"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.notes }"
                            ></textarea>
                            <p v-if="form.errors.notes" class="mt-1 text-sm text-red-600">{{ form.errors.notes }}</p>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 border-t border-gray-200 px-6 py-4">
                        <button
                            type="button"
                            @click="$inertia.visit(`/jobs/${job.id}`)"
                            class="rounded-lg bg-gray-100 px-4 py-2 font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Updating...' : 'Update Job' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
