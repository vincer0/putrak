<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

interface Props {}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Trucks', href: '/trucks' },
    { title: 'Add Truck', href: '/trucks/create' },
];

const form = useForm({
    truck_number: '',
    make: '',
    model: '',
    year: new Date().getFullYear(),
    vin: '',
    license_plate: '',
    tank_capacity: 0,
    pump_type: '',
    is_active: true,
    last_maintenance: '',
    next_maintenance: '',
    notes: '',
});

const submit = () => {
    form.post('/trucks');
};
</script>

<template>
    <Head title="Add Truck" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="max-w-2xl">
                <h1 class="mb-6 text-2xl font-bold text-gray-900">Add New Truck</h1>

                <form @submit.prevent="submit" class="rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h2 class="text-lg font-medium text-gray-900">Truck Information</h2>
                    </div>

                    <div class="space-y-6 px-6 py-4">
                        <!-- Truck Number -->
                        <div>
                            <label for="truck_number" class="mb-1 block text-sm font-medium text-gray-700"> Truck Number * </label>
                            <input
                                id="truck_number"
                                v-model="form.truck_number"
                                type="text"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.truck_number }"
                            />
                            <p v-if="form.errors.truck_number" class="mt-1 text-sm text-red-600">{{ form.errors.truck_number }}</p>
                        </div>

                        <!-- Make and Model -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="make" class="mb-1 block text-sm font-medium text-gray-700"> Make * </label>
                                <input
                                    id="make"
                                    v-model="form.make"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.make }"
                                />
                                <p v-if="form.errors.make" class="mt-1 text-sm text-red-600">{{ form.errors.make }}</p>
                            </div>

                            <div>
                                <label for="model" class="mb-1 block text-sm font-medium text-gray-700"> Model * </label>
                                <input
                                    id="model"
                                    v-model="form.model"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.model }"
                                />
                                <p v-if="form.errors.model" class="mt-1 text-sm text-red-600">{{ form.errors.model }}</p>
                            </div>
                        </div>

                        <!-- Year -->
                        <div>
                            <label for="year" class="mb-1 block text-sm font-medium text-gray-700"> Year * </label>
                            <input
                                id="year"
                                v-model="form.year"
                                type="number"
                                min="1950"
                                :max="new Date().getFullYear() + 1"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.year }"
                            />
                            <p v-if="form.errors.year" class="mt-1 text-sm text-red-600">{{ form.errors.year }}</p>
                        </div>

                        <!-- VIN and License Plate -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="vin" class="mb-1 block text-sm font-medium text-gray-700"> VIN * </label>
                                <input
                                    id="vin"
                                    v-model="form.vin"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.vin }"
                                />
                                <p v-if="form.errors.vin" class="mt-1 text-sm text-red-600">{{ form.errors.vin }}</p>
                            </div>

                            <div>
                                <label for="license_plate" class="mb-1 block text-sm font-medium text-gray-700"> License Plate * </label>
                                <input
                                    id="license_plate"
                                    v-model="form.license_plate"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.license_plate }"
                                />
                                <p v-if="form.errors.license_plate" class="mt-1 text-sm text-red-600">{{ form.errors.license_plate }}</p>
                            </div>
                        </div>

                        <!-- Tank Capacity -->
                        <div>
                            <label for="tank_capacity" class="mb-1 block text-sm font-medium text-gray-700"> Tank Capacity (gallons) * </label>
                            <input
                                id="tank_capacity"
                                v-model="form.tank_capacity"
                                type="number"
                                min="0"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.tank_capacity }"
                            />
                            <p v-if="form.errors.tank_capacity" class="mt-1 text-sm text-red-600">{{ form.errors.tank_capacity }}</p>
                        </div>

                        <!-- Pump Type -->
                        <div>
                            <label for="pump_type" class="mb-1 block text-sm font-medium text-gray-700"> Pump Type * </label>
                            <input
                                id="pump_type"
                                v-model="form.pump_type"
                                type="text"
                                required
                                placeholder="e.g., PTO, Hydraulic, Electric"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                :class="{ 'border-red-500': form.errors.pump_type }"
                            />
                            <p v-if="form.errors.pump_type" class="mt-1 text-sm text-red-600">{{ form.errors.pump_type }}</p>
                        </div>

                        <!-- Maintenance Dates -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="last_maintenance" class="mb-1 block text-sm font-medium text-gray-700"> Last Maintenance </label>
                                <input
                                    id="last_maintenance"
                                    v-model="form.last_maintenance"
                                    type="date"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.last_maintenance }"
                                />
                                <p v-if="form.errors.last_maintenance" class="mt-1 text-sm text-red-600">{{ form.errors.last_maintenance }}</p>
                            </div>

                            <div>
                                <label for="next_maintenance" class="mb-1 block text-sm font-medium text-gray-700"> Next Maintenance </label>
                                <input
                                    id="next_maintenance"
                                    v-model="form.next_maintenance"
                                    type="date"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                                    :class="{ 'border-red-500': form.errors.next_maintenance }"
                                />
                                <p v-if="form.errors.next_maintenance" class="mt-1 text-sm text-red-600">{{ form.errors.next_maintenance }}</p>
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
                                <span class="ml-2 text-sm text-gray-700">Active (Available for Service)</span>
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
                            @click="$inertia.visit('/trucks')"
                            class="rounded-lg bg-gray-100 px-4 py-2 font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Creating...' : 'Create Truck' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
