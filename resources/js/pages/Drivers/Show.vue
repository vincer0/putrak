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

interface ServiceType {
    id: number;
    name: string;
}

interface Job {
    id: number;
    job_number: string;
    customer: Customer;
    truck: Truck;
    service_type: ServiceType;
    scheduled_date: string;
    scheduled_time: string;
    status: string;
    total_amount?: number;
}

interface Driver {
    id: number;
    name: string;
    email: string;
    phone: string;
    license_number: string;
    license_expiry: string;
    cdl_class: string;
    endorsements?: string[];
    hourly_rate: number;
    is_active: boolean;
    notes?: string;
    jobs?: Job[];
}

interface Props {
    driver: Driver;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Drivers',
        href: '/drivers',
    },
    {
        title: props.driver.name,
        href: `/drivers/${props.driver.id}`,
    },
];

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatShortDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'scheduled':
            return 'text-blue-600 dark:text-blue-300 bg-blue-100 dark:bg-blue-900/30';
        case 'in_progress':
            return 'text-yellow-600 dark:text-yellow-300 bg-yellow-100 dark:bg-yellow-900/30';
        case 'completed':
            return 'text-green-600 dark:text-green-300 bg-green-100 dark:bg-green-900/30';
        case 'cancelled':
            return 'text-red-600 dark:text-red-300 bg-red-100 dark:bg-red-900/30';
        default:
            return 'text-muted-foreground bg-muted';
    }
};

const isLicenseExpiring = (expiryDate: string) => {
    const expiry = new Date(expiryDate);
    const today = new Date();
    const thirtyDaysFromNow = new Date();
    thirtyDaysFromNow.setDate(today.getDate() + 30);

    return expiry <= thirtyDaysFromNow;
};

const isLicenseExpired = (expiryDate: string) => {
    const expiry = new Date(expiryDate);
    const today = new Date();

    return expiry < today;
};
</script>

<template>
    <Head :title="`Driver - ${driver.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="overflow-hidden rounded-lg border bg-card shadow-sm">
                <div class="border-b border-border px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-foreground">
                                {{ driver.name }}
                            </h1>
                            <p class="text-muted-foreground">CDL Class {{ driver.cdl_class }}</p>
                        </div>
                        <span
                            :class="[
                                'rounded-full px-3 py-1 text-sm font-medium',
                                driver.is_active
                                    ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-300'
                                    : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-300',
                            ]"
                        >
                            {{ driver.is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                <div class="px-6 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Contact Information</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                <div>{{ driver.phone }}</div>
                                <div>{{ driver.email }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">CDL Information</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                <div>Class {{ driver.cdl_class }} License</div>
                                <div class="text-muted-foreground">{{ driver.license_number }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">License Expiry</dt>
                            <dd class="mt-1 text-sm">
                                <div
                                    :class="[
                                        isLicenseExpired(driver.license_expiry)
                                            ? 'text-red-600 dark:text-red-400'
                                            : isLicenseExpiring(driver.license_expiry)
                                              ? 'text-yellow-600 dark:text-yellow-400'
                                              : 'text-foreground',
                                    ]"
                                >
                                    {{ formatDate(driver.license_expiry) }}
                                </div>
                                <div v-if="isLicenseExpired(driver.license_expiry)" class="mt-1 text-xs text-red-600 dark:text-red-400">
                                    ⚠️ License Expired
                                </div>
                                <div v-else-if="isLicenseExpiring(driver.license_expiry)" class="mt-1 text-xs text-yellow-600 dark:text-yellow-400">
                                    ⚠️ Expires within 30 days
                                </div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Hourly Rate</dt>
                            <dd class="mt-1 text-sm text-foreground">${{ driver.hourly_rate }}/hour</dd>
                        </div>

                        <div v-if="driver.endorsements && driver.endorsements.length > 0">
                            <dt class="text-sm font-medium text-muted-foreground">Endorsements</dt>
                            <dd class="mt-1">
                                <div class="flex flex-wrap gap-1">
                                    <span
                                        v-for="endorsement in driver.endorsements"
                                        :key="endorsement"
                                        class="rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-600 dark:bg-blue-900/30 dark:text-blue-300"
                                    >
                                        {{ endorsement.replace('_', ' ').toUpperCase() }}
                                    </span>
                                </div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Employment Status</dt>
                            <dd class="mt-1">
                                <span
                                    :class="[
                                        'rounded-full px-2 py-1 text-xs font-medium',
                                        driver.is_active
                                            ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-300'
                                            : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-300',
                                    ]"
                                >
                                    {{ driver.is_active ? 'Active Employee' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>

                        <div v-if="driver.notes" class="sm:col-span-2">
                            <dt class="text-sm font-medium text-muted-foreground">Notes</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                {{ driver.notes }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Recent Jobs -->
            <div v-if="driver.jobs && driver.jobs.length > 0" class="mt-6 overflow-hidden rounded-lg border bg-card shadow-sm">
                <div class="border-b border-border px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-medium text-foreground">Recent Jobs</h2>
                        <Link href="/jobs" class="text-sm text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                            View all jobs →
                        </Link>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="space-y-4">
                        <div v-for="job in driver.jobs" :key="job.id" class="rounded-lg border border-border p-4 hover:bg-muted/50">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="mb-2 flex items-center justify-between">
                                        <Link
                                            :href="`/jobs/${job.id}`"
                                            class="text-sm font-medium text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                                        >
                                            {{ job.job_number }}
                                        </Link>
                                        <span :class="['rounded-full px-2 py-1 text-xs font-medium', getStatusColor(job.status)]">
                                            {{ job.status.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase()) }}
                                        </span>
                                    </div>
                                    <div class="mb-1 text-sm text-foreground">
                                        {{ job.customer.company || job.customer.name }} - {{ job.service_type.name }}
                                    </div>
                                    <div class="text-sm text-muted-foreground">
                                        {{ formatShortDate(job.scheduled_date) }} at {{ job.scheduled_time }} • {{ job.truck.truck_number }}
                                        <span v-if="job.total_amount" class="ml-2 font-medium text-foreground">
                                            ${{ job.total_amount.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
