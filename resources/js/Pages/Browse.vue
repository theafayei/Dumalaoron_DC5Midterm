<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    listings: Array
});
</script>

<template>
    <Head title="Browse Listings" />

    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-red-50 to-rose-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-orange-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center">
                        <Link :href="route('browse')">
                            <ApplicationLogo class="h-10 w-10" />
                        </Link>
                        <Link :href="route('browse')" class="ml-3 text-xl font-bold text-gray-900">
                            Yíjū Rooms
                        </Link>
                    </div>
                    <div class="flex gap-4">
                        <Link
                            :href="route('login')"
                            class="px-4 py-2 text-gray-700 hover:text-orange-600 font-medium transition"
                        >
                            Log in
                        </Link>
                        <Link
                            :href="route('register')"
                            class="px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg hover:from-orange-600 hover:to-red-600 font-medium shadow-md transition"
                        >
                            Sign up
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Listings -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Available Listings</h1>

            <div v-if="listings.length === 0" class="text-center py-12">
                <p class="text-gray-500 text-lg">No listings available at the moment.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="listing in listings"
                    :key="listing.id"
                    class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition border border-orange-100"
                >
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">
                            {{ listing.title }}
                        </h3>
                        <p class="text-gray-600 mb-4">{{ listing.description }}</p>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-gray-700">
                                <span class="font-semibold mr-2 text-orange-600">📍</span>
                                {{ listing.location }}
                            </div>
                            <div class="flex items-center text-gray-700">
                                <span class="font-semibold mr-2 text-orange-600">🛏️</span>
                                {{ listing.rooms }} room{{ listing.rooms > 1 ? 's' : '' }}
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-orange-100">
                            <span class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                                ₱{{ listing.price }}/month
                            </span>
                            <span class="text-sm text-gray-500">
                                by {{ listing.user.name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>