
import { useState } from 'react';
import { Head, Link } from '@inertiajs/react';

// Province Data
const provinces = [
    {
        name: 'Western Province',
        districts: ['Colombo', 'Gampaha', 'Kalutara'],
    },
    {
        name: 'Central Province',
        districts: ['Kandy', 'Matale', 'Nuwara Eliya'],
    },
    {
        name: 'Southern Province',
        districts: ['Galle', 'Matara', 'Hambantota'],
    },
    {
        name: 'Northern Province',
        districts: ['Jaffna', 'Kilinochchi', 'Mannar', 'Mullaitivu', 'Vavuniya'],
    },
    {
        name: 'Eastern Province',
        districts: ['Trincomalee', 'Batticaloa', 'Ampara'],
    },
    {
        name: 'North Western Province',
        districts: ['Kurunegala', 'Puttalam'],
    },
    {
        name: 'North Central Province',
        districts: ['Anuradhapura', 'Polonnaruwa'],
    },
    {
        name: 'Uva Province',
        districts: ['Badulla', 'Monaragala'],
    },
    {
        name: 'Sabaragamuwa Province',
        districts: ['Ratnapura', 'Kegalle'],
    },
];

// Cities and Towns by District
const citiesByDistrict = {
    // Western Province
    Colombo: [
        'Colombo',
        'Dehiwala',
        'Mount Lavinia',
        'Maharagama',
        'Sri Jayawardenepura Kotte',
        'Nugegoda',
        'Piliyandala',
        'Homagama',
    ],
    Gampaha: [
        'Gampaha',
        'Negombo',
        'Wattala',
        'Ja-Ela',
        'Kadawatha',
        'Kiribathgoda',
        'Minuwangoda',
        'Katunayake',
    ],
    Kalutara: [
        'Kalutara',
        'Panadura',
        'Horana',
        'Bandaragama',
        'Matugama',
        'Beruwala',
        'Aluthgama',
    ],

    // Central Province
    Kandy: [
        'Kandy',
        'Peradeniya',
        'Katugastota',
        'Gampola',
        'Nawalapitiya',
        'Wattegama',
        'Kadugannawa',
    ],
    Matale: [
        'Matale',
        'Dambulla',
        'Sigiriya',
        'Galewela',
        'Ukuwela',
        'Rattota',
        'Palapathwela',
    ],
    'Nuwara Eliya': [
        'Nuwara Eliya',
        'Hatton',
        'Talawakele',
        'Ginigathhena',
        'Kotagala',
        'Ragala',
        'Nanu Oya',
    ],

    // Southern Province
    Galle: [
        'Galle',
        'Ambalangoda',
        'Hikkaduwa',
        'Elpitiya',
        'Baddegama',
        'Karapitiya',
        'Unawatuna',
    ],
    Matara: [
        'Matara',
        'Weligama',
        'Akuressa',
        'Dikwella',
        'Kamburupitiya',
        'Hakmana',
        'Deniyaya',
    ],
    Hambantota: [
        'Hambantota',
        'Tangalle',
        'Tissamaharama',
        'Beliatta',
        'Ambalantota',
        'Kataragama',
        'Walasmulla',
    ],

    // Northern Province
    Jaffna: [
        'Jaffna',
        'Nallur',
        'Chavakachcheri',
        'Point Pedro',
        'Kopay',
        'Tellippalai',
        'Karainagar',
    ],
    Kilinochchi: [
        'Kilinochchi',
        'Pallai',
        'Paranthan',
        'Poonakary',
        'Akkarayankulam',
    ],
    Mannar: [
        'Mannar',
        'Talaimannar',
        'Pesalai',
        'Murunkan',
        'Nanattan',
    ],
    Mullaitivu: [
        'Mullaitivu',
        'Puthukkudiyiruppu',
        'Oddusuddan',
        'Mankulam',
        'Thunukkai',
    ],
    Vavuniya: [
        'Vavuniya',
        'Nedunkeni',
        'Cheddikulam',
        'Omanthai',
        'Settikulam',
    ],

    // Eastern Province
    Trincomalee: [
        'Trincomalee',
        'Kinniya',
        'Kantale',
        'Nilaveli',
        'Mutur',
        'China Bay',
    ],
    Batticaloa: [
        'Batticaloa',
        'Eravur',
        'Kattankudy',
        'Valaichchenai',
        'Kaluwanchikudy',
        'Chenkalady',
    ],
    Ampara: [
        'Ampara',
        'Akkaraipattu',
        'Kalmunai',
        'Sammanthurai',
        'Pottuvil',
        'Uhana',
        'Maha Oya',
    ],

    // North Western Province
    Kurunegala: [
        'Kurunegala',
        'Kuliyapitiya',
        'Narammala',
        'Pannala',
        'Wariyapola',
        'Nikaweratiya',
        'Mawathagama',
        'Alawwa',
    ],
    Puttalam: [
        'Puttalam',
        'Chilaw',
        'Wennappuwa',
        'Marawila',
        'Nattandiya',
        'Anamaduwa',
        'Dankotuwa',
    ],

    // North Central Province
    Anuradhapura: [
        'Anuradhapura',
        'Kekirawa',
        'Thambuttegama',
        'Eppawala',
        'Medawachchiya',
        'Nochchiyagama',
        'Mihintale',
    ],
    Polonnaruwa: [
        'Polonnaruwa',
        'Kaduruwela',
        'Hingurakgoda',
        'Medirigiriya',
        'Dimbulagala',
        'Manampitiya',
    ],

    // Uva Province
    Badulla: [
        'Badulla',
        'Bandarawela',
        'Haputale',
        'Ella',
        'Welimada',
        'Mahiyanganaya',
        'Diyatalawa',
        'Passara',
    ],
    Monaragala: [
        'Monaragala',
        'Wellawaya',
        'Bibile',
        'Buttala',
        'Kataragama',
        'Siyambalanduwa',
        'Thanamalwila',
    ],

    // Sabaragamuwa Province
    Ratnapura: [
        'Ratnapura',
        'Balangoda',
        'Embilipitiya',
        'Pelmadulla',
        'Kuruwita',
        'Eheliyagoda',
        'Rakwana',
    ],
    Kegalle: [
        'Kegalle',
        'Mawanella',
        'Warakapola',
        'Rambukkana',
        'Ruwanwella',
        'Dehiowita',
        'Yatiyantota',
    ],
};

