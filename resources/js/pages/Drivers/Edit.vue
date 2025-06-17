<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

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
    driver: Driver;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Drivers', href: '/drivers' },
    { title: props.driver.name, href: `/drivers/${props.driver.id}` },
    { title: 'Edit', href: `/drivers/${props.driver.id}/edit` },
];

const form = useForm({
    name: props.driver.name,
    email: props.driver.email,
    phone: props.driver.phone,
    license_number: props.driver.license_number,
    license_expiry: props.driver.license_expiry,
    cdl_class: props.driver.cdl_class,
    endorsements: props.driver.endorsements || [],
    hourly_rate: props.driver.hourly_rate,
    is_active: props.driver.is_active,
    notes: props.driver.notes || '',
});

const endorsementOptions = [
    { value: 'hazmat', label: 'Hazmat (H)' },
    { value: 'passenger', label: 'Passenger (P)' },
    { value: 'school_bus', label: 'School Bus (S)' },
    { value: 'tanker', label: 'Tanker (N)' },
    { value: 'double_triple', label: 'Double/Triple (T)' },
    { value: 'motorcycle', label: 'Motorcycle (M)' },
];

const toggleEndorsement = (endorsement: string) => {
    const index = form.endorsements.indexOf(endorsement);
    if (index > -1) {
        form.endorsements.splice(index, 1);
    } else {
        form.endorsements.push(endorsement);
    }
};

const submit = () => {
    form.put(`/drivers/${props.driver.id}`);
};
</script>

<template>
    <Head :title="`Edit Driver - ${driver.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="max-w-2xl">
                <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Driver</h1>

                <form @submit.prevent="submit" class="rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-lg font-medium text-gray-900">Driver Information</h2>
                    </div>

                    <div class="space-y-6 px-6 py-4">
                        <!-- Name -->
                        <div>
                            <label for="name" class="mb-1 block text-sm font-medium text-gray-700"> Full Name * </label>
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

                        <!-- License Information -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="license_number" class="mb-1 block text-sm font-medium text-gray-700"> License Number * </label>
                                <input
                                    id="license_number"
                                    v-model="form.license_number"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.license_number }"
                                />
                                <p v-if="form.errors.license_number" class="mt-1 text-sm text-red-600">{{ form.errors.license_number }}</p>
                            </div>

                            <div>
                                <label for="license_expiry" class="mb-1 block text-sm font-medium text-gray-700"> License Expiry * </label>
                                <input
                                    id="license_expiry"
                                    v-model="form.license_expiry"
                                    type="date"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.license_expiry }"
                                />
                                <p v-if="form.errors.license_expiry" class="mt-1 text-sm text-red-600">{{ form.errors.license_expiry }}</p>
                            </div>
                        </div>

                        <!-- CDL Class -->
                        <div>
                            <label for="cdl_class" class="mb-1 block text-sm font-medium text-gray-700"> CDL Class * </label>
                            <select
                                id="cdl_class"
                                v-model="form.cdl_class"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.cdl_class }"
                            >
                                <option value="A">Class A</option>
                                <option value="B">Class B</option>
                                <option value="C">Class C</option>
                            </select>
                            <p v-if="form.errors.cdl_class" class="mt-1 text-sm text-red-600">{{ form.errors.cdl_class }}</p>
                        </div>

                        <!-- Endorsements -->
                        <div>
                            <label class="mb-3 block text-sm font-medium text-gray-700"> Endorsements </label>
                            <div class="space-y-2">
                                <label v-for="option in endorsementOptions" :key="option.value" class="flex items-center">
                                    <input
                                        type="checkbox"
                                        :checked="form.endorsements.includes(option.value)"
                                        @change="toggleEndorsement(option.value)"
                                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    <span class="ml-2 text-sm text-gray-700">{{ option.label }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Hourly Rate -->
                        <div>
                            <label for="hourly_rate" class="mb-1 block text-sm font-medium text-gray-700"> Hourly Rate * </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input
                                    id="hourly_rate"
                                    v-model="form.hourly_rate"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                    class="w-full rounded-lg border border-gray-300 py-2 pr-3 pl-8 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.hourly_rate }"
                                />
                            </div>
                            <p v-if="form.errors.hourly_rate" class="mt-1 text-sm text-red-600">{{ form.errors.hourly_rate }}</p>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="flex items-center">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                />
                                <span class="ml-2 text-sm text-gray-700">Active Employee</span>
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
                            @click="$inertia.visit(`/drivers/${driver.id}`)"
                            class="rounded-lg bg-gray-100 px-4 py-2 font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Updating...' : 'Update Driver' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
