<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<template>
    <Head title="Yíjū Rooms - Find Your Perfect Place" />

    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-red-50 to-rose-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-orange-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center">
                        <ApplicationLogo class="h-10 w-10" />
                        <span class="ml-3 text-xl font-bold text-gray-900">Yíjū Rooms</span>
                    </div>
                    <div class="flex gap-4">
                        <Link
                            :href="route('browse')"
                            class="px-4 py-2 text-gray-700 hover:text-orange-600 font-medium transition"
                        >
                            Browse Listings
                        </Link>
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

        <!-- Hero Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl font-bold text-gray-900 mb-6">
                    Find Your Desired Dorm or Apartment
                </h1>
                <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                    Discover affordable and comfortable chinese styled rooms near you.<br/>
                    Start your search today!
                </p>
                <div class="flex gap-4 justify-center">
                    <Link
                        :href="route('browse')"
                        class="px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg hover:from-orange-600 hover:to-red-600 font-semibold text-lg shadow-lg transition transform hover:scale-105"
                    >
                        Browse Listings
                    </Link>
                    <Link
                        :href="route('register')"
                        class="px-8 py-3 bg-white text-orange-600 border-2 border-orange-500 rounded-lg hover:bg-orange-50 font-semibold text-lg shadow-md transition"
                    >
                        List Your Property
                    </Link>
                </div>
            </div>

            <!-- Features -->
            <div class="grid md:grid-cols-3 gap-8 mt-20">
                <div class="bg-white p-6 rounded-xl shadow-md border border-orange-100 hover:shadow-xl transition">
                    <div class="text-orange-600 text-4xl mb-4">合</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Quality Listings</h3>
                    <p class="text-gray-600">Browse verified dorms and apartments near you</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-orange-100 hover:shadow-xl transition">
                    <div class="text-orange-600 text-4xl mb-4">₱</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Affordable Prices</h3>
                    <p class="text-gray-600">Find accommodations that fit your budget</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border border-orange-100 hover:shadow-xl transition">
                    <div class="text-orange-600 text-4xl mb-4">˗ˏˋ⚡︎ˎˊ˗</div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Easy & Fast</h3>
                    <p class="text-gray-600">Simple search and booking process for anyone</p>
                </div>
            </div>
        </div>
<!-- Footer -->
<footer class="bg-gray-900 text-white py-6 mt-20">
    <div class="text-center">
        <p>Althea Faye Dumalaoron | BSIT 3 | DC5Midterm</p>
    </div>
</footer>
    </div>
</template>