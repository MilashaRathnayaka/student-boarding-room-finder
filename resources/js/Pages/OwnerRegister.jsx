
import React from "react";
import { Head, Link, useForm } from "@inertiajs/react";

export default function OwnerRegister() {
    const { data, setData, post, processing, errors } = useForm({
        name: "",
        email: "",
        phone: "",
        password: "",
        password_confirmation: "",
    });

    const handleSubmit = (e) => {
        e.preventDefault();

        post("/owner/register");
    };

    return (
        <>
            <Head title="Owner Registration" />

            <div
                className="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat px-4 py-10"
                style={{
                    backgroundImage: "url('/images/owner-register-bg.jpg')",
                }}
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

                    <form onSubmit={handleSubmit} className="space-y-5">

                        {/* Full Name */}
                        <div>
                            <label className="block mb-2 font-medium">
                                Full Name
                            </label>

                            <input
                                type="text"
                                value={data.name}
                                onChange={(e) =>
                                    setData("name", e.target.value)
                                }
                                placeholder="Enter your full name"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />

                            {errors.name && (
                                <p className="text-red-600 text-sm mt-1">
                                    {errors.name}
                                </p>
                            )}
                        </div>

                        {/* Email */}
                        <div>
                            <label className="block mb-2 font-medium">
                                Email Address
                            </label>

                            <input
                                type="email"
                                value={data.email}
                                onChange={(e) =>
                                    setData("email", e.target.value)
                                }
                                placeholder="Enter your email"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />

                            {errors.email && (
                                <p className="text-red-600 text-sm mt-1">
                                    {errors.email}
                                </p>
                            )}
                        </div>

                        {/* Phone */}
                        <div>
                            <label className="block mb-2 font-medium">
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                value={data.phone}
                                onChange={(e) =>
                                    setData("phone", e.target.value)
                                }
                                placeholder="Enter your phone number"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />

                            {errors.phone && (
                                <p className="text-red-600 text-sm mt-1">
                                    {errors.phone}
                                </p>
                            )}
                        </div>

                        {/* Password */}
                        <div>
                            <label className="block mb-2 font-medium">
                                Password
                            </label>

                            <input
                                type="password"
                                value={data.password}
                                onChange={(e) =>
                                    setData("password", e.target.value)
                                }
                                placeholder="Create a password"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />

                            {errors.password && (
                                <p className="text-red-600 text-sm mt-1">
                                    {errors.password}
                                </p>
                            )}
                        </div>

                        {/* Confirm Password */}
                        <div>
                            <label className="block mb-2 font-medium">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                value={data.password_confirmation}
                                onChange={(e) =>
                                    setData(
                                        "password_confirmation",
                                        e.target.value
                                    )
                                }
                                placeholder="Confirm your password"
                                className="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-400"
                            />
                        </div>

                        {/* Submit */}
                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full bg-[#4682A9] hover:bg-[#356987] text-white font-semibold py-3 rounded-lg transition disabled:opacity-60"
                        >
                            {processing
                                ? "Creating Account..."
                                : "Create Account"}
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
