import React from "react";
import { Head, Link, useForm } from "@inertiajs/react";
import Navbar from "../Components/Navbar";

export default function OwnerLogin() {
    const { data, setData, post, processing, errors } = useForm({
        email: "",
        password: "",
        remember: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post("/owner/login");
    };

    return (
        <>
            <Head title="Owner Login" />

            <Navbar />

            <div
                className="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat px-4 py-10"
                style={{
                    backgroundImage: "url('/images/owner-register-bg.jpg')",
                }}
            >
                <div className="absolute inset-0 bg-slate-900/35" />

                <div className="relative z-10 w-full max-w-lg bg-[#0f2942]/75 backdrop-blur-md border border-white/25 rounded-2xl shadow-2xl p-8">
                    <div className="text-center mb-8">
                        <h1 className="text-3xl font-bold text-white">
                            Welcome Back
                        </h1>

                        <p className="text-white/85 mt-2">
                            Login to your StayFinder owner account.
                        </p>
                    </div>

                    <form onSubmit={handleSubmit} className="space-y-5">
                        {/* Email */}
                        <div>
                            <label className="block mb-2 font-medium text-white">
                                Email Address
                            </label>

                            <input
                                type="email"
                                value={data.email}
                                onChange={(e) =>
                                    setData("email", e.target.value)
                                }
                                placeholder="Enter your email"
                                className="w-full border border-white/60 bg-white/15 text-white placeholder-white/75 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-white"
                            />

                            {errors.email && (
                                <p className="text-red-300 text-sm mt-1">
                                    {errors.email}
                                </p>
                            )}
                        </div>

                        {/* Password */}
                        <div>
                            <label className="block mb-2 font-medium text-white">
                                Password
                            </label>

                            <input
                                type="password"
                                value={data.password}
                                onChange={(e) =>
                                    setData("password", e.target.value)
                                }
                                placeholder="Enter your password"
                                className="w-full border border-white/60 bg-white/15 text-white placeholder-white/75 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-white"
                            />

                            {errors.password && (
                                <p className="text-red-300 text-sm mt-1">
                                    {errors.password}
                                </p>
                            )}
                        </div>

                        {/* Remember Me */}
                        <div className="flex items-center justify-between text-sm text-white/90">
                            <label className="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    checked={data.remember}
                                    onChange={(e) =>
                                        setData("remember", e.target.checked)
                                    }
                                    className="rounded border-white/60 bg-white/15"
                                />
                                Remember me
                            </label>
                        </div>

                        {/* Submit */}
                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full bg-[#4682A9] hover:bg-[#356987] text-white font-semibold py-3 rounded-lg transition disabled:opacity-60"
                        >
                            {processing ? "Logging in..." : "Login"}
                        </button>
                    </form>

                    <p className="text-center text-white/90 mt-6">
                        Don&apos;t have an account?{" "}
                        <Link
                            href="/owner/register"
                            className="text-white font-semibold underline hover:text-blue-200"
                        >
                            Sign Up
                        </Link>
                    </p>

                    <div className="text-center mt-4">
                        <Link
                            href="/react-test"
                            className="text-sm text-white/90 hover:text-white hover:underline"
                        >
                            Back to Home
                        </Link>
                    </div>
                </div>
            </div>
        </>
    );
}
