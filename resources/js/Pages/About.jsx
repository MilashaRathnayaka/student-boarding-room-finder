import React from "react";
import { Head, Link } from "@inertiajs/react";

export default function About() {
    const features = [
        {
            icon: "⌂",
            title: "Wide Choices",
            description: "Boarding houses, rooms and apartments."
        },
        {
            icon: "⌕",
            title: "Easy Search",
            description: "Find places by location, price and facilities."
        },
        {
            icon: "✓",
            title: "Safe & Secure",
            description: "Verified listings for a trusted experience."
        },
        {
            icon: "☆",
            title: "Reviews & Ratings",
            description: "Read reviews and ratings from other users."
        }
    ];

    const steps = [
        {
            number: "01",
            icon: "⌕",
            title: "Search",
            description: "Find accommodation by your needs."
        },
        {
            number: "02",
            icon: "☷",
            title: "Choose",
            description: "Compare and select a suitable place."
        },
        {
            number: "03",
            icon: "✓",
            title: "Book",
            description: "Contact the owner and submit a booking request."
        }
    ];

    return (
        <>
            <Head title="About Us - StayFinder" />

            <div className="w-full bg-[#F4F7FA] text-[#263746]">

                {/* Breadcrumb */}
                <div className="bg-white px-6 py-3 border-b">
                    <div className="max-w-6xl mx-auto text-sm text-gray-500">
                        <Link href="/" className="hover:text-[#4682A9]">
                            Home
                        </Link>
                        <span className="mx-3">›</span>
                        <span className="text-[#263746] font-semibold">
                            About Us
                        </span>
                    </div>
                </div>

                {/* 1. Hero Section */}
                <section
                    className="relative bg-cover bg-center py-20 px-6 text-center text-white"
                    style={{
                        backgroundImage:
                            "linear-gradient(rgba(20,45,65,0.75), rgba(20,45,65,0.75)), url('/images/about-hero.jpg')"
                    }}
                >
                    <div className="max-w-3xl mx-auto">
                        <p className="text-sm font-bold tracking-[4px] mb-4">
                            ABOUT US
                        </p>

                        <h1 className="text-4xl md:text-5xl font-bold mb-5">
                            About StayFinder
                        </h1>

                        <p className="text-lg md:text-xl leading-relaxed">
                            Your trusted platform to find, compare and book
                            accommodation across Sri Lanka.
                        </p>
                    </div>
                </section>

                {/* 2. Who We Are */}
                <section className="py-14 px-6 bg-white">
                    <div className="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">

                        <div>
                            <img
                                src="/images/about-stay.jpg"
                                alt="Accommodation"
                                className="w-full h-[260px] md:h-[300px] object-cover rounded-2xl"
                            />
                        </div>

                        <div>
                            <h2 className="text-3xl font-bold mb-4">
                                Who We Are
                            </h2>

                            <div className="w-16 h-1 bg-[#4682A9] rounded-full mb-5"></div>

                            <p className="text-gray-600 text-base md:text-lg leading-8">
                                StayFinder is an online accommodation
                                discovery platform designed to help people
                                find suitable places to stay anywhere in
                                Sri Lanka.
                            </p>

                            <p className="text-gray-600 text-base md:text-lg leading-8 mt-4">
                                Whether you are a student, working
                                professional, family or traveller,
                                StayFinder helps you discover boarding
                                houses, rooms and apartments that match
                                your needs and budget.
                            </p>
                        </div>
                    </div>
                </section>

                {/* 3. Mission & Vision */}
                <section className="py-12 px-6 bg-[#E8F2F9]">
                    <div className="max-w-6xl mx-auto grid md:grid-cols-2 gap-7">

                        <div className="bg-white rounded-2xl p-7 flex items-center gap-6 shadow-sm">
                            <div className="text-5xl text-[#4682A9]">
                                🎯
                            </div>

                            <div>
                                <h3 className="text-xl font-bold mb-2">
                                    Our Mission
                                </h3>
                                <p className="text-gray-600 leading-6">
                                    To make finding accommodation simple,
                                    accessible and convenient.
                                </p>
                            </div>
                        </div>

                        <div className="bg-white rounded-2xl p-7 flex items-center gap-6 shadow-sm">
                            <div className="text-5xl text-[#4682A9]">
                                👁
                            </div>

                            <div>
                                <h3 className="text-xl font-bold mb-2">
                                    Our Vision
                                </h3>
                                <p className="text-gray-600 leading-6">
                                    To become a trusted accommodation
                                    platform across Sri Lanka.
                                </p>
                            </div>
                        </div>

                    </div>
                </section>

                {/* 4. Why Choose StayFinder */}
                <section className="py-14 px-6 bg-white">
                    <div className="max-w-6xl mx-auto">

                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold">
                                Why Choose StayFinder?
                            </h2>
                            <div className="w-16 h-1 bg-[#4682A9] rounded-full mx-auto mt-4"></div>
                        </div>

                        <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
                            {features.map((feature, index) => (
                                <div
                                    key={index}
                                    className="text-center p-5 border-r border-gray-100 last:border-r-0"
                                >
                                    <div className="w-14 h-14 rounded-xl bg-[#E3F0F9] text-[#4682A9] flex items-center justify-center text-4xl font-bold mx-auto mb-4">
                                        {feature.icon}
                                    </div>

                                    <h3 className="font-bold text-lg mb-2">
                                        {feature.title}
                                    </h3>

                                    <p className="text-gray-500 text-sm leading-6">
                                        {feature.description}
                                    </p>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* 5. How It Works */}
                <section className="py-14 px-6 bg-[#E8F2F9]">
                    <div className="max-w-6xl mx-auto">

                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold">
                                How It Works
                            </h2>
                            <div className="w-16 h-1 bg-[#4682A9] rounded-full mx-auto mt-4"></div>
                        </div>

                        <div className="grid md:grid-cols-3 gap-7">
                            {steps.map((step, index) => (
                                <div
                                    key={step.number}
                                    className="relative bg-white rounded-xl p-7 flex items-center gap-5 shadow-sm"
                                >
                                    <div className="absolute -top-3 left-5 w-9 h-9 rounded-full bg-[#4682A9] text-white flex items-center justify-center text-sm font-bold">
                                        {step.number}
                                    </div>

                                    <div className="text-4xl text-[#4682A9] mt-3">
                                        {step.icon}
                                    </div>

                                    <div className="mt-3">
                                        <h3 className="font-bold text-lg mb-1">
                                            {step.title}
                                        </h3>

                                        <p className="text-gray-500 text-sm leading-6">
                                            {step.description}
                                        </p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* 6. Our Commitment */}
                <section className="py-12 px-6 bg-white">
                    <div className="max-w-5xl mx-auto text-center">
                        <div className="flex flex-col md:flex-row items-center justify-center gap-5">
                            <div className="text-5xl">🤝</div>

                            <h2 className="text-3xl font-bold">
                                Our Commitment
                            </h2>
                        </div>

                        <p className="text-gray-600 text-base md:text-lg leading-8 mt-5 max-w-3xl mx-auto">
                            We are committed to providing a simple,
                            reliable and user-friendly platform to help
                            everyone find the right place to stay.
                        </p>
                    </div>
                </section>

                {/* 7. Call To Action */}
                <section className="bg-[#4682A9] text-white py-14 px-6">
                    <div className="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-7">

                        <div className="text-center md:text-left">
                            <h2 className="text-3xl md:text-4xl font-bold mb-3">
                                Find Your Perfect Stay
                            </h2>

                            <p className="text-blue-50">
                                Explore, compare and book accommodation
                                across Sri Lanka today.
                            </p>
                        </div>

                        <Link
                            href="/locations"
                            className="bg-white text-[#4682A9] px-7 py-3 rounded-lg font-bold hover:bg-gray-100 transition whitespace-nowrap"
                        >
                            Explore Locations →
                        </Link>
                    </div>
                </section>

            </div>
        </>
    );
}