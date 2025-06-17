<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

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
    jobs: {
        data: Job[];
        links: any[];
        meta: any;
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Jobs', href: '/jobs' },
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
        month: 'short',
        day: 'numeric',
    });
};
</script>

<template>
    <Head title="Jobs" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Jobs</h1>
                <Link href="/jobs/create" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"> Schedule New Job </Link>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Job Details</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Schedule</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Assignment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="job in jobs.data" :key="job.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ job.job_number }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ job.service_type.name }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ job.customer.company || job.customer.name }}
                                        </div>
                                        <div class="text-sm text-gray-500">{{ job.job_city }}, {{ job.job_state }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm text-gray-900">
                                            {{ formatDate(job.scheduled_date) }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ job.scheduled_time }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm text-gray-900">
                                            {{ job.truck.truck_number }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ job.driver.name }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(job.status)]">
                                        {{ job.status.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase()) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                    <span v-if="job.total_amount">
                                        ${{ job.total_amount.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                                    </span>
                                    <span v-else class="text-gray-400">TBD</span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <Link :href="`/jobs/${job.id}`" class="text-blue-600 hover:text-blue-900"> View </Link>
                                        <Link :href="`/jobs/${job.id}/edit`" class="text-indigo-600 hover:text-indigo-900"> Edit </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="jobs.data.length === 0" class="py-12 text-center">
                    <div class="text-gray-500">
                        <p class="text-lg font-medium">No jobs found</p>
                        <p class="mt-1">Get started by scheduling your first job.</p>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="jobs.links.length > 3" class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">Showing {{ jobs.meta.from }} to {{ jobs.meta.to }} of {{ jobs.meta.total }} results</div>
                <div class="flex space-x-1">
                    <template v-for="(link, index) in jobs.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            :class="['rounded-md px-3 py-2 text-sm', link.active ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100']"
                            v-html="link.label"
                        />
                        <span v-else :class="['cursor-not-allowed rounded-md px-3 py-2 text-sm text-gray-400']" v-html="link.label" />
                    </template>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
