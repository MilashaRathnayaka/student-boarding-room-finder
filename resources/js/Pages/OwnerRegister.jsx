
import React from "react";
import { Head, Link } from "@inertiajs/react";

export default function OwnerRegister() {
    return (
        <>
            <Head title="Owner Registration" />

            <div
                className="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat px-4 py-10"
                style={{ backgroundImage: "url('/images/owner-register-bg.jpg')" }}
            >
                <div className="absolute inset-0 bg-slate-900/35" />

                <div className="relative z-10 w-full max-w-lg bg-white/30 backdrop-blur-md border border-white/40 rounded-2xl shadow-2xl p-8">

                    <div className="text-center mb-8">
                        <h1 className="text-3xl font-bold text-gray-800">
                            Create Owner Account
                        </h1>

                        <p className="text-gray-500 mt-2">
                            Register with StayFinder and list your accommodation.
                        </p>
                    </div>

                    <form className="space-y-5">

                        <div>
                            <label className="block mb-2 font-medium">
                                Full Name
                            </label>
                            <input
                                type="text"
                                placeholder="Enter your full name"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>

                        <div>
                            <label className="block mb-2 font-medium">
                                Email Address
                            </label>
                            <input
                                type="email"
                                placeholder="Enter your email"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>

                        <div>
                            <label className="block mb-2 font-medium">
                                Phone Number
                            </label>
                            <input
                                type="tel"
                                placeholder="Enter your phone number"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>

                        <div>
                            <label className="block mb-2 font-medium">
                                Password
                            </label>
                            <input
                                type="password"
                                placeholder="Create a password"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>

                        <div>
                            <label className="block mb-2 font-medium">
                                Confirm Password
                            </label>
                            <input
                                type="password"
                                placeholder="Confirm your password"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>

                        <button
                            type="submit"
                            className="w-full bg-[#4682A9] hover:bg-[#356987] text-white font-semibold py-3 rounded-lg transition"
                        >
                            Create Account
                        </button>

                    </form>

                    <p className="text-center text-gray-600 mt-6">
                        Already have an account?{" "}
                        <Link
                            href="/owner/login"
                            className="text-[#4682A9] font-semibold"
                        >
                            Login
                        </Link>
                    </p>

                    <div className="text-center mt-4">
                        <Link
                            href="/"
                            className="text-sm text-gray-500 hover:underline"
                        >
                            Back to Home
                        </Link>
                    </div>

                </div>
            </div>
        </>
    );
}