export default function Locations() {

    // Selected Province
    const [selectedProvince, setSelectedProvince] = useState(provinces[0]);

    // Selected District
    const [selectedDistrict, setSelectedDistrict] = useState(
        provinces[0].districts[0]
    );

    // Selected City
    const [selectedCity, setSelectedCity] = useState('');

    return (
        <>
            <Head>
                <title>Explore Locations in Sri Lanka | StayFinder</title>

                <meta
                    name="description"
                    content="Explore accommodation locations across all provinces, districts and cities in Sri Lanka. Find your ideal place to stay with StayFinder."
                />
            </Head>

            <div className="min-h-screen bg-[#F4F7FA]">

                {/* Navigation Bar */}
                <nav className="flex items-center justify-between bg-[#4682A9] px-6 py-5 text-white md:px-12">

                    {/* Logo */}
                    <Link href="/react-test" className="text-2xl font-bold tracking-wide">
                        StayFinder.
                    </Link>

                    {/* Navigation Links */}
                    <div className="hidden items-center gap-8 text-sm md:flex">

                        <Link href="/react-test" className="font-semibold text-white">
                            Home
                        </Link>

                        <Link href="/locations" className="text-blue-50 hover:text-white">
                            Explore Locations
                        </Link>

                        <a href="#about" className="text-blue-50 hover:text-white">
                            About Us
                        </a>

                        <a href="#contact" className="text-blue-50 hover:text-white">
                            Contact
                        </a>

                    </div>

                    {/* Login & Sign Up */}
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

                {/* Breadcrumb */}
                <div className="border-b border-gray-200 bg-white px-6 py-4">
                    <div className="mx-auto max-w-7xl text-sm text-gray-500">

                        <Link href="/react-test" className="hover:text-[#4682A9]">
                            Home
                        </Link>

                        <span className="mx-3">›</span>

                        <span className="font-semibold text-[#263746]">
                            Explore Locations
                        </span>

                    </div>
                </div>

                {/* Hero Banner */}
                <section
                    className="relative flex min-h-[480px] items-center bg-cover bg-center px-6 py-20"
                    style={{
                        backgroundImage: "linear-gradient(rgba(15,35,55,0.65), rgba(15,35,55,0.65)), url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=2000')"
                    }}
                >
                    <div className="relative mx-auto w-full max-w-7xl text-center text-white">

                        <p className="mb-5 text-sm font-bold uppercase tracking-[4px] text-[#DCEAF3]">
                            Discover Sri Lanka
                        </p>

                        <h1 className="text-4xl font-bold leading-tight md:text-6xl">
                            Explore Locations

                            <span className="mt-2 block text-[#DCEAF3]">
                                Across Sri Lanka
                            </span>
                        </h1>

                        <p className="mx-auto mt-6 max-w-2xl text-base leading-7 text-white/90 md:text-lg">
                            Discover accommodation in every province,
                            district and city across Sri Lanka.
                        </p>

                        {/* Location Search */}
                        <div className="mx-auto mt-10 flex max-w-2xl flex-col gap-3 rounded-xl bg-white p-3 shadow-2xl sm:flex-row">

                            <input
                                type="text"
                                placeholder="Search province, district or city..."
                                className="min-w-0 flex-1 rounded-lg px-4 py-3 text-sm text-gray-800 outline-none"
                            />

                            <button
                                type="button"
                                className="rounded-lg bg-[#4682A9] px-8 py-3 font-semibold text-white transition hover:bg-[#356B91]"
                            >
                                Search Locations
                            </button>

                        </div>

                    </div>
                </section>

                {/* Interactive Province Explorer */}
                <section className="bg-[#F4F7FA] px-6 py-20 md:px-12">

                    <div className="mx-auto max-w-7xl">

                        {/* Section Heading */}
                        <div className="mb-12">

                            <p className="mb-3 text-sm font-bold uppercase tracking-[3px] text-[#4682A9]">
                                Location Directory
                            </p>

                            <h2 className="text-3xl font-bold text-[#263746] md:text-4xl">
                                Discover Sri Lanka by Province
                            </h2>

                            <p className="mt-4 max-w-2xl leading-7 text-gray-600">
                                Explore all nine provinces and discover their districts,
                                cities and accommodation locations.
                            </p>

                        </div>

                        <div className="grid grid-cols-1 gap-8 lg:grid-cols-12">

                            {/* Province List */}
                            <div className="lg:col-span-5">

                                <div className="rounded-2xl bg-white p-6 shadow-sm">

                                    <h3 className="mb-5 text-lg font-bold text-[#263746]">
                                        Select a Province
                                    </h3>

                                    <div className="space-y-2">

                                        {provinces.map((province, index) => (
                                            <button
                                                key={province.name}
                                                type="button"
                                                onClick={() => {
                                                    setSelectedProvince(province);
                                                    setSelectedDistrict(province.districts[0]);
                                                    setSelectedCity('');
                                                }}
                                                className={`flex w-full items-center justify-between rounded-xl border p-4 text-left transition ${selectedProvince.name === province.name
                                                    ? 'border-[#4682A9] bg-[#EAF2F8] text-[#263746]'
                                                    : 'border-gray-100 bg-white text-gray-600 hover:bg-gray-50'
                                                    }`}
                                            >

                                                <span className="font-semibold">
                                                    {String(index + 1).padStart(2, '0')}. {province.name}
                                                </span>

                                                <span className="text-sm">
                                                    {province.districts.length} Districts
                                                </span>

                                            </button>
                                        ))}

                                    </div>

                                </div>

                            </div>

                            {/* Selected Province Details */}
                            <div className="lg:col-span-7">

                                <div className="min-h-[420px] rounded-2xl bg-[#263746] p-8 text-white md:p-10">

                                    {/* Selected Province */}
                                    <div>

                                        <p className="mb-4 text-sm font-semibold uppercase tracking-[3px] text-[#A7C7E7]">
                                            Selected Province
                                        </p>

                                        <h3 className="text-3xl font-bold md:text-4xl">
                                            {selectedProvince.name}
                                        </h3>

                                        <p className="mt-4 max-w-lg leading-7 text-white/70">
                                            Explore accommodation opportunities across
                                            the districts of {selectedProvince.name}.
                                            Select a district to continue exploring.
                                        </p>

                                    </div>

                                    {/* District Directory */}
                                    <div className="mt-10">

                                        <div className="mb-5 flex items-center justify-between">

                                            <h4 className="font-semibold">
                                                District Directory
                                            </h4>

                                            <span className="text-sm text-[#A7C7E7]">
                                                {selectedProvince.districts.length} Districts
                                            </span>

                                        </div>

                                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                            {selectedProvince.districts.map((district) => (
                                                <button
                                                    key={district}
                                                    type="button"
                                                    onClick={() => {
                                                        setSelectedDistrict(district);
                                                        setSelectedCity('');
                                                    }}
                                                    className={`flex items-center justify-between rounded-xl border px-4 py-4 text-left transition ${selectedDistrict === district
                                                        ? 'border-[#A7C7E7] bg-white/20 text-white'
                                                        : 'border-white/15 bg-white/5 text-white hover:border-[#A7C7E7] hover:bg-white/10'
                                                        }`}
                                                >

                                                    <span>{district}</span>

                                                    <span className="text-[#A7C7E7]">
                                                        →
                                                    </span>

                                                </button>
                                            ))}

                                        </div>

                                    </div>

                                    {/* Cities and Towns Directory */}
                                    <div className="mt-10 border-t border-white/15 pt-8">

                                        <div className="mb-5 flex items-center justify-between">

                                            <div>

                                                <p className="text-sm font-semibold uppercase tracking-wider text-[#A7C7E7]">
                                                    Selected District
                                                </p>

                                                <h4 className="mt-2 text-2xl font-bold">
                                                    {selectedDistrict}
                                                </h4>

                                            </div>

                                            <span className="text-sm text-[#A7C7E7]">
                                                {(citiesByDistrict[selectedDistrict] || []).length} Locations
                                            </span>

                                        </div>


                                        {(citiesByDistrict[selectedDistrict] || []).length > 0 ? (

                                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                                {citiesByDistrict[selectedDistrict].map((city) => (

                                                    <Link
                                                        key={city}
                                                        href={`/accommodations/${encodeURIComponent(city.replace(/\s+/g, '-'))}`}
                                                        className={`flex items-center justify-between rounded-xl border px-4 py-4 transition-all duration-200 ${selectedCity === city
                                                            ? 'border-[#A7C7E7] bg-white/20 text-white'
                                                            : 'border-white/15 bg-white/5 text-white hover:border-[#A7C7E7] hover:bg-white/10'
                                                            }`}
                                                    >
                                                        <span>{city}</span>

                                                        <span className="text-[#A7C7E7]">
                                                            →
                                                        </span>

                                                    </Link>

                                                ))}

                                            </div>

                                        ) : (

                                            <p className="rounded-xl border border-white/15 bg-white/5 p-4 text-sm text-white/70">
                                                City and town information for {selectedDistrict} will be added soon.
                                            </p>

                                        )}



                                    </div>

                                    {/* Selected City */}
                                    {selectedCity && (

                                        <div className="mt-8 rounded-xl border border-[#A7C7E7]/40 bg-white/10 p-5">

                                            <p className="text-sm text-[#A7C7E7]">
                                                Selected Location
                                            </p>

                                            <h4 className="mt-2 text-xl font-bold">
                                                {selectedCity}
                                            </h4>

                                            <p className="mt-2 text-sm text-white/70">
                                                {selectedCity}, {selectedDistrict}, {selectedProvince.name}
                                            </p>

                                        </div>

                                    )}

                                </div>

                            </div>

                        </div>

                    </div>

                </section>

            </div>
        </>
    );
}
