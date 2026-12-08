
import React, { useState } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login() {

    const { data, setData, post, processing, errors } = useForm({
        username: '',
        password: '',
    });

    const [showPassword, setShowPassword] = useState(false);

    const handleSubmit = (e) => {
        e.preventDefault();

        post('/admin/login');
    };

    return (
        <>
            <Head title="Admin Login | StayFinder" />

            <div className="flex min-h-screen items-center justify-center bg-[#0F1B30] px-4 py-10">

                <div className="w-full max-w-md">

                    {/* Logo */}
                    <div className="mb-8 text-center">

                        <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#263B5E] shadow-lg">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="32"
                                height="32"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="white"
                                strokeWidth="1.8"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            >
                                <path d="M3 10 12 3l9 7" />
                                <path d="M5 9v12h14V9" />
                                <path d="M9 21v-7h6v7" />
                            </svg>
                        </div>

                        <h1 className="mt-5 text-3xl font-bold text-white">
                            StayFinder
                        </h1>

                        <p className="mt-2 text-sm tracking-widest text-[#A7C7E7]">
                            ADMINISTRATION PORTAL
                        </p>

                    </div>

                    {/* Login Card */}
                    <div className="rounded-2xl border border-white/10 bg-[#172B4D] p-8 shadow-2xl">

                        <div className="mb-7">

                            <h2 className="text-2xl font-bold text-white">
                                Admin Login
                            </h2>

                            <p className="mt-2 text-sm text-gray-400">
                                Sign in to access your administration dashboard.
                            </p>

                        </div>

                        {/* Error Message */}
                        {errors.username && (
                            <div className="mb-4 rounded-lg border border-red-400/20 bg-red-500/10 p-3 text-sm text-red-300">
                                {errors.username}
                            </div>
                        )}

                        {/* Login Form */}
                        <form onSubmit={handleSubmit}>

                            {/* Username */}
                            <div className="mb-5">

                                <label className="mb-2 block text-sm font-medium text-gray-200">
                                    Username
                                </label>

                                <input
                                    type="text"
                                    value={data.username}
                                    onChange={(e) => setData('username', e.target.value)}
                                    placeholder="Enter admin username"
                                    autoComplete="username"
                                    required
                                    className="w-full rounded-lg border border-white/10 bg-[#263B5E] px-4 py-3 text-white outline-none transition placeholder:text-gray-400 focus:border-[#4682A9] focus:ring-2 focus:ring-[#4682A9]/20"
                                />

                            </div>

                            {/* Password */}
                            <div className="mb-6">

                                <label className="mb-2 block text-sm font-medium text-gray-200">
                                    Password
                                </label>

                                <div className="relative">

                                    <input
                                        type={showPassword ? 'text' : 'password'}
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        placeholder="Enter your password"
                                        autoComplete="current-password"
                                        required
                                        className="w-full rounded-lg border border-white/10 bg-[#263B5E] px-4 py-3 pr-20 text-white outline-none transition placeholder:text-gray-400 focus:border-[#4682A9] focus:ring-2 focus:ring-[#4682A9]/20"
                                    />

                                    <button
                                        type="button"
                                        onClick={() => setShowPassword(!showPassword)}
                                        className="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#A7C7E7] hover:text-white"
                                    >
                                        {showPassword ? 'Hide' : 'Show'}
                                    </button>

                                </div>

                                {errors.password && (
                                    <p className="mt-2 text-sm text-red-400">
                                        {errors.password}
                                    </p>
                                )}

                            </div>

                            {/* Login Button */}
                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full rounded-lg bg-[#4682A9] py-3 font-semibold text-white shadow-lg transition hover:bg-[#5796BD] disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {processing ? 'Signing in...' : 'Sign In to Dashboard'}
                            </button>

                        </form>

                        <div className="mt-7 border-t border-white/10 pt-5 text-center">

                            <p className="text-xs text-gray-400">
                                Authorized administrators only.
                            </p>

                        </div>

                    </div>

                    {/* Back to Website */}
                    <div className="mt-6 text-center">

                        <Link
                            href="/"
                            className="text-sm text-[#A7C7E7] transition hover:text-white"
                        >
                            ← Back to StayFinder Website
                        </Link>

                    </div>

                    <p className="mt-8 text-center text-xs text-gray-500">
                        © {new Date().getFullYear()} StayFinder. All rights reserved.
                    </p>

                </div>

            </div>
        </>
    );
}
