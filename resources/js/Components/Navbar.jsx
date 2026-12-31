import { Link } from '@inertiajs/react';

export default function Navbar() {
    return (
        <nav className="relative z-20 flex items-center justify-between bg-[#4682A9] px-6 py-5 text-white md:px-12">
            <Link href="/react-test" className="text-2xl font-bold tracking-wide">
                Stay<span className="text-[#DCEAF3]">Finder.</span>
            </Link>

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

    );
}