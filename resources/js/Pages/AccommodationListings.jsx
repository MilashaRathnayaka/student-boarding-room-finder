
import React, { useMemo, useState } from 'react';
import { Head, Link } from '@inertiajs/react';

const sampleAccommodations = [
    {
        id: 1,
        title: 'Comfortable Student Boarding',
        category: 'Boarding',
        price: 15000,
        period: 'month',
        image: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',
        description: 'A comfortable and peaceful place for students.',
        facilities: ['Wi-Fi', 'Bed', 'Study Area'],
    },
    {
        id: 2,
        title: 'Modern Furnished Apartment',
        category: 'Apartment',
        price: 35000,
        period: 'month',
        image: 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
        description: 'Modern apartment with comfortable living space.',
        facilities: ['Kitchen', 'Wi-Fi', 'Parking'],
    },
    {
        id: 3,
        title: 'Private Single Room',
        category: 'Room',
        price: 12000,
        period: 'month',
        image: 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace',
        description: 'Private room with a peaceful environment.',
        facilities: ['Bed', 'Attached Bathroom', 'Wi-Fi'],
    },
    {
        id: 4,
        title: 'Family Residential House',
        category: 'House',
        price: 50000,
        period: 'month',
        image: 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c',
        description: 'Spacious house suitable for families.',
        facilities: ['Kitchen', 'Garden', 'Parking'],
    },
    {
        id: 5,
        title: 'Affordable Shared Boarding',
        category: 'Boarding',
        price: 10000,
        period: 'month',
        image: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304',
        description: 'Affordable shared accommodation.',
        facilities: ['Bed', 'Wi-Fi', 'Water'],
    },
    {
        id: 6,
        title: 'Luxury Private Apartment',
        category: 'Apartment',
        price: 45000,
        period: 'month',
        image: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0',
        description: 'Beautiful apartment with modern facilities.',
        facilities: ['Kitchen', 'AC', 'Parking'],
    },
];

