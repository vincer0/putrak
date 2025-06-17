<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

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
    customers: {
        data: Customer[];
        links: any[];
        meta: any;
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Customers', href: '/customers' },
];

const getPaymentTermsLabel = (terms: string) => {
    const labels: Record<string, string> = {
        net_30: 'Net 30',
        net_15: 'Net 15',
        due_on_receipt: 'Due on Receipt',
        prepaid: 'Prepaid',
    };
    return labels[terms] || terms;
};
</script>

<template>
    <Head title="Customers" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Customers</h1>
                <Link href="/customers/create" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                    Add New Customer
                </Link>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Contact Info</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Credit Limit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Payment Terms</th>
                                <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-for="customer in customers.data" :key="customer.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ customer.name }}
                                        </div>
                                        <div v-if="customer.company" class="text-sm text-gray-500">
                                            {{ customer.company }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm text-gray-900">
                                            {{ customer.phone }}
                                        </div>
                                        <div v-if="customer.email" class="text-sm text-gray-500">
                                            {{ customer.email }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ customer.city }}, {{ customer.state }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ customer.zip_code }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                    ${{ customer.credit_limit.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                    {{ getPaymentTermsLabel(customer.payment_terms) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="[
                                            'rounded-full px-2 py-1 text-xs font-medium',
                                            customer.is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600',
                                        ]"
                                    >
                                        {{ customer.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <Link :href="`/customers/${customer.id}`" class="text-blue-600 hover:text-blue-900"> View </Link>
                                        <Link :href="`/customers/${customer.id}/edit`" class="text-indigo-600 hover:text-indigo-900"> Edit </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="customers.data.length === 0" class="py-12 text-center">
                    <div class="text-gray-500">
                        <p class="text-lg font-medium">No customers found</p>
                        <p class="mt-1">Get started by adding your first customer.</p>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="customers.links.length > 3" class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ customers.meta.from }} to {{ customers.meta.to }} of {{ customers.meta.total }} results
                </div>
                <div class="flex space-x-1">
                    <template v-for="(link, index) in customers.links" :key="index">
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
