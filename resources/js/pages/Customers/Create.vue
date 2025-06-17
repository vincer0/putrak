<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

interface Props {}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Customers', href: '/customers' },
    { title: 'Add Customer', href: '/customers/create' },
];

const form = useForm({
    name: '',
    company: '',
    email: '',
    phone: '',
    address: '',
    city: '',
    state: '',
    zip: '',
    billing_address: '',
    billing_city: '',
    billing_state: '',
    billing_zip: '',
    is_active: true,
    notes: '',
});

const submit = () => {
    form.post('/customers');
};
</script>

<template>
    <Head title="Add Customer" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="max-w-2xl">
                <h1 class="mb-6 text-2xl font-bold text-gray-900">Add New Customer</h1>

                <form @submit.prevent="submit" class="rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-lg font-medium text-gray-900">Customer Information</h2>
                    </div>

                    <div class="space-y-6 px-6 py-4">
                        <!-- Name and Company -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1 block text-sm font-medium text-gray-700"> Contact Name * </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.name }"
                                />
                                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                            </div>

                            <div>
                                <label for="company" class="mb-1 block text-sm font-medium text-gray-700"> Company Name </label>
                                <input
                                    id="company"
                                    v-model="form.company"
                                    type="text"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.company }"
                                />
                                <p v-if="form.errors.company" class="mt-1 text-sm text-red-600">{{ form.errors.company }}</p>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="email" class="mb-1 block text-sm font-medium text-gray-700"> Email * </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.email }"
                                />
                                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                            </div>

                            <div>
                                <label for="phone" class="mb-1 block text-sm font-medium text-gray-700"> Phone * </label>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.phone }"
                                />
                                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
                            </div>
                        </div>

                        <!-- Service Address -->
                        <div>
                            <h3 class="text-md mb-3 font-medium text-gray-900">Service Address</h3>
                            <div class="space-y-4">
                                <div>
                                    <label for="address" class="mb-1 block text-sm font-medium text-gray-700"> Street Address * </label>
                                    <input
                                        id="address"
                                        v-model="form.address"
                                        type="text"
                                        required
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                        :class="{ 'border-red-500': form.errors.address }"
                                    />
                                    <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</p>
                                </div>

                                <div class="grid grid-cols-6 gap-4">
                                    <div class="col-span-3">
                                        <label for="city" class="mb-1 block text-sm font-medium text-gray-700"> City * </label>
                                        <input
                                            id="city"
                                            v-model="form.city"
                                            type="text"
                                            required
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.city }"
                                        />
                                        <p v-if="form.errors.city" class="mt-1 text-sm text-red-600">{{ form.errors.city }}</p>
                                    </div>

                                    <div class="col-span-2">
                                        <label for="state" class="mb-1 block text-sm font-medium text-gray-700"> State * </label>
                                        <input
                                            id="state"
                                            v-model="form.state"
                                            type="text"
                                            required
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.state }"
                                        />
                                        <p v-if="form.errors.state" class="mt-1 text-sm text-red-600">{{ form.errors.state }}</p>
                                    </div>

                                    <div class="col-span-1">
                                        <label for="zip" class="mb-1 block text-sm font-medium text-gray-700"> ZIP * </label>
                                        <input
                                            id="zip"
                                            v-model="form.zip"
                                            type="text"
                                            required
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.zip }"
                                        />
                                        <p v-if="form.errors.zip" class="mt-1 text-sm text-red-600">{{ form.errors.zip }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div>
                            <h3 class="text-md mb-3 font-medium text-gray-900">Billing Address (if different)</h3>
                            <div class="space-y-4">
                                <div>
                                    <label for="billing_address" class="mb-1 block text-sm font-medium text-gray-700"> Street Address </label>
                                    <input
                                        id="billing_address"
                                        v-model="form.billing_address"
                                        type="text"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                        :class="{ 'border-red-500': form.errors.billing_address }"
                                    />
                                    <p v-if="form.errors.billing_address" class="mt-1 text-sm text-red-600">{{ form.errors.billing_address }}</p>
                                </div>

                                <div class="grid grid-cols-6 gap-4">
                                    <div class="col-span-3">
                                        <label for="billing_city" class="mb-1 block text-sm font-medium text-gray-700"> City </label>
                                        <input
                                            id="billing_city"
                                            v-model="form.billing_city"
                                            type="text"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.billing_city }"
                                        />
                                        <p v-if="form.errors.billing_city" class="mt-1 text-sm text-red-600">{{ form.errors.billing_city }}</p>
                                    </div>

                                    <div class="col-span-2">
                                        <label for="billing_state" class="mb-1 block text-sm font-medium text-gray-700"> State </label>
                                        <input
                                            id="billing_state"
                                            v-model="form.billing_state"
                                            type="text"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.billing_state }"
                                        />
                                        <p v-if="form.errors.billing_state" class="mt-1 text-sm text-red-600">{{ form.errors.billing_state }}</p>
                                    </div>

                                    <div class="col-span-1">
                                        <label for="billing_zip" class="mb-1 block text-sm font-medium text-gray-700"> ZIP </label>
                                        <input
                                            id="billing_zip"
                                            v-model="form.billing_zip"
                                            type="text"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                            :class="{ 'border-red-500': form.errors.billing_zip }"
                                        />
                                        <p v-if="form.errors.billing_zip" class="mt-1 text-sm text-red-600">{{ form.errors.billing_zip }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="flex items-center">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                />
                                <span class="ml-2 text-sm text-gray-700">Active Customer</span>
                            </label>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="mb-1 block text-sm font-medium text-gray-700"> Notes </label>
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
                            @click="$inertia.visit('/customers')"
                            class="rounded-lg bg-gray-100 px-4 py-2 font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Creating...' : 'Create Customer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
