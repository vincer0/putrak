<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface Stats {
    total_trucks: number;
    active_jobs: number;
    total_customers: number;
    available_drivers: number;
}

interface Job {
    id: number;
    job_number: string;
    scheduled_date: string;
    scheduled_time: string;
    status: string;
    customer: {
        name: string;
        company?: string;
    };
    truck: {
        truck_number: string;
        make: string;
        model: string;
    };
    driver: {
        name: string;
    };
    service_type?: {
        name: string;
    };
}

interface Props {
    stats: Stats;
    recentJobs: Job[];
    todaysJobs: Job[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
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
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-lg border bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Active Trucks</p>
                            <p class="text-3xl font-bold text-gray-900">{{ stats.total_trucks }}</p>
                        </div>
                        <div class="rounded-full bg-blue-100 p-3">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Active Jobs</p>
                            <p class="text-3xl font-bold text-gray-900">{{ stats.active_jobs }}</p>
                        </div>
                        <div class="rounded-full bg-yellow-100 p-3">
                            <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Customers</p>
                            <p class="text-3xl font-bold text-gray-900">{{ stats.total_customers }}</p>
                        </div>
                        <div class="rounded-full bg-green-100 p-3">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Available Drivers</p>
                            <p class="text-3xl font-bold text-gray-900">{{ stats.available_drivers }}</p>
                        </div>
                        <div class="rounded-full bg-purple-100 p-3">
                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Today's Jobs -->
                <div class="rounded-lg border bg-white shadow-sm">
                    <div class="border-b p-6">
                        <h3 class="text-lg font-semibold text-gray-900">Today's Jobs</h3>
                    </div>
                    <div class="p-6">
                        <div v-if="todaysJobs.length === 0" class="py-8 text-center text-gray-500">No jobs scheduled for today</div>
                        <div v-else class="space-y-4">
                            <div v-for="job in todaysJobs" :key="job.id" class="flex items-center justify-between rounded-lg border p-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-medium text-gray-900">{{ job.job_number }}</p>
                                        <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(job.status)]">
                                            {{ job.status.replace('_', ' ') }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        {{ job.customer.company ? job.customer.company : job.customer.name }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ job.truck.truck_number }} • {{ job.driver.name }} • {{ job.scheduled_time }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Jobs -->
                <div class="rounded-lg border bg-white shadow-sm">
                    <div class="border-b p-6">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Jobs</h3>
                    </div>
                    <div class="p-6">
                        <div v-if="recentJobs.length === 0" class="py-8 text-center text-gray-500">No recent jobs</div>
                        <div v-else class="space-y-4">
                            <div v-for="job in recentJobs" :key="job.id" class="flex items-center justify-between rounded-lg border p-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-medium text-gray-900">{{ job.job_number }}</p>
                                        <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(job.status)]">
                                            {{ job.status.replace('_', ' ') }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        {{ job.customer.company ? job.customer.company : job.customer.name }}
                                    </p>
                                    <p class="text-sm text-gray-500">{{ job.service_type?.name }} • {{ job.scheduled_date }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Navigation Cards -->
            <div class="mb-6 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <Link href="/customers" class="block">
                    <div class="rounded-lg border bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                        <div class="flex items-center">
                            <div class="mr-4 rounded-full bg-blue-100 p-3">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Manage Customers</h3>
                                <p class="text-sm text-gray-500">View and manage customer database</p>
                            </div>
                        </div>
                    </div>
                </Link>

                <Link href="/trucks" class="block">
                    <div class="rounded-lg border bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                        <div class="flex items-center">
                            <div class="mr-4 rounded-full bg-green-100 p-3">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
                                    />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Fleet Management</h3>
                                <p class="text-sm text-gray-500">Manage vacuum truck fleet</p>
                            </div>
                        </div>
                    </div>
                </Link>

                <Link href="/drivers" class="block">
                    <div class="rounded-lg border bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                        <div class="flex items-center">
                            <div class="mr-4 rounded-full bg-purple-100 p-3">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Driver Management</h3>
                                <p class="text-sm text-gray-500">Manage driver profiles and CDL info</p>
                            </div>
                        </div>
                    </div>
                </Link>

                <Link href="/jobs" class="block">
                    <div class="rounded-lg border bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                        <div class="flex items-center">
                            <div class="mr-4 rounded-full bg-yellow-100 p-3">
                                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                    />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Job Scheduling</h3>
                                <p class="text-sm text-gray-500">Schedule and track service jobs</p>
                            </div>
                        </div>
                    </div>
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