export default function AccommodationListings({ city }) {

    const [search, setSearch] = useState('');
    const [category, setCategory] = useState('All');
    const [sort, setSort] = useState('default');

    const cityName = city
        .replace(/-/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());

    const filteredAccommodations = useMemo(() => {

        let results = sampleAccommodations.filter((item) => {

            const matchesSearch =
                item.title.toLowerCase().includes(search.toLowerCase()) ||
                item.description.toLowerCase().includes(search.toLowerCase()) ||
                item.facilities.some((facility) =>
                    facility.toLowerCase().includes(search.toLowerCase())
                );

            const matchesCategory =
                category === 'All' || item.category === category;

            return matchesSearch && matchesCategory;
        });

        if (sort === 'low') {
            results.sort((a, b) => a.price - b.price);
        } else if (sort === 'high') {
            results.sort((a, b) => b.price - a.price);
        }

        return results;

    }, [search, category, sort]);

    return (
        <>
            <Head title={`Accommodations in ${cityName}`} />

            <div className="min-h-screen bg-[#F4F7FA]">

                {/* Navbar */}
                <header className="bg-[#4682A9] px-6 py-5 text-white shadow-md">
                    <div className="mx-auto flex max-w-7xl items-center justify-between">

                        <Link
                            href="/locations"
                            className="font-semibold transition hover:text-[#A7C7E7]"
                        >
                            ← Back to Locations
                        </Link>

                        <h1 className="text-xl font-bold">
                            StayFinder
                        </h1>

                    </div>
                </header>

                <main className="mx-auto max-w-7xl px-6 py-10">

                    {/* Breadcrumb */}
                    <p className="text-sm text-gray-500">
                        Home / Locations / {cityName}
                    </p>

                    {/* Page Heading */}
                    <div className="mt-5">

                        <p className="text-sm font-semibold uppercase tracking-widest text-[#4682A9]">
                            Explore Accommodation
                        </p>

                        <h1 className="mt-2 text-3xl font-bold text-[#263746] md:text-4xl">
                            Accommodations in {cityName}
                        </h1>

                        <p className="mt-3 text-gray-600">
                            Find your ideal boarding place and accommodation
                            in {cityName}, Sri Lanka.
                        </p>

                    </div>

                    {/* Search and Filters */}
                    <div className="mt-8 rounded-2xl bg-white p-5 shadow-sm">

                        <div className="grid grid-cols-1 gap-4 md:grid-cols-3">

                            {/* Search */}
                            <div>
                                <label className="mb-2 block text-sm font-semibold text-[#263746]">
                                    Search Accommodation
                                </label>

                                <div className="flex items-center rounded-lg border border-gray-200 px-3">
                                    <span className="text-gray-400">⌕</span>

                                    <input
                                        type="text"
                                        value={search}
                                        onChange={(e) => setSearch(e.target.value)}
                                        placeholder="Search by name or facility..."
                                        className="w-full border-0 bg-transparent px-3 py-3 text-sm outline-none focus:ring-0"
                                    />
                                </div>
                            </div>

                            {/* Category Filter */}
                            <div>
                                <label className="mb-2 block text-sm font-semibold text-[#263746]">
                                    Accommodation Type
                                </label>

                                <select
                                    value={category}
                                    onChange={(e) => setCategory(e.target.value)}
                                    className="w-full rounded-lg border border-gray-200 px-3 py-3 text-sm outline-none focus:border-[#4682A9]"
                                >
                                    <option value="All">All Categories</option>
                                    <option value="Boarding">Boarding</option>
                                    <option value="Apartment">Apartment</option>
                                    <option value="House">House</option>
                                    <option value="Room">Room</option>
                                </select>
                            </div>

                            {/* Sorting */}
                            <div>
                                <label className="mb-2 block text-sm font-semibold text-[#263746]">
                                    Sort By Price
                                </label>

                                <select
                                    value={sort}
                                    onChange={(e) => setSort(e.target.value)}
                                    className="w-full rounded-lg border border-gray-200 px-3 py-3 text-sm outline-none focus:border-[#4682A9]"
                                >
                                    <option value="default">Default</option>
                                    <option value="low">Price: Low to High</option>
                                    <option value="high">Price: High to Low</option>
                                </select>
                            </div>

                        </div>

                    </div>

                    {/* Results Heading */}
                    <div className="mt-10 flex flex-wrap items-center justify-between gap-3">

                        <div>
                            <h2 className="text-xl font-bold text-[#263746]">
                                Available Accommodations
                            </h2>

                            <p className="mt-1 text-sm text-gray-500">
                                Explore places in {cityName}
                            </p>
                        </div>

                        <span className="rounded-full bg-[#E5EFF6] px-4 py-2 text-sm font-semibold text-[#4682A9]">
                            {filteredAccommodations.length} Results
                        </span>

                    </div>

                    {/* Accommodation Cards */}
                    <div className="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                        {filteredAccommodations.map((item) => (

                            <div
                                key={item.id}
                                className="overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                            >

                                {/* Image */}
                                <div className="relative h-52 overflow-hidden bg-gray-100">

                                    <img
                                        src={item.image}
                                        alt={item.title}
                                        className="h-full w-full object-cover transition duration-500 hover:scale-105"
                                    />

                                    <span className="absolute left-4 top-4 rounded-full bg-[#4682A9] px-3 py-1 text-xs font-semibold text-white">
                                        {item.category}
                                    </span>

                                </div>

                                {/* Card Content */}
                                <div className="p-5">

                                    <h3 className="text-lg font-bold text-[#263746]">
                                        {item.title}
                                    </h3>

                                    <p className="mt-2 text-sm text-gray-500">
                                        {item.description}
                                    </p>

                                    {/* Location */}
                                    <p className="mt-4 flex items-center gap-2 text-sm text-gray-600">
                                        <span className="text-[#4682A9]">📍</span>
                                        {cityName}, Sri Lanka
                                    </p>

                                    {/* Facilities */}
                                    <div className="mt-4 flex flex-wrap gap-2">

                                        {item.facilities.map((facility) => (
                                            <span
                                                key={facility}
                                                className="rounded-md bg-[#F0F4F7] px-2 py-1 text-xs text-gray-600"
                                            >
                                                {facility}
                                            </span>
                                        ))}

                                    </div>

                                    {/* Price and Button */}
                                    <div className="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">

                                        <div>
                                            <p className="text-xs text-gray-500">
                                                Monthly Price
                                            </p>

                                            <p className="mt-1 text-lg font-bold text-[#4682A9]">
                                                Rs. {item.price.toLocaleString('en-US')}
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            onClick={() => alert('Accommodation details page will be added in the next step.')}
                                            className="rounded-lg bg-[#4682A9] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#263746]"
                                        >
                                            View Details →
                                        </button>

                                    </div>

                                </div>

                            </div>

                        ))}

                    </div>

                    {/* No Results */}
                    {filteredAccommodations.length === 0 && (

                        <div className="mt-8 rounded-2xl bg-white p-10 text-center shadow-sm">

                            <h3 className="text-xl font-bold text-[#263746]">
                                No Accommodations Found
                            </h3>

                            <p className="mt-2 text-gray-500">
                                Try changing your search or filter options.
                            </p>

                            <button
                                type="button"
                                onClick={() => {
                                    setSearch('');
                                    setCategory('All');
                                    setSort('default');
                                }}
                                className="mt-5 rounded-lg bg-[#4682A9] px-5 py-2 text-sm font-semibold text-white hover:bg-[#263746]"
                            >
                                Clear Filters
                            </button>

                        </div>

                    )}

                    {/* Sample Data Notice */}
                    <p className="mt-10 text-center text-xs text-gray-400">
                        Sample accommodation listings for design and testing purposes.
                    </p>

                </main>

            </div>
        </>
    );
}
