<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

interface Customer {
    id: number;
    name: string;
    company?: string;
    email?: string;
    phone: string;
    address: string;
    city: string;
    state: string;
    zip_code: string;
    credit_limit: number;
    payment_terms: string;
    is_active: boolean;
    notes?: string;
    locations?: CustomerLocation[];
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
    full_address?: string;
}

interface Props {
    customer: Customer;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Customers',
        href: '/customers',
    },
    {
        title: props.customer.company || props.customer.name,
        href: `/customers/${props.customer.id}`,
    },
];
</script>

<template>
    <Head :title="`Customer - ${customer.company || customer.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="overflow-hidden rounded-lg border bg-card shadow-sm">
                <div class="border-b border-border px-6 py-4">
                    <h1 class="text-2xl font-bold text-foreground">
                        {{ customer.company || customer.name }}
                    </h1>
                    <p v-if="customer.company" class="text-muted-foreground">{{ customer.name }}</p>
                </div>

                <div class="px-6 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Contact Information</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                <div>{{ customer.phone }}</div>
                                <div v-if="customer.email">{{ customer.email }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Address</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                <div>{{ customer.address }}</div>
                                <div>{{ customer.city }}, {{ customer.state }} {{ customer.zip_code }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Credit Limit</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                ${{ customer.credit_limit.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Payment Terms</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                {{ customer.payment_terms.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase()) }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-muted-foreground">Status</dt>
                            <dd class="mt-1">
                                <span
                                    :class="[
                                        'rounded-full px-2 py-1 text-xs font-medium',
                                        customer.is_active
                                            ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-300'
                                            : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-300',
                                    ]"
                                >
                                    {{ customer.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>

                        <div v-if="customer.notes">
                            <dt class="text-sm font-medium text-muted-foreground">Notes</dt>
                            <dd class="mt-1 text-sm text-foreground">
                                {{ customer.notes }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Customer Locations Section -->
            <div v-if="customer.locations && customer.locations.length > 0" class="mt-6 overflow-hidden rounded-lg border bg-card shadow-sm">
                <div class="border-b border-border px-6 py-4">
                    <h2 class="text-xl font-semibold text-foreground">Customer Locations</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ customer.locations.length }} location{{ customer.locations.length === 1 ? '' : 's' }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-border bg-muted/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-muted-foreground uppercase">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-card">
                            <tr v-for="location in customer.locations" :key="location.id" class="hover:bg-muted/50">
                                <td class="px-6 py-4 text-sm font-medium text-foreground">
                                    {{ location.name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-foreground">
                                    <span
                                        class="rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-600 dark:bg-blue-900/30 dark:text-blue-300"
                                    >
                                        {{ location.location_type.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase()) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-foreground">
                                    <div>{{ location.address }}</div>
                                    <div class="text-muted-foreground">{{ location.city }}, {{ location.state }} {{ location.zip_code }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span
                                        :class="[
                                            'rounded-full px-2 py-1 text-xs font-medium',
                                            location.is_active
                                                ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-300'
                                                : 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-300',
                                        ]"
                                    >
                                        {{ location.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-muted-foreground">
                                    <span v-if="location.notes" :title="location.notes" class="block max-w-xs truncate">
                                        {{ location.notes }}
                                    </span>
                                    <span v-else class="text-muted-foreground/50">—</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- No Locations Message -->
            <div v-else class="mt-6 overflow-hidden rounded-lg border bg-card shadow-sm">
                <div class="px-6 py-8 text-center">
                    <div class="text-muted-foreground">
                        <svg class="mx-auto h-12 w-12 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                            />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-foreground">No locations</h3>
                        <p class="mt-1 text-sm text-muted-foreground">This customer doesn't have any locations yet.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
