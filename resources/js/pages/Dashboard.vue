<script setup lang="ts">
import JobListCard from '@/components/JobListCard.vue';
import NavigationCard from '@/components/NavigationCard.vue';
import StatsCard from '@/components/StatsCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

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

// Icon SVGs for reuse
const truckIcon = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
</svg>`;

const jobIcon = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
</svg>`;

const customerIcon = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
</svg>`;

const driverIcon = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
</svg>`;
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Stats Cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <StatsCard title="Active Trucks" :value="stats.total_trucks" :icon="truckIcon" icon-color="blue" />
                <StatsCard title="Active Jobs" :value="stats.active_jobs" :icon="jobIcon" icon-color="yellow" />
                <StatsCard title="Total Customers" :value="stats.total_customers" :icon="customerIcon" icon-color="green" />
                <StatsCard title="Available Drivers" :value="stats.available_drivers" :icon="driverIcon" icon-color="purple" />
            </div>

            <!-- Job Lists -->
            <div class="grid gap-6 lg:grid-cols-2">
                <JobListCard title="Today's Jobs" :jobs="todaysJobs" empty-message="No jobs scheduled for today" />
                <JobListCard title="Recent Jobs" :jobs="recentJobs" empty-message="No recent jobs" :show-service-type="true" />
            </div>

            <!-- Quick Navigation Cards -->
            <div class="mb-6 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <NavigationCard
                    href="/customers"
                    title="Manage Customers"
                    description="View and manage customer database"
                    :icon="customerIcon"
                    icon-color="blue"
                />
                <NavigationCard
                    href="/trucks"
                    title="Fleet Management"
                    description="Manage vacuum truck fleet"
                    :icon="truckIcon"
                    icon-color="green"
                />
                <NavigationCard
                    href="/drivers"
                    title="Driver Management"
                    description="Manage driver profiles and CDL info"
                    :icon="driverIcon"
                    icon-color="purple"
                />
                <NavigationCard
                    href="/jobs"
                    title="Job Scheduling"
                    description="Schedule and track service jobs"
                    :icon="jobIcon"
                    icon-color="yellow"
                />
            </div>
        </div>
    </AppLayout>
</template>
