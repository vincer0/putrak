<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface Driver {
    id: number;
    name: string;
    email: string;
    phone: string;
    license_number: string;
    license_expiry: string;
    cdl_class: string;
    endorsements: string[];
    hourly_rate: number;
    is_active: boolean;
    notes?: string;
}

interface Props {
    drivers: {
        data: Driver[];
        links: any[];
        meta: any;
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Drivers', href: '/drivers' },
];

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const isLicenseExpiringSoon = (expiryDate: string) => {
    const expiry = new Date(expiryDate);
    const now = new Date();
    const diffTime = expiry.getTime() - now.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays <= 30;
};
</script>

<template>
    <Head title="Drivers" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Drivers</h1>
                <Link href="/drivers/create" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700"> Add New Driver </Link>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Driver</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">License</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">CDL Class</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Rate</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="driver in drivers.data" :key="driver.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ driver.name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm text-gray-900">{{ driver.email }}</div>
                                        <div class="text-sm text-gray-500">{{ driver.phone }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm text-gray-900">{{ driver.license_number }}</div>
                                        <div
                                            class="text-sm"
                                            :class="isLicenseExpiringSoon(driver.license_expiry) ? 'font-medium text-red-600' : 'text-gray-500'"
                                        >
                                            Expires {{ formatDate(driver.license_expiry) }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Class {{ driver.cdl_class }}</div>
                                        <div v-if="driver.endorsements && driver.endorsements.length > 0" class="text-sm text-gray-500">
                                            {{ driver.endorsements.join(', ') }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">${{ driver.hourly_rate.toFixed(2) }}/hr</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="[
                                            'rounded-full px-2 py-1 text-xs font-medium',
                                            driver.is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600',
                                        ]"
                                    >
                                        {{ driver.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <Link :href="`/drivers/${driver.id}`" class="text-blue-600 hover:text-blue-900"> View </Link>
                                        <Link :href="`/drivers/${driver.id}/edit`" class="text-indigo-600 hover:text-indigo-900"> Edit </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="drivers.data.length === 0" class="py-12 text-center">
                    <div class="text-gray-500">
                        <p class="text-lg font-medium">No drivers found</p>
                        <p class="mt-1">Get started by adding your first driver.</p>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="drivers.links.length > 3" class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">Showing {{ drivers.meta.from }} to {{ drivers.meta.to }} of {{ drivers.meta.total }} results</div>
                <div class="flex space-x-1">
                    <template v-for="(link, index) in drivers.links" :key="index">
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
