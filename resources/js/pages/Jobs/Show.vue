<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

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
    customer: Customer;
    truck: Truck;
    driver: Driver;
    service_type: ServiceType;
    scheduled_date: string;
    scheduled_time: string;
    job_address: string;
    job_city: string;
    job_state: string;
    job_zip: string;
    job_description: string;
    status: string;
    started_at?: string;
    completed_at?: string;
    gallons_pumped?: number;
    hours_worked?: number;
    total_amount?: number;
    notes?: string;
}

interface Props {
    job: Job;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Jobs',
        href: '/jobs',
    },
    {
        title: props.job.job_number,
        href: `/jobs/${props.job.id}`,
    },
];

const getStatusColor = (status: string) => {
    switch (status) {
        case 'scheduled':
            return 'text-blue-600 bg-blue-100';
        case 'in_progress':
            return 'text-yellow-600 bg-yellow-100';
        case 'completed':
            return 'text-green-600 bg-green-100';
        case 'cancelled':
            return 'text-red-600 bg-red-100';
        default:
            return 'text-gray-600 bg-gray-100';
    }
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatDateTime = (dateTimeString: string) => {
    return new Date(dateTimeString).toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head :title="`Job - ${job.job_number}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ job.job_number }}
                            </h1>
                            <p class="text-gray-600">{{ job.service_type.name }}</p>
                        </div>
                        <span :class="['rounded-full px-3 py-1 text-sm font-medium', getStatusColor(job.status)]">
                            {{ job.status.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase()) }}
                        </span>
                    </div>
                </div>

                <div class="px-6 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Customer</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div class="font-medium">{{ job.customer.company || job.customer.name }}</div>
                                <div v-if="job.customer.company" class="text-gray-600">{{ job.customer.name }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Scheduled Date & Time</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div>{{ formatDate(job.scheduled_date) }}</div>
                                <div class="text-gray-600">{{ job.scheduled_time }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Truck</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ job.truck.truck_number }} - {{ job.truck.make }} {{ job.truck.model }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Driver</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ job.driver.name }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Job Location</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div>{{ job.job_address }}</div>
                                <div>{{ job.job_city }}, {{ job.job_state }} {{ job.job_zip }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Service Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ job.service_type.name }}
                            </dd>
                        </div>

                        <div v-if="job.started_at" class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Timeline</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div>Started: {{ formatDateTime(job.started_at) }}</div>
                                <div v-if="job.completed_at">Completed: {{ formatDateTime(job.completed_at) }}</div>
                            </dd>
                        </div>

                        <div v-if="job.gallons_pumped || job.hours_worked">
                            <dt class="text-sm font-medium text-gray-500">Work Summary</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div v-if="job.gallons_pumped">{{ job.gallons_pumped.toLocaleString() }} gallons pumped</div>
                                <div v-if="job.hours_worked">{{ job.hours_worked }} hours worked</div>
                            </dd>
                        </div>

                        <div v-if="job.total_amount">
                            <dt class="text-sm font-medium text-gray-500">Total Amount</dt>
                            <dd class="mt-1 text-sm text-gray-900">${{ job.total_amount.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</dd>
                        </div>

                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Job Description</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ job.job_description }}
                            </dd>
                        </div>

                        <div v-if="job.notes" class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ job.notes }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
