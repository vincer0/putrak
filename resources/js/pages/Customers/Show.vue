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
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ customer.company || customer.name }}
                    </h1>
                    <p v-if="customer.company" class="text-gray-600">{{ customer.name }}</p>
                </div>

                <div class="px-6 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Contact Information</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div>{{ customer.phone }}</div>
                                <div v-if="customer.email">{{ customer.email }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div>{{ customer.address }}</div>
                                <div>{{ customer.city }}, {{ customer.state }} {{ customer.zip_code }}</div>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Credit Limit</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                ${{ customer.credit_limit.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Payment Terms</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ customer.payment_terms.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase()) }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span
                                    :class="[
                                        'rounded-full px-2 py-1 text-xs font-medium',
                                        customer.is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600',
                                    ]"
                                >
                                    {{ customer.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>

                        <div v-if="customer.notes">
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ customer.notes }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
