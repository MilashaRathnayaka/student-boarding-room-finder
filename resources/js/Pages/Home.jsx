import { Link } from '@inertiajs/react';
export default function Home() {
    return (
        <div className="min-h-screen bg-[#F4F7FA]">


            {/* Navigation Bar */}
            <nav className="flex items-center justify-between bg-[#4682A9] px-6 py-5 text-white md:px-12">

                <h1 className="text-2xl font-bold tracking-wide">
                    Stay<span className="text-[#DCEAF3]">Finder.</span>
                </h1>

                <div className="hidden items-center gap-8 text-sm md:flex">

                    <Link href="/react-test" className="font-semibold text-white">
                        Home
                    </Link>

                    <Link href="/locations" className="text-blue-50 hover:text-white">
                        Explore Locations
                    </Link>

                    <a href="#" className="text-blue-50 hover:text-white">
                        About Us
                    </a>

                    <a href="#" className="text-blue-50 hover:text-white">
                        Contact
                    </a>

                </div>

                <div className="flex items-center gap-3">
                    <Link
                        href="/owner/login"
                        className="hidden text-sm hover:text-white sm:block"
                    >
                        Login
                    </Link>

                    <Link
                        href="/owner/register"
                        className="rounded-md bg-white px-5 py-2.5 text-sm font-semibold text-[#4682A9] hover:bg-[#E5EEF5]"
                    >
                        Sign Up
                    </Link>
                </div>

            </nav>


            {/* Hero Section */}
            <section
                className="relative flex min-h-[620px] items-center justify-center bg-cover bg-center px-6 py-24 text-center"
                style={{
                    backgroundImage: "linear-gradient(rgba(15, 35, 55, 0.60), rgba(15, 35, 55, 0.60)), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=2000')"
                }}
            >
                <div className="relative z-10 w-full max-w-5xl text-white">

                    <p className="mb-5 text-sm font-semibold uppercase tracking-[4px]">
                        Discover Your Next Stay
                    </p>

                    <h2 className="mx-auto max-w-4xl text-4xl font-bold leading-tight md:text-6xl">
                        Find Your Perfect
                        <span className="block">Place to Stay.</span>
                    </h2>

                    <p className="mx-auto mt-6 max-w-2xl text-base leading-7 text-white/90 md:text-lg">
                        Explore comfortable rooms, beautiful apartments and
                        amazing accommodation across Sri Lanka.
                    </p>

                    {/* Search Box */}
                    <div className="mx-auto mt-12 flex max-w-5xl flex-col gap-3 rounded-2xl bg-white p-4 text-left shadow-2xl md:flex-row md:items-center">

                        <div className="flex-1 px-3 py-2">
                            <label className="mb-2 block text-xs font-bold uppercase tracking-wider text-gray-500">
                                Location
                            </label>
                            <input
                                type="text"
                                placeholder="Enter city, district or province"
                                className="w-full border-0 bg-transparent text-sm text-gray-800 outline-none"
                            />
                        </div>

                        <div className="hidden h-12 w-px bg-gray-200 md:block"></div>

                        <div className="flex-1 px-3 py-2">
                            <label className="mb-2 block text-xs font-bold uppercase tracking-wider text-gray-500">
                                Accommodation Type
                            </label>
                            <select className="w-full border-0 bg-transparent text-sm text-gray-700 outline-none">
                                <option>All Accommodation</option>
                                <option>Boarding House</option>
                                <option>Private Room</option>
                                <option>Apartment</option>
                                <option>House</option>
                                <option>Hostel</option>
                                <option>Annex</option>
                            </select>
                        </div>

                        <button
                            type="button"
                            className="rounded-xl bg-[#4682A9] px-9 py-4 font-semibold text-white transition hover:bg-[#356B91]"
                        >
                            Search Stays
                        </button>
                    </div>

                    <p className="mt-6 text-sm text-white/80">
                        Find the right place for your lifestyle and budget.
                    </p>

                </div>
            </section>


            {/* Accommodation Categories Section */}
            <section className="bg-[#F4F7FA] px-6 py-20 md:px-12">

                <div className="mx-auto max-w-7xl">

                    <div className="mb-12 text-center">
                        <p className="mb-3 text-sm font-bold uppercase tracking-[3px] text-[#4682A9]">
                            Explore Accommodation
                        </p>

                        <h2 className="text-3xl font-bold text-[#263746] md:text-4xl">
                            Find Your Perfect Stay
                        </h2>

                        <p className="mx-auto mt-4 max-w-2xl text-gray-600">
                            Explore different types of accommodation and find
                            the perfect place that suits your needs.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                        {/* Boarding Houses */}
                        <div className="group relative h-64 overflow-hidden rounded-2xl shadow-md">
                            <img
                                src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800"
                                alt="Boarding Houses"
                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <h3 className="absolute bottom-6 left-6 text-xl font-bold text-white">
                                Boarding Houses
                            </h3>
                        </div>

                        {/* Private Rooms */}
                        <div className="group relative h-64 overflow-hidden rounded-2xl shadow-md">
                            <img
                                src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800"
                                alt="Private Rooms"
                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <h3 className="absolute bottom-6 left-6 text-xl font-bold text-white">
                                Private Rooms
                            </h3>
                        </div>

                        {/* Apartments */}
                        <div className="group relative h-64 overflow-hidden rounded-2xl shadow-md">
                            <img
                                src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=800"
                                alt="Apartments"
                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <h3 className="absolute bottom-6 left-6 text-xl font-bold text-white">
                                Apartments
                            </h3>
                        </div>

                        {/* Houses */}
                        <div className="group relative h-64 overflow-hidden rounded-2xl shadow-md">
                            <img
                                src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800"
                                alt="Houses"
                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <h3 className="absolute bottom-6 left-6 text-xl font-bold text-white">
                                Houses
                            </h3>
                        </div>

                        {/* Hostels */}
                        <div className="group relative h-64 overflow-hidden rounded-2xl shadow-md">
                            <img
                                src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800"
                                alt="Hostels"
                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <h3 className="absolute bottom-6 left-6 text-xl font-bold text-white">
                                Hostels
                            </h3>
                        </div>

                        {/* Annexes */}
                        <div className="group relative h-64 overflow-hidden rounded-2xl shadow-md">
                            <img
                                src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800"
                                alt="Annexes"
                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <h3 className="absolute bottom-6 left-6 text-xl font-bold text-white">
                                Annexes
                            </h3>
                        </div>

                    </div>
                </div>
            </section>

            {/* Featured Accommodations Section */}
            <section className="bg-white px-6 py-20 md:px-12">

                <div className="mx-auto max-w-7xl">

                    {/* Section Heading */}
                    <div className="mb-12 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                        <div>
                            <p className="mb-3 text-sm font-bold uppercase tracking-[3px] text-[#4682A9]">
                                Handpicked Properties
                            </p>

                            <h2 className="text-3xl font-bold text-[#263746] md:text-4xl">
                                Featured Accommodations
                            </h2>

                            <p className="mt-4 text-gray-600">
                                Discover some of our popular places to stay.
                            </p>
                        </div>

                        <a
                            href="#"
                            className="font-semibold text-[#4682A9] hover:text-[#263746]"
                        >
                            View All Properties →
                        </a>
                    </div>

                    {/* Accommodation Cards */}
                    <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">

                        {/* Property 1 */}
                        <div className="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition hover:-translate-y-1 hover:shadow-xl">

                            <div className="relative h-60 overflow-hidden">
                                <img
                                    src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900"
                                    alt="Modern Apartment"
                                    className="h-full w-full object-cover transition duration-500 hover:scale-110"
                                />

                                <span className="absolute left-4 top-4 rounded-full bg-[#4682A9] px-4 py-2 text-xs font-semibold text-white">
                                    Featured
                                </span>
                            </div>

                            <div className="p-5">

                                <div className="mb-3 flex items-center justify-between">
                                    <span className="text-sm text-gray-500">
                                        Apartment
                                    </span>
                                    <span className="text-sm font-semibold text-yellow-500">
                                        ★ 4.8
                                    </span>
                                </div>

                                <h3 className="text-xl font-bold text-[#263746]">
                                    Modern Luxury Apartment
                                </h3>

                                <p className="mt-2 text-sm text-gray-500">
                                    📍 Colombo, Sri Lanka
                                </p>

                                <div className="my-5 border-t border-gray-100"></div>

                                <div className="flex items-center justify-between">
                                    <p className="text-lg font-bold text-[#4682A9]">
                                        Rs. 8,500
                                        <span className="text-xs font-normal text-gray-500">
                                            / Night
                                        </span>
                                    </p>

                                    <button className="rounded-lg bg-[#4682A9] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#356B91]">
                                        View Details
                                    </button>
                                </div>

                            </div>
                        </div>

                        {/* Property 2 */}
                        <div className="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition hover:-translate-y-1 hover:shadow-xl">

                            <div className="relative h-60 overflow-hidden">
                                <img
                                    src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=900"
                                    alt="Family House"
                                    className="h-full w-full object-cover transition duration-500 hover:scale-110"
                                />

                                <span className="absolute left-4 top-4 rounded-full bg-[#4682A9] px-4 py-2 text-xs font-semibold text-white">
                                    Featured
                                </span>
                            </div>

                            <div className="p-5">

                                <div className="mb-3 flex items-center justify-between">
                                    <span className="text-sm text-gray-500">
                                        House
                                    </span>
                                    <span className="text-sm font-semibold text-yellow-500">
                                        ★ 4.9
                                    </span>
                                </div>

                                <h3 className="text-xl font-bold text-[#263746]">
                                    Spacious Family House
                                </h3>

                                <p className="mt-2 text-sm text-gray-500">
                                    📍 Kandy, Sri Lanka
                                </p>

                                <div className="my-5 border-t border-gray-100"></div>

                                <div className="flex items-center justify-between">
                                    <p className="text-lg font-bold text-[#4682A9]">
                                        Rs. 65,000
                                        <span className="text-xs font-normal text-gray-500">
                                            / Month
                                        </span>
                                    </p>

                                    <button className="rounded-lg bg-[#4682A9] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#356B91]">
                                        View Details
                                    </button>
                                </div>

                            </div>
                        </div>

                        {/* Property 3 */}
                        <div className="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition hover:-translate-y-1 hover:shadow-xl">

                            <div className="relative h-60 overflow-hidden">
                                <img
                                    src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900"
                                    alt="Private Room"
                                    className="h-full w-full object-cover transition duration-500 hover:scale-110"
                                />

                                <span className="absolute left-4 top-4 rounded-full bg-[#4682A9] px-4 py-2 text-xs font-semibold text-white">
                                    Popular
                                </span>
                            </div>

                            <div className="p-5">

                                <div className="mb-3 flex items-center justify-between">
                                    <span className="text-sm text-gray-500">
                                        Private Room
                                    </span>
                                    <span className="text-sm font-semibold text-yellow-500">
                                        ★ 4.7
                                    </span>
                                </div>

                                <h3 className="text-xl font-bold text-[#263746]">
                                    Comfortable Private Room
                                </h3>

                                <p className="mt-2 text-sm text-gray-500">
                                    📍 Anuradhapura, Sri Lanka
                                </p>

                                <div className="my-5 border-t border-gray-100"></div>

                                <div className="flex items-center justify-between">
                                    <p className="text-lg font-bold text-[#4682A9]">
                                        Rs. 25,000
                                        <span className="text-xs font-normal text-gray-500">
                                            / Month
                                        </span>
                                    </p>

                                    <button className="rounded-lg bg-[#4682A9] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#356B91]">
                                        View Details
                                    </button>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </section>


            {/* Welcome Section */}
            <section className="px-6 py-16 text-center md:py-20">

                <p className="mb-3 text-sm font-bold uppercase tracking-[3px] text-[#4682A9]">
                    Your Journey Starts Here
                </p>

                <h2 className="text-3xl font-bold text-[#263746] md:text-4xl">
                    Find a Place That Feels Like Home
                </h2>

                <p className="mx-auto mt-5 max-w-2xl leading-7 text-gray-600">
                    From comfortable rooms to beautiful apartments,
                    discover accommodation that matches your lifestyle
                    and budget.
                </p>

            </section>

        </div>
    );
}
