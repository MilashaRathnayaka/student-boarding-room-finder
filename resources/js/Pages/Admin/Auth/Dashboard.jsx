
import React from 'react';
import { Head, Link } from '@inertiajs/react';

export default function Dashboard({ statistics, adminUsername }) {

    const menuItems = [
    {
        name: 'Dashboard',
        href: '/admin/dashboard',
        icon: '▦',
    },
    {
        name: 'Students',
        href: '/admin/students',
        icon: '♙',
    },
    {
        name: 'Owners',
        href: '/admin/owners',
        icon: '♧',
    },
    {
        name: 'Pending Owners',
        href: '/admin/pending-owners',
        icon: '◷',
    },
    {
        name: 'Pending Accommodations',
        href: '/admin/pending-boardings',
        icon: '⌂',
    },
    {
        name: 'Approved Accommodations',
        href: '/admin/approved-boardings',
        icon: '✓',
    },
    {
        name: 'Bookings',
        href: '/admin/bookings',
        icon: '▤',
    },
    {
        name: 'Contact Messages',
        href: '/admin/contact-messages',
        icon: '✉',
    },
];

const statisticCards = [
    {
        title: 'Total Students',
        value: statistics.students,
        icon: '♙',
        color: 'bg-blue-500/15 text-blue-300',
    },
    {
        title: 'Total Owners',
        value: statistics.owners,
        icon: '♧',
        color: 'bg-purple-500/15 text-purple-300',
    },
    {
        title: 'Accommodations',
        value: statistics.boardings,
        icon: '⌂',
        color: 'bg-cyan-500/15 text-cyan-300',
    },
    {
        title: 'Total Bookings',
        value: statistics.bookings,
        icon: '▤',
        color: 'bg-amber-500/15 text-amber-300',
    },
    {
        title: 'Pending Owners',
        value: statistics.pendingOwners,
        icon: '◷',
        color: 'bg-orange-500/15 text-orange-300',
    },
    {
        title: 'Pending Accommodations',
        value: statistics.pendingBoardings,
        icon: '⌂',
        color: 'bg-red-500/15 text-red-300',
    },
];
    return (
        <>
            <Head title="Admin Dashboard | StayFinder" />

            <div className="flex min-h-screen bg-[#0F1B30] text-white">

                {/* Sidebar */}
                <aside className="hidden w-64 shrink-0 flex-col border-r border-white/10 bg-[#172B4D] lg:flex">

                    <div className="border-b border-white/10 px-6 py-7">
                        <h1 className="text-2xl font-bold">
                            StayFinder
                        </h1>
                        <p className="mt-1 text-xs tracking-widest text-[#A7C7E7]">
                            ADMIN PANEL
                        </p>
                    </div>

                    <div className="px-4 py-6">

                        <p className="mb-4 px-3 text-xs font-semibold tracking-widest text-gray-400">
                            MAIN MENU
                        </p>

                        <nav className="space-y-2">

                            {menuItems.map((item) => (

                                <Link
                                    key={item.name}
                                    href={item.href}
                                    className={`flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition ${
                                        item.name === 'Dashboard'
                                            ? 'bg-[#4682A9] font-semibold text-white'
                                            : 'text-gray-300 hover:bg-[#263B5E] hover:text-white'
                                    }`}
                                >
                                    <span className="text-lg">{item.icon}</span>
                                    {item.name}
                                </Link>

                            ))}

                        </nav>

                    </div>

                    <div className="mt-auto border-t border-white/10 p-4">

                        <Link
                            href="/admin/login"
                            className="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-red-300 transition hover:bg-red-500/10"
                        >
                            <span>↪</span>
                            Admin Logout
                        </Link>

                    </div>

                </aside>

                {/* Main Content */}
                <main className="min-w-0 flex-1">

                    {/* Top Navbar */}
                    <header className="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#172B4D] px-5 py-5 md:px-8">

                        <div>
                            <h2 className="text-xl font-bold">
                                Dashboard Overview
                            </h2>
                            <p className="mt-1 text-sm text-gray-400">
                                Welcome to StayFinder Administration
                            </p>
                        </div>

                        <div className="flex items-center gap-3">

                            <div className="flex h-10 w-10 items-center justify-center rounded-full bg-[#4682A9] font-bold">
                                A
                            </div>

                            <div>
                                <p className="text-sm font-semibold">
                                     {adminUsername || 'Administrator'}
                                </p>
                                <p className="text-xs text-gray-400">
                                    Admin Account
                                </p>
                            </div>

                        </div>

                    </header>

                    {/* Dashboard Body */}
                    <div className="p-5 md:p-8">

                        {/* Welcome */}
                        <div className="mb-8 rounded-2xl border border-white/10 bg-gradient-to-r from-[#263B5E] to-[#172B4D] p-6">

                            <p className="text-sm font-medium text-[#A7C7E7]">
                                ADMINISTRATION PORTAL
                            </p>

                            <h1 className="mt-2 text-2xl font-bold md:text-3xl">
                                Welcome to StayFinder!
                            </h1>

                            <p className="mt-2 text-sm text-gray-300">
                                Manage users, accommodation listings and bookings from one place.
                            </p>

                        </div>

                        {/* Statistics */}
                        <div className="mb-8">

                            <h3 className="mb-5 text-lg font-bold">
                                System Overview
                            </h3>

                            <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                                {statisticCards.map((item) => (

                                    <div
                                        key={item.title}
                                        className="rounded-xl border border-white/10 bg-[#172B4D] p-5 transition hover:-translate-y-1 hover:border-[#4682A9]"
                                    >

                                        <div className="flex items-center justify-between">

                                            <p className="text-sm text-gray-400">
                                                {item.title}
                                            </p>

                                            <span className={`flex h-11 w-11 items-center justify-center rounded-lg text-xl ${item.color}`}>
                                                {item.icon}
                                            </span>

                                        </div>

                                        <h4 className="mt-5 text-3xl font-bold">
                                            {item.value}
                                        </h4>

                                        <p className="mt-2 text-xs text-gray-500">
                                             Live database statistics
                                        </p>

                                    </div>

                                ))}

                            </div>

                        </div>

                        {/* Management Sections */}
                        <div className="mb-8">

                            <h3 className="mb-5 text-lg font-bold">
                                Quick Management
                            </h3>

                            <div className="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                                {[
                                    {
                                        title: 'Manage Students',
                                        description: 'View and manage registered students.',
                                        href: '/admin/students',
                                        icon: '♙',
                                    },
                                    {
                                        title: 'Manage Owners',
                                        description: 'Review and manage accommodation owners.',
                                        href: '/admin/owners',
                                        icon: '♧',
                                    },
                                    {
                                        title: 'Accommodation Approvals',
                                        description: 'Review pending accommodation listings.',
                                        href: '/admin/pending-boardings',
                                        icon: '⌂',
                                    },
                                    {
                                        title: 'Booking Management',
                                        description: 'View and manage booking records.',
                                        href: '/admin/bookings',
                                        icon: '▤',
                                    },
                                    {
                                        title: 'Approved Listings',
                                        description: 'View approved accommodation listings.',
                                        href: '/admin/approved-boardings',
                                        icon: '✓',
                                    },
                                    {
                                        title: 'Contact Messages',
                                        description: 'View messages sent by website users.',
                                        href: '/admin/contact-messages',
                                        icon: '✉',
                                    },
                                ].map((item) => (

                                    <Link
                                        key={item.title}
                                        href={item.href}
                                        className="group rounded-xl border border-white/10 bg-[#172B4D] p-5 transition hover:border-[#4682A9] hover:bg-[#263B5E]"
                                    >

                                        <div className="flex items-center justify-between">

                                            <span className="flex h-12 w-12 items-center justify-center rounded-lg bg-[#263B5E] text-2xl text-[#A7C7E7] transition group-hover:bg-[#4682A9] group-hover:text-white">
                                                {item.icon}
                                            </span>

                                            <span className="text-xl text-gray-400 transition group-hover:translate-x-1 group-hover:text-white">
                                                →
                                            </span>

                                        </div>

                                        <h4 className="mt-5 font-semibold">
                                            {item.title}
                                        </h4>

                                        <p className="mt-2 text-sm text-gray-400">
                                            {item.description}
                                        </p>

                                    </Link>

                                ))}

                            </div>

                        </div>

                        {/* Footer */}
                        <footer className="border-t border-white/10 pt-6 text-center text-xs text-gray-500">
                            © {new Date().getFullYear()} StayFinder. Admin Dashboard.
                        </footer>

                    </div>

                </main>

            </div>
        </>
    );
}
