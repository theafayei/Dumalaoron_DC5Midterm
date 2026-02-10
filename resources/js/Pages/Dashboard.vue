<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    listings: Array
});

const form = useForm({});

const deleteListing = (id) => {
    if (confirm('Are you sure you want to delete this listing?')) {
        form.delete(route('listings.destroy', id));
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
                <Link
                    :href="route('listings.create')"
                    class="px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg hover:from-orange-600 hover:to-red-600 shadow-md transition"
                >
                    + Create New Listing
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-gradient-to-r from-orange-50 to-red-50 overflow-hidden shadow-sm sm:rounded-lg mb-6 border border-orange-200">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-2 text-orange-900">Welcome back!</h3>
                        <p class="text-gray-700">
                            Logged in as: <span class="font-semibold text-orange-800">{{ $page.props.auth.user.name }}</span>
                        </p>
                        <p class="text-gray-700">
                            Email: <span class="font-semibold text-orange-800">{{ $page.props.auth.user.email }}</span>
                        </p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-orange-100">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-4 text-gray-900">Your Listings</h3>

                        <div v-if="listings.length === 0" class="text-center py-8 text-gray-500">
                            You haven't created any listings yet. Click "Create New Listing" to get started!
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div
                                v-for="listing in listings"
                                :key="listing.id"
                                class="border border-orange-200 rounded-lg p-4 hover:shadow-lg transition bg-gradient-to-br from-white to-orange-50"
                            >
                                <h4 class="font-semibold text-lg mb-2 text-gray-900">{{ listing.title }}</h4>
                                <p class="text-gray-600 mb-3">{{ listing.description }}</p>
                                
                                <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
                                    <div>
                                        <span class="text-gray-500">Location:</span>
                                        <span class="ml-1 font-medium text-gray-700">{{ listing.location }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Rooms:</span>
                                        <span class="ml-1 font-medium text-gray-700">{{ listing.rooms }}</span>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center pt-3 border-t border-orange-200">
                                    <span class="text-xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                                        ₱{{ listing.price }}/month
                                    </span>
                                    <button
                                        @click="deleteListing(listing.id)"
                                        class="px-3 py-1 bg-gradient-to-r from-red-500 to-red-600 text-white rounded hover:from-red-600 hover:to-red-700 text-sm shadow-sm transition"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer -->
<footer class="bg-gray-900 text-white py-6 mt-20">
    <div class="text-center">
        <p>&copy; 2024 Your Name. All rights reserved.</p>
    </div>
</footer>
        </div>
    </AuthenticatedLayout>
</template>