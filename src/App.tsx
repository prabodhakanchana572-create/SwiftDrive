import React, { useState, useMemo } from 'react';
import {
  Car,
  Calendar,
  MapPin,
  ShieldCheck,
  ArrowRight,
  ArrowLeft,
  Search,
  Fuel,
  Users,
  CheckCircle2,
  AlertCircle,
  Plane,
  CreditCard,
  Phone,
  Mail,
  Sliders,
  Grid,
  Download,
  Key,
  Shield,
  FileCode,
  ExternalLink,
  ChevronDown,
  Check,
  Copy,
  Plus
} from 'lucide-react';
import {
  Vehicle,
  calculateRentalCost,
  checkBookingConflict,
  validateDrivingLicence
} from './utils/rentalCalculations';

// Initial 13 vehicles dataset matching db.sql & Figma screenshots
const INITIAL_VEHICLES: Vehicle[] = [
  {
    id: 1,
    make: 'Suzuki',
    model: 'WagonR',
    year: 2023,
    category: 'economy',
    transmission: 'Automatic',
    fuel_type: 'Hybrid',
    seats: 4,
    price_per_day: 6500,
    price_per_week: 39000,
    available: 1,
    units_available: 4,
    registration_number: 'WP-CBL-1290',
    image_url: '/assets/vehicles/wagonr.png',
    features: 'Bluetooth, Touchscreen, Eco-Idle, Reverse Camera'
  },
  {
    id: 2,
    make: 'Toyota',
    model: 'Corolla Axio',
    year: 2022,
    category: 'economy',
    transmission: 'Automatic',
    fuel_type: 'Hybrid',
    seats: 5,
    price_per_day: 9500,
    price_per_week: 57000,
    available: 1,
    units_available: 3,
    registration_number: 'WP-CAM-8842',
    image_url: '/assets/vehicles/axio.png',
    features: 'Toyota Safety Sense, Lane Assist, Climate Control, Apple CarPlay'
  },
  {
    id: 4,
    make: 'Honda',
    model: 'CR-V',
    year: 2023,
    category: 'suv',
    transmission: 'Automatic',
    fuel_type: 'Petrol',
    seats: 5,
    price_per_day: 18500,
    price_per_week: 111000,
    available: 1,
    units_available: 1, // Limited availability as in Figma screenshot
    registration_number: 'WP-CBA-9012',
    image_url: '/assets/vehicles/crv.png',
    features: 'Panoramic Sunroof, All-Wheel Drive, Honda Sensing'
  },
  {
    id: 7,
    make: 'Toyota',
    model: 'KDH Van',
    year: 2022,
    category: 'van',
    transmission: 'Automatic',
    fuel_type: 'Diesel',
    seats: 10,
    price_per_day: 19500,
    price_per_week: 117000,
    available: 1,
    units_available: 3,
    registration_number: 'WP-ND-7821',
    image_url: '/assets/vehicles/kdh.png',
    features: '10 Captain Seats, Dual-Zone AC, Overhead DVD'
  },
  {
    id: 5,
    make: 'Toyota',
    model: 'Rush',
    year: 2023,
    category: 'suv',
    transmission: 'Automatic',
    fuel_type: 'Petrol',
    seats: 7,
    price_per_day: 15500,
    price_per_week: 93000,
    available: 1,
    units_available: 3,
    registration_number: 'WP-CBF-4421',
    image_url: '/assets/vehicles/rush.png',
    features: '7-Seater, High Ground Clearance, Roof Rails'
  },
  {
    id: 9,
    make: 'Mercedes-Benz',
    model: 'C 200',
    year: 2023,
    category: 'luxury',
    transmission: 'Automatic',
    fuel_type: 'Petrol',
    seats: 5,
    price_per_day: 27000,
    price_per_week: 162000,
    available: 1,
    units_available: 1, // Limited availability as in Figma screenshot
    registration_number: 'WP-CBD-2299',
    image_url: '/assets/vehicles/c200.png',
    features: 'AMG Styling, Ambient Lighting, Burmester Audio'
  },
  {
    id: 3,
    make: 'Toyota',
    model: 'Prius Alpha',
    year: 2021,
    category: 'economy',
    transmission: 'Automatic',
    fuel_type: 'Hybrid',
    seats: 5,
    price_per_day: 11000,
    price_per_week: 66000,
    available: 1,
    units_available: 2,
    registration_number: 'WP-CAH-3319',
    image_url: '/assets/vehicles/prius.png',
    features: 'Extended Cargo Space, Smart Key, Cruise Control'
  },
  {
    id: 6,
    make: 'Toyota',
    model: 'Land Cruiser Prado',
    year: 2022,
    category: 'suv',
    transmission: 'Automatic',
    fuel_type: 'Diesel',
    seats: 7,
    price_per_day: 36000,
    price_per_week: 216000,
    available: 1,
    units_available: 1,
    registration_number: 'WP-KX-5500',
    image_url: '/assets/vehicles/prado.png',
    features: 'Full-time 4WD, Multi-Terrain Monitor, Cool Box'
  },
  {
    id: 8,
    make: 'Nissan',
    model: 'Caravan NV350',
    year: 2021,
    category: 'van',
    transmission: 'Automatic',
    fuel_type: 'Diesel',
    seats: 12,
    price_per_day: 22000,
    price_per_week: 132000,
    available: 1,
    units_available: 2,
    registration_number: 'WP-NE-3109',
    image_url: '/assets/vehicles/caravan.png',
    features: '12 Seater Layout, High Ceiling Walk-through, Dual AC'
  },
  {
    id: 10,
    make: 'BMW',
    model: '520d M Sport',
    year: 2023,
    category: 'luxury',
    transmission: 'Automatic',
    fuel_type: 'Diesel',
    seats: 5,
    price_per_day: 32000,
    price_per_week: 192000,
    available: 1,
    units_available: 1,
    registration_number: 'WP-CBE-7711',
    image_url: '/assets/vehicles/bmw5.png',
    features: 'Live Cockpit Professional, Harmon Kardon, Head-Up Display'
  },
  {
    id: 11,
    make: 'Hyundai',
    model: 'Ioniq 5 EV',
    year: 2024,
    category: 'ev',
    transmission: 'Automatic',
    fuel_type: 'Electric',
    seats: 5,
    price_per_day: 21000,
    price_per_week: 126000,
    available: 1,
    units_available: 2,
    registration_number: 'WP-CBK-6612',
    image_url: '/assets/vehicles/ioniq5.png',
    features: '480km Range, 800V Ultra-Fast Charging, V2L Outlet'
  },
  {
    id: 12,
    make: 'MG',
    model: 'ZS EV',
    year: 2023,
    category: 'ev',
    transmission: 'Automatic',
    fuel_type: 'Electric',
    seats: 5,
    price_per_day: 16000,
    price_per_week: 96000,
    available: 1,
    units_available: 3,
    registration_number: 'WP-CBJ-9943',
    image_url: '/assets/vehicles/mgzsev.png',
    features: '440km Range, Panoramic Sunroof, Free Depot Charging'
  },
  {
    id: 13,
    make: 'Nissan',
    model: 'Leaf e+',
    year: 2022,
    category: 'ev',
    transmission: 'Automatic',
    fuel_type: 'Electric',
    seats: 5,
    price_per_day: 13500,
    price_per_week: 81000,
    available: 1,
    units_available: 2,
    registration_number: 'WP-CBI-3301',
    image_url: '/assets/vehicles/leaf.png',
    features: '385km Range, e-Pedal One-Pedal Drive, ProPILOT Assist'
  }
];

// Initial bookings matching db.sql seed data
interface BookingRecord {
  id: number;
  ref: string;
  vehicleId: number;
  customerName: string;
  customerEmail: string;
  customerPhone: string;
  licence: string;
  branch: string;
  pickupDate: string;
  returnDate: string;
  totalDays: number;
  totalAmount: number;
  status: 'confirmed' | 'active' | 'completed' | 'cancelled';
  paymentStatus: 'paid' | 'unpaid';
}

const INITIAL_BOOKINGS: BookingRecord[] = [
  {
    id: 1,
    ref: 'SWD-2027-0841',
    vehicleId: 2, // Toyota Corolla Axio booked for 2027-01-08 to 2027-01-17 (matches Figma warning!)
    customerName: 'Nimali Perera',
    customerEmail: 'customer@swiftdrive.lk',
    customerPhone: '+94 76 555 1234',
    licence: 'WP-B441902',
    branch: 'Negombo City Branch',
    pickupDate: '2027-01-08',
    returnDate: '2027-01-17',
    totalDays: 9,
    totalAmount: 85500,
    status: 'confirmed',
    paymentStatus: 'paid'
  },
  {
    id: 2,
    ref: 'SWD-2026-1120',
    vehicleId: 4, // Honda CR-V
    customerName: 'Marcus Vance',
    customerEmail: 'marcus.vance@gmail.com',
    customerPhone: '+44 7911 123456',
    licence: 'UK-VANCE-901',
    branch: 'BIA Bandaranaike International Airport',
    pickupDate: '2026-12-24',
    returnDate: '2026-12-30',
    totalDays: 6,
    totalAmount: 111000,
    status: 'active',
    paymentStatus: 'paid'
  },
  {
    id: 3,
    ref: 'SWD-2027-0105',
    vehicleId: 11, // Hyundai Ioniq 5 EV
    customerName: 'Sarah Jenkins',
    customerEmail: 'sarah.j@outlook.com.au',
    customerPhone: '+61 400 987654',
    licence: 'AUS-88129-NSW',
    branch: 'Negombo City Branch',
    pickupDate: '2027-02-01',
    returnDate: '2027-02-05',
    totalDays: 4,
    totalAmount: 84000,
    status: 'confirmed',
    paymentStatus: 'unpaid'
  }
];

export default function App() {
  // Navigation State
  const [currentPage, setCurrentPage] = useState<
    'home' | 'fleet' | 'booking' | 'guides' | 'terms' | 'contact' | 'customer' | 'staff' | 'fleet_manage' | 'admin' | 'php_source'
  >('home');

  // Vehicles & Bookings State
  const [vehicles, setVehicles] = useState<Vehicle[]>(INITIAL_VEHICLES);
  const [bookings, setBookings] = useState<BookingRecord[]>(INITIAL_BOOKINGS);

  // User Authentication State
  const [currentRole, setCurrentRole] = useState<'guest' | 'customer' | 'staff' | 'admin'>('guest');

  // Booking Flow State (Preset to Figma mockup values)
  const [selectedVehicleId, setSelectedVehicleId] = useState<number>(2); // Toyota Corolla Axio
  const [pickupDate, setPickupDate] = useState<string>('2027-01-08');
  const [returnDate, setReturnDate] = useState<string>('2027-01-17');
  const [selectedBranch, setSelectedBranch] = useState<'Negombo City Branch' | 'BIA Bandaranaike International Airport'>('Negombo City Branch');
  const [driverLicence, setDriverLicence] = useState<string>('');
  const [driverName, setDriverName] = useState<string>('Nimali Perera');
  const [driverEmail, setDriverEmail] = useState<string>('customer@swiftdrive.lk');
  const [bookingSuccessRef, setBookingSuccessRef] = useState<string | null>(null);
  const [searchError, setSearchError] = useState<string | null>(null);

  // 5 Specialized Fleet Categories matching db.sql & index.php
  const CATEGORY_CARDS = [
    {
      key: 'economy',
      title: 'Economy Cars',
      tagline: 'City Runabouts & Hybrids',
      desc: 'Fuel-efficient hybrid hatchbacks and compact sedans perfect for couples, tight Negombo streets, and easy parking.',
      starting_price: 'LKR 6,500',
      count: '3 models',
      image: '/assets/categories/economy.jpg',
      seats: '4 - 5 seats',
    },
    {
      key: 'suv',
      title: 'SUVs',
      tagline: 'Island Touring & Hill Country',
      desc: 'High-clearance crossovers and 7-seaters built for scenic Sri Lanka mountain passes, tea plantations, and national parks.',
      starting_price: 'LKR 15,500',
      count: '3 models',
      image: '/assets/categories/suv.jpg',
      seats: '5 - 7 seats',
    },
    {
      key: 'van',
      title: 'Vans',
      tagline: 'Family & Group Travel',
      desc: 'Spacious 10 and 12-seater passenger vans with dual air conditioning, reclining captain chairs, and heavy luggage space.',
      starting_price: 'LKR 19,500',
      count: '2 models',
      image: '/assets/categories/van.jpg',
      seats: '10 - 12 seats',
    },
    {
      key: 'luxury',
      title: 'Luxury Cars',
      tagline: 'Executive & Premium Saloons',
      desc: 'Refined German sedans with leather appointments, ambient lighting, and superior highway cruise for discerning travelers.',
      starting_price: 'LKR 27,000',
      count: '2 models',
      image: '/assets/categories/luxury.jpg',
      seats: '5 seats',
    },
    {
      key: 'ev',
      title: 'Electric Vehicles (EV)',
      tagline: 'Zero-Emission Modern Driving',
      desc: 'Next-generation electric SUVs with 400km+ single charge range, whisper-quiet ride, and free depot charging.',
      starting_price: 'LKR 16,000',
      count: '3 models',
      image: '/assets/categories/ev.jpg',
      seats: '5 seats',
    }
  ];

  // Filters State
  const [categoryFilter, setCategoryFilter] = useState<string>('all');
  const [transmissionFilter, setTransmissionFilter] = useState<string>('all');
  const [sortOrder, setSortOrder] = useState<'price_asc' | 'price_desc'>('price_asc');

  // Inquiry Form State
  const [inquirySent, setInquirySent] = useState<boolean>(false);
  const [inquiryName, setInquiryName] = useState<string>('');
  const [inquiryEmail, setInquiryEmail] = useState<string>('');
  const [inquiryMessage, setInquiryMessage] = useState<string>('');

  // Selected vehicle object
  const currentVehicle = useMemo(() => {
    return vehicles.find(v => v.id === selectedVehicleId) || vehicles[1];
  }, [vehicles, selectedVehicleId]);

  // Pricing calculation
  const pricing = useMemo(() => {
    return calculateRentalCost(
      currentVehicle.price_per_day,
      currentVehicle.price_per_week,
      pickupDate,
      returnDate
    );
  }, [currentVehicle, pickupDate, returnDate]);

  // Date conflict check matching Figma warning
  const conflict = useMemo(() => {
    const existingSlots = bookings.map(b => ({
      vehicleId: b.vehicleId,
      pickupDate: b.pickupDate,
      returnDate: b.returnDate
    }));
    return checkBookingConflict(selectedVehicleId, pickupDate, returnDate, existingSlots);
  }, [selectedVehicleId, pickupDate, returnDate, bookings]);

  // Filtered fleet list
  const filteredVehicles = useMemo(() => {
    let result = vehicles.filter(v => {
      if (categoryFilter !== 'all' && v.category !== categoryFilter) return false;
      if (transmissionFilter !== 'all' && v.transmission !== transmissionFilter) return false;
      return true;
    });

    result.sort((a, b) => {
      return sortOrder === 'price_desc'
        ? b.price_per_day - a.price_per_day
        : a.price_per_day - b.price_per_day;
    });

    return result;
  }, [vehicles, categoryFilter, transmissionFilter, sortOrder]);

  // Handle Booking Submission
  const handleConfirmBooking = (e: React.FormEvent) => {
    e.preventDefault();
    if (conflict.isConflict) return;

    const newRef = `SWD-2027-${Math.floor(1000 + Math.random() * 9000)}`;
    const newBooking: BookingRecord = {
      id: Date.now(),
      ref: newRef,
      vehicleId: currentVehicle.id,
      customerName: driverName || 'Nimali Perera',
      customerEmail: driverEmail || 'customer@swiftdrive.lk',
      customerPhone: '+94 77 123 4567',
      licence: driverLicence || 'WP-B441902',
      branch: selectedBranch,
      pickupDate: pickupDate,
      returnDate: returnDate,
      totalDays: pricing.days || 1,
      totalAmount: pricing.total,
      status: 'confirmed',
      paymentStatus: 'paid'
    };

    setBookings([newBooking, ...bookings]);
    setBookingSuccessRef(newRef);
  };

  return (
    <div className="min-vh-100 d-flex flex-column bg-light text-slate-800" style={{ fontFamily: "'Plus Jakarta Sans', sans-serif" }}>
      
      {/* Top Demo Quick Switcher & System Architecture Bar */}
      <div className="bg-slate-900 text-slate-300 py-1 px-3 border-bottom border-slate-800 text-xs">
        <div className="container d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div className="d-flex align-items-center gap-2">
            <span className="badge bg-amber-500 text-slate-950 fw-bold px-2 py-0.5">PHP 8+ & MySQL Engine</span>
            <span className="text-slate-400">SwiftDrive Rentals &bull; Negombo Depot & BIA Airport</span>
          </div>

          <div className="d-flex align-items-center gap-2 flex-wrap">
            <span className="text-slate-400">Demo Role:</span>
            <button
              onClick={() => setCurrentRole('guest')}
              className={`btn btn-xs py-0.5 px-2 rounded ${currentRole === 'guest' ? 'bg-amber-500 text-slate-950 fw-bold' : 'bg-slate-800 text-slate-300'}`}
            >
              Guest
            </button>
            <button
              onClick={() => {
                setCurrentRole('customer');
                setCurrentPage('customer');
              }}
              className={`btn btn-xs py-0.5 px-2 rounded ${currentRole === 'customer' ? 'bg-amber-500 text-slate-950 fw-bold' : 'bg-slate-800 text-slate-300'}`}
            >
              Customer
            </button>
            <button
              onClick={() => {
                setCurrentRole('staff');
                setCurrentPage('staff');
              }}
              className={`btn btn-xs py-0.5 px-2 rounded ${currentRole === 'staff' ? 'bg-amber-500 text-slate-950 fw-bold' : 'bg-slate-800 text-slate-300'}`}
            >
              Staff
            </button>
            <button
              onClick={() => {
                setCurrentRole('admin');
                setCurrentPage('admin');
              }}
              className={`btn btn-xs py-0.5 px-2 rounded ${currentRole === 'admin' ? 'bg-amber-500 text-slate-950 fw-bold' : 'bg-slate-800 text-slate-300'}`}
            >
              Super Admin
            </button>

            <button
              onClick={() => setCurrentPage('php_source')}
              className="btn btn-xs bg-slate-800 hover:bg-slate-700 text-amber-400 border border-slate-700 py-0.5 px-2.5 rounded d-flex align-items-center gap-1"
            >
              <FileCode size={12} /> View PHP & SQL Source
            </button>
          </div>
        </div>
      </div>

      {/* Main Navigation or Minimal Checkout Header */}
      {currentPage === 'booking' ? (
        // Minimal Checkout Header (Matches Figma Checkout_header_6fc294dd.png)
        <header className="checkout-navbar border-bottom py-3 bg-white">
          <div className="container d-flex align-items-center justify-content-between">
            <button onClick={() => setCurrentPage('fleet')} className="btn p-0 border-0 d-flex align-items-center text-decoration-none">
              <div className="brand-badge me-2 d-flex align-items-center justify-content-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2">
                  <path d="M4 19L9 5" />
                  <path d="M20 19L15 5" />
                  <line x1="12" y1="5" x2="12" y2="9" />
                  <line x1="12" y1="13" x2="12" y2="15" />
                  <line x1="12" y1="19" x2="12" y2="21" />
                </svg>
              </div>
              <div className="brand-text-block text-start">
                <span className="brand-title">SwiftDrive</span>
                <span className="brand-sub">RENTALS</span>
              </div>
            </button>
            <div className="d-flex align-items-center text-slate-700 gap-1.5 fw-semibold text-sm">
              <ShieldCheck className="text-emerald-600" size={18} />
              <span>Secure checkout</span>
            </div>
          </div>
        </header>
      ) : (
        // Regular Navigation Bar
        <>
          <div className="top-announcement-bar py-1.5 border-bottom bg-slate-100 text-xs">
            <div className="container d-flex justify-content-between align-items-center">
              <div className="text-slate-600 fw-semibold">
                SwiftDrive Rentals
              </div>
              <div className="d-flex align-items-center gap-4 text-slate-500">
                <span className="d-flex align-items-center gap-1"><MapPin size={13} /> Negombo, Sri Lanka</span>
                <span className="d-none d-md-flex align-items-center gap-1"><Plane size={13} /> 24/7 BIA Airport Collection</span>
                <span className="d-none d-lg-flex align-items-center gap-1"><Phone size={13} /> +94 77 123 4567</span>
              </div>
            </div>
          </div>

          <nav className="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm py-2">
            <div className="container d-flex flex-wrap align-items-center justify-content-between">
              
              {/* Left: SwiftDrive Rentals Mark */}
              <button onClick={() => setCurrentPage('home')} className="btn p-0 border-0 d-flex align-items-center m-0 text-decoration-none">
                <div className="brand-badge me-2 d-flex align-items-center justify-content-center">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round">
                    <path d="M4 19L9 5" />
                    <path d="M20 19L15 5" />
                    <line x1="12" y1="5" x2="12" y2="9" />
                    <line x1="12" y1="13" x2="12" y2="15" />
                    <line x1="12" y1="19" x2="12" y2="21" />
                  </svg>
                </div>
                <div className="brand-text-block text-start">
                  <span className="brand-title">SwiftDrive Rentals</span>
                  <span className="brand-sub">NEGOMBO &bull; SRI LANKA</span>
                </div>
              </button>

              {/* Center: Home / Fleet / Pickup & returns Links */}
              <div className="d-flex align-items-center gap-1 mx-auto my-2 my-lg-0 header-center-nav">
                <button
                  onClick={() => setCurrentPage('home')}
                  className={`btn btn-link text-decoration-none px-3 py-1 text-sm ${currentPage === 'home' ? 'text-primary fw-bold' : 'text-slate-600'}`}
                >
                  Home
                </button>
                <button
                  onClick={() => {
                    setCategoryFilter('all');
                    setCurrentPage('fleet');
                  }}
                  className={`btn btn-link text-decoration-none px-3 py-1 text-sm ${currentPage === 'fleet' ? 'text-primary fw-bold' : 'text-slate-600'}`}
                >
                  Fleet
                </button>
                <button
                  onClick={() => setCurrentPage('terms')}
                  className={`btn btn-link text-decoration-none px-3 py-1 text-sm ${currentPage === 'terms' ? 'text-primary fw-bold' : 'text-slate-600'}`}
                >
                  Pickup & returns
                </button>
                <button
                  onClick={() => setCurrentPage('guides')}
                  className={`btn btn-link text-decoration-none px-3 py-1 text-sm d-none d-xl-inline ${currentPage === 'guides' ? 'text-primary fw-bold' : 'text-slate-600'}`}
                >
                  Travel Guides
                </button>
                <button
                  onClick={() => setCurrentPage('contact')}
                  className={`btn btn-link text-decoration-none px-3 py-1 text-sm d-none d-xl-inline ${currentPage === 'contact' ? 'text-primary fw-bold' : 'text-slate-600'}`}
                >
                  Contact
                </button>
              </div>

              {/* Right: Negombo, Sri Lanka (plus role/auth links when signed in) */}
              <div className="d-flex align-items-center gap-3">
                <div className="header-location-badge d-flex align-items-center text-secondary small fw-semibold">
                  <MapPin size={15} className="text-danger me-1" />
                  <span>Negombo, Sri Lanka</span>
                </div>

                {currentRole === 'guest' ? (
                  <div className="d-flex align-items-center gap-2">
                    <button
                      onClick={() => {
                        setCurrentRole('customer');
                        setCurrentPage('customer');
                      }}
                      className="btn btn-outline-secondary btn-sm px-3 rounded-pill text-xs fw-semibold"
                    >
                      Sign In
                    </button>
                    <button
                      onClick={() => {
                        setCurrentRole('customer');
                        setCurrentPage('customer');
                      }}
                      className="btn btn-primary btn-sm px-3 rounded-pill text-xs fw-semibold"
                    >
                      Register
                    </button>
                  </div>
                ) : (
                  <div className="dropdown">
                    <button
                      className="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 d-flex align-items-center gap-1.5 text-xs fw-semibold dropdown-toggle"
                      type="button"
                      data-bs-toggle="dropdown"
                    >
                      <span>
                        {currentRole === 'customer'
                          ? 'Nimali (Customer)'
                          : currentRole === 'staff'
                          ? 'Dilshan (Staff)'
                          : 'Kapila (Admin)'}
                      </span>
                    </button>
                    <ul className="dropdown-menu dropdown-menu-end shadow border-0 text-sm">
                      <li><button onClick={() => setCurrentPage('customer')} className="dropdown-item">Customer Portal</button></li>
                      <li><button onClick={() => setCurrentPage('staff')} className="dropdown-item">Staff Operations Desk</button></li>
                      <li><button onClick={() => setCurrentPage('fleet_manage')} className="dropdown-item">Fleet Inventory</button></li>
                      <li><button onClick={() => setCurrentPage('admin')} className="dropdown-item text-danger">Super Admin</button></li>
                      <li><hr className="dropdown-divider" /></li>
                      <li><button onClick={() => { setCurrentRole('guest'); setCurrentPage('home'); }} className="dropdown-item text-muted">Sign Out</button></li>
                    </ul>
                  </div>
                )}
              </div>
            </div>
          </nav>
        </>
      )}

      {/* VIEW: HOME PAGE */}
      {currentPage === 'home' && (
        <main className="container py-4 flex-grow-1">
          {/* Dark Slate Hero Card (#0F3D5E) with Amber CTA and Coastal Sri Lanka Road Imagery */}
          <section
            className="hero-banner-wrapper mb-4 rounded-4 overflow-hidden position-relative shadow-sm"
            style={{ backgroundColor: '#0F3D5E', minHeight: 380 }}
          >
            <img
              src="/assets/aistudio/Hero_38211381.png"
              alt="Sri Lanka Road Trip along the Negombo Coast"
              className="hero-banner-bg"
              style={{
                position: 'absolute',
                inset: 0,
                width: '100%',
                height: '100%',
                objectFit: 'cover',
                objectPosition: 'center right',
                opacity: 0.45,
                mixBlendMode: 'luminosity'
              }}
            />
            <div
              style={{
                position: 'absolute',
                inset: 0,
                background: 'linear-gradient(90deg, #0F3D5E 0%, #0F3D5E 60%, rgba(15, 61, 94, 0.85) 72%, rgba(15, 61, 94, 0.15) 100%)',
                zIndex: 1
              }}
            />
            <div className="hero-overlay-content position-relative p-4 p-md-5" style={{ zIndex: 2, maxWidth: 680 }}>
              <div className="hero-tag d-inline-flex align-items-center gap-2 mb-3 text-warning fw-bold small text-uppercase" style={{ letterSpacing: '0.12em' }}>
                <MapPin size={14} className="text-warning" /> CAR RENTALS IN NEGOMBO
              </div>
              <h1 className="hero-title text-white fw-extrabold display-5 mb-3" style={{ lineHeight: 1.15 }}>
                Your Sri Lanka<br />road trip starts here
              </h1>
              <p className="hero-subtitle text-slate-300 fs-6 mb-4" style={{ lineHeight: 1.6 }}>
                Pick up in Negombo and explore at your own pace. Choose from compact hybrids, SUVs, roomy vans, and modern EVs.
              </p>
              <div>
                <button
                  onClick={() => {
                    setCategoryFilter('all');
                    setCurrentPage('fleet');
                  }}
                  className="btn-hero-explore d-inline-flex align-items-center gap-2 text-decoration-none fw-bold"
                  style={{
                    backgroundColor: '#E5933A',
                    color: '#0F2438',
                    padding: '0.75rem 1.6rem',
                    borderRadius: 10,
                    border: 'none'
                  }}
                >
                  <span>Explore the fleet</span>
                  <ArrowRight size={16} />
                </button>
              </div>
            </div>
          </section>

          {/* Floating Search Bar with Pick-up date, Return date, Category, Transmission & Validation */}
          <section className="search-bar-card mb-5">
            <div className="d-flex flex-column flex-lg-row align-items-stretch gap-2">
              <div className="search-field-box flex-grow-1">
                <label htmlFor="hp_pickup"><Calendar size={13} className="text-primary" /> Pick-up date</label>
                <input
                  type="date"
                  id="hp_pickup"
                  value={pickupDate}
                  onChange={(e) => {
                    setPickupDate(e.target.value);
                    setSearchError(null);
                  }}
                />
              </div>

              <div className="search-field-box flex-grow-1">
                <label htmlFor="hp_return"><Calendar size={13} className="text-primary" /> Return date</label>
                <input
                  type="date"
                  id="hp_return"
                  value={returnDate}
                  onChange={(e) => {
                    setReturnDate(e.target.value);
                    setSearchError(null);
                  }}
                />
              </div>

              <div className="search-field-box flex-grow-1">
                <label htmlFor="hp_cat"><Grid size={13} className="text-primary" /> Category</label>
                <select
                  id="hp_cat"
                  value={categoryFilter}
                  onChange={(e) => setCategoryFilter(e.target.value)}
                >
                  <option value="all">All vehicles</option>
                  <option value="economy">Economy</option>
                  <option value="suv">SUVs</option>
                  <option value="van">Vans</option>
                  <option value="luxury">Luxury</option>
                  <option value="ev">Electric (EV)</option>
                </select>
              </div>

              <div className="search-field-box flex-grow-1">
                <label htmlFor="hp_trans"><Sliders size={13} className="text-primary" /> Transmission</label>
                <select
                  id="hp_trans"
                  value={transmissionFilter}
                  onChange={(e) => setTransmissionFilter(e.target.value)}
                >
                  <option value="all">Any transmission</option>
                  <option value="Automatic">Automatic</option>
                  <option value="Manual">Manual</option>
                </select>
              </div>

              <button
                onClick={() => {
                  if (!pickupDate || !returnDate) {
                    setSearchError('Please select both a pick-up date and return date for your trip.');
                    return;
                  }
                  if (returnDate < pickupDate) {
                    setSearchError('Invalid rental duration: Return date cannot be earlier than pick-up date. Please choose a valid date range.');
                    return;
                  }
                  setSearchError(null);
                  setCurrentPage('fleet');
                }}
                className="btn-search-fleet text-nowrap"
                style={{ minWidth: 160 }}
              >
                <span>Search fleet</span>
                <Search size={16} />
              </button>
            </div>

            {/* Dismissible Bootstrap Alert for JS Search Date Validation */}
            {searchError && (
              <div className="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm rounded-3 mt-3 mb-0" role="alert">
                <AlertCircle className="text-danger flex-shrink-0 me-2" size={20} />
                <div className="small fw-semibold flex-grow-1">{searchError}</div>
                <button type="button" className="btn-close" onClick={() => setSearchError(null)} aria-label="Close"></button>
              </div>
            )}
          </section>

          {/* Homepage Fleet Categories Section: ONLY Category Cards (3 on row 1, 2 centered on row 2 on desktop) */}
          <section className="fleet-categories-section mb-5">
            <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
              <div>
                <div className="d-flex align-items-center gap-2 mb-1">
                  <span style={{ width: 8, height: 8, backgroundColor: '#e5933a', borderRadius: '50%', display: 'inline-block' }}></span>
                  <span className="text-uppercase fw-bold text-muted small" style={{ letterSpacing: '0.1em' }}>FLEET CATEGORIES</span>
                </div>
                <h2 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Choose your vehicle class</h2>
                <p className="text-secondary mb-0">Browse our 5 specialized categories designed for Sri Lanka's roads and coastlines.</p>
              </div>
              <div className="mt-3 mt-md-0">
                <span className="badge bg-light text-dark border px-3 py-2 rounded-pill fs-6 fw-semibold d-inline-flex align-items-center gap-1.5">
                  <MapPin size={15} className="text-danger" /> Negombo Depot & BIA Airport
                </span>
              </div>
            </div>

            {/* ROW 1: 3 Category Cards on Desktop (Economy, SUVs, Vans) */}
            <div className="row g-4 mb-4">
              {CATEGORY_CARDS.slice(0, 3).map((cat) => (
                <div key={cat.key} className="col-lg-4 col-md-6">
                  <div
                    onClick={() => {
                      setCategoryFilter(cat.key);
                      setCurrentPage('fleet');
                    }}
                    className="category-card cursor-pointer"
                    style={{ cursor: 'pointer' }}
                  >
                    <div className="category-card-img-wrap position-relative">
                      <span className="category-card-pill">
                        {cat.seats}
                      </span>
                      <span className="category-card-rate-pill">
                        From {cat.starting_price} / day
                      </span>
                      <img src={cat.image} alt={cat.title} className="category-card-img" />
                    </div>
                    <div className="category-card-body">
                      <div className="category-card-title">
                        <span>{cat.title}</span>
                        <ArrowRight size={18} className="text-muted" />
                      </div>
                      <div className="text-primary-emphasis small fw-bold mb-2">{cat.tagline}</div>
                      <p className="category-card-desc">{cat.desc}</p>
                      <div className="category-card-footer">
                        <span className="category-fleet-count d-flex align-items-center gap-1 text-success">
                          <CheckCircle2 size={14} /> {cat.count}
                        </span>
                        <span className="category-explore-cta">
                          <span>View Models</span>
                          <ArrowRight size={14} />
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>

            {/* ROW 2: 2 Category Cards Centered on Desktop (Luxury, EV) */}
            <div className="row g-4 justify-content-center">
              {CATEGORY_CARDS.slice(3, 5).map((cat) => (
                <div key={cat.key} className="col-lg-4 col-md-6">
                  <div
                    onClick={() => {
                      setCategoryFilter(cat.key);
                      setCurrentPage('fleet');
                    }}
                    className="category-card cursor-pointer"
                    style={{ cursor: 'pointer' }}
                  >
                    <div className="category-card-img-wrap position-relative">
                      <span className="category-card-pill">
                        {cat.seats}
                      </span>
                      <span className="category-card-rate-pill">
                        From {cat.starting_price} / day
                      </span>
                      <img src={cat.image} alt={cat.title} className="category-card-img" />
                    </div>
                    <div className="category-card-body">
                      <div className="category-card-title">
                        <span>{cat.title}</span>
                        <ArrowRight size={18} className="text-muted" />
                      </div>
                      <div className="text-primary-emphasis small fw-bold mb-2">{cat.tagline}</div>
                      <p className="category-card-desc">{cat.desc}</p>
                      <div className="category-card-footer">
                        <span className="category-fleet-count d-flex align-items-center gap-1 text-success">
                          <CheckCircle2 size={14} /> {cat.count}
                        </span>
                        <span className="category-explore-cta">
                          <span>View Models</span>
                          <ArrowRight size={14} />
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>

            {/* All Fleet CTA Button */}
            <div className="text-center mt-5">
              <button
                onClick={() => {
                  setCategoryFilter('all');
                  setCurrentPage('fleet');
                }}
                className="btn btn-primary px-4 py-2.5 rounded-pill fw-bold shadow-sm d-inline-flex align-items-center gap-2"
              >
                <span>Browse All {vehicles.length} Vehicles in Fleet</span>
                <ArrowRight size={16} />
              </button>
            </div>
          </section>

          {/* Negombo Advantage Section */}
          <section className="py-4 border-top">
            <div className="row g-4 align-items-center">
              <div className="col-lg-5">
                <span className="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill fw-bold text-xs mb-2">NEGOMBO ADVANTAGE</span>
                <h3 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>Why Rent in Negombo with SwiftDrive?</h3>
                <p className="text-secondary small leading-relaxed">
                  Avoid Colombo traffic. Pick up your vehicle 12 minutes from Bandaranaike International Airport (BIA) with 24/7 meet-and-greet, English-speaking staff, and zero hidden fees.
                </p>
                <div className="d-flex flex-column gap-3 mt-3">
                  <div className="d-flex gap-3">
                    <div className="p-2 rounded-circle bg-emerald-100 text-emerald-700 d-flex align-items-center justify-content-center" style={{ width: 36, height: 36 }}>
                      <ShieldCheck size={18} />
                    </div>
                    <div>
                      <h6 className="fw-bold mb-0.5 text-sm">Full CDW Insurance Included</h6>
                      <p className="text-secondary small mb-0">Standard damage waiver and 24/7 island-wide breakdown recovery.</p>
                    </div>
                  </div>
                  <div className="d-flex gap-3">
                    <div className="p-2 rounded-circle bg-blue-100 text-blue-700 d-flex align-items-center justify-content-center" style={{ width: 36, height: 36 }}>
                      <Plane size={18} />
                    </div>
                    <div>
                      <h6 className="fw-bold mb-0.5 text-sm">24/7 Flight-Tracked Airport Pickup</h6>
                      <p className="text-secondary small mb-0">Our representative holds your keys directly at BIA Arrivals hall.</p>
                    </div>
                  </div>
                </div>
              </div>

              <div className="col-lg-7">
                <div className="card border-0 shadow-sm rounded-4 p-4 bg-white">
                  <h5 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>Popular Sri Lanka Road Trips from Negombo</h5>
                  <div className="row g-3">
                    <div className="col-md-6">
                      <div className="p-3 border rounded-3 bg-light">
                        <div className="d-flex justify-content-between mb-1">
                          <span className="fw-bold text-sm">Negombo &rarr; Sigiriya</span>
                          <span className="badge bg-amber-500 text-slate-950 text-xs">Cultural Triangle</span>
                        </div>
                        <p className="text-muted text-xs mb-0">148 km &bull; 3.5 hrs &bull; Toyota Corolla Axio / Honda CR-V</p>
                      </div>
                    </div>
                    <div className="col-md-6">
                      <div className="p-3 border rounded-3 bg-light">
                        <div className="d-flex justify-content-between mb-1">
                          <span className="fw-bold text-sm">Negombo &rarr; Galle</span>
                          <span className="badge bg-emerald-600 text-white text-xs">Southern Coast</span>
                        </div>
                        <p className="text-muted text-xs mb-0">165 km &bull; 2.2 hrs via Expressway &bull; WagonR / Ioniq 5 EV</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </main>
      )}

      {/* VIEW: FLEET CATALOGUE */}
      {currentPage === 'fleet' && (
        <main className="container py-4 flex-grow-1">
          <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
              <div className="d-flex align-items-center gap-2 mb-1">
                <span style={{ width: 8, height: 8, backgroundColor: '#e5933a', borderRadius: '50%', display: 'inline-block' }}></span>
                <span className="text-uppercase fw-bold text-muted small" style={{ letterSpacing: '0.1em' }}>OUR FLEET</span>
              </div>
              <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Find the right ride</h1>
              <p className="text-secondary mb-0">From city runabouts to vans with room for the whole group.</p>
            </div>
            <div className="mt-3 mt-md-0 d-flex gap-2">
              <span className="badge bg-light text-dark border px-3 py-2 rounded-pill fs-6 fw-semibold d-inline-flex align-items-center gap-1.5">
                <MapPin size={15} className="text-primary" /> Pickup in Negombo
              </span>
            </div>
          </div>

          {/* Filters Bar */}
          <div className="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
            <div className="row g-3 align-items-center">
              <div className="col-lg-8">
                <div className="filter-pills-container">
                  <button onClick={() => setCategoryFilter('all')} className={`filter-pill border-0 ${categoryFilter === 'all' ? 'active' : ''}`}>All vehicles</button>
                  <button onClick={() => setCategoryFilter('economy')} className={`filter-pill border-0 ${categoryFilter === 'economy' ? 'active' : ''}`}>Economy</button>
                  <button onClick={() => setCategoryFilter('suv')} className={`filter-pill border-0 ${categoryFilter === 'suv' ? 'active' : ''}`}>SUVs</button>
                  <button onClick={() => setCategoryFilter('van')} className={`filter-pill border-0 ${categoryFilter === 'van' ? 'active' : ''}`}>Vans</button>
                  <button onClick={() => setCategoryFilter('luxury')} className={`filter-pill border-0 ${categoryFilter === 'luxury' ? 'active' : ''}`}>Luxury</button>
                  <button onClick={() => setCategoryFilter('ev')} className={`filter-pill border-0 ${categoryFilter === 'ev' ? 'active' : ''}`}>EVs (Electric)</button>
                </div>
              </div>
              <div className="col-lg-4 text-lg-end d-flex justify-content-lg-end align-items-center gap-2">
                <label className="small text-secondary fw-semibold">Sort by:</label>
                <select
                  value={sortOrder}
                  onChange={(e) => setSortOrder(e.target.value as any)}
                  className="form-select form-select-sm w-auto rounded-3"
                >
                  <option value="price_asc">Price: Low to High</option>
                  <option value="price_desc">Price: High to Low</option>
                </select>
              </div>
            </div>
          </div>

          <div className="d-flex justify-content-between align-items-center mb-3 text-muted text-xs">
            <span>Showing {filteredVehicles.length} vehicles</span>
            <span>All rentals include 100 km/day free mileage and 24/7 recovery.</span>
          </div>

          <div className="row g-4">
            {filteredVehicles.map((v) => {
              const isLimited = v.units_available <= 1;
              return (
                <div key={v.id} className="col-lg-4 col-md-6">
                  <div className="vehicle-card">
                    <div className="vehicle-card-img-wrap">
                      {isLimited ? (
                        <div className="status-pill status-limited">
                          <span className="status-dot"></span>
                          <span>Limited availability</span>
                        </div>
                      ) : (
                        <div className="status-pill status-available">
                          <span className="status-dot"></span>
                          <span>Available ({v.units_available} left)</span>
                        </div>
                      )}
                      <img src={v.image_url} alt={`${v.make} ${v.model}`} className="vehicle-card-img" />
                    </div>

                    <div className="vehicle-card-body">
                      <span className="vehicle-category-sub">{v.category.toUpperCase()}</span>
                      <h3 className="vehicle-name-title">{v.make} {v.model}</h3>

                      <div className="vehicle-specs-row">
                        <span className="spec-item"><Users size={14} /> {v.seats} seats</span>
                        <span className="spec-item"><Sliders size={14} /> {v.transmission}</span>
                        <span className="spec-item"><Fuel size={14} /> {v.fuel_type}</span>
                      </div>

                      <div className="vehicle-pricing-row">
                        <div>
                          <span className="price-label">PER DAY</span>
                          <span className="price-val-day">LKR {v.price_per_day.toLocaleString()}</span>
                        </div>
                        <div className="text-end">
                          <span className="price-label">PER WEEK</span>
                          <span className="price-val-week">LKR {v.price_per_week.toLocaleString()}</span>
                        </div>
                      </div>

                      <button
                        onClick={() => {
                          setSelectedVehicleId(v.id);
                          setBookingSuccessRef(null);
                          setCurrentPage('booking');
                        }}
                        className="btn-reserve-vehicle"
                      >
                        <span>Reserve Vehicle</span>
                        <ArrowRight size={15} />
                      </button>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        </main>
      )}

      {/* VIEW: BOOKING & CHECKOUT (Figma Checkout_introduction, Checkout_form_area) */}
      {currentPage === 'booking' && (
        <main className="container py-4 flex-grow-1" style={{ maxWidth: 1080 }}>
          {/* Introduction Header (Matches Figma Checkout_introduction_13eff940.png) */}
          <div className="mb-4">
            <button
              onClick={() => setCurrentPage('fleet')}
              className="btn btn-link p-0 text-decoration-none d-inline-flex align-items-center text-secondary small fw-semibold mb-3 hover-primary"
            >
              <ArrowLeft size={16} className="me-2" /> Back to fleet
            </button>
            <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Reserve your vehicle</h1>
            <p className="text-secondary mb-0">Confirm your rental dates, pickup branch and driver details.</p>
          </div>

          {bookingSuccessRef ? (
            // Success Confirmation Screen
            <div className="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4">
              <div className="mx-auto rounded-circle bg-emerald-100 text-emerald-600 p-3 d-flex align-items-center justify-content-center mb-3" style={{ width: 72, height: 72 }}>
                <CheckCircle2 size={40} />
              </div>
              <h2 className="fw-bold text-dark mb-2">Reservation Confirmed!</h2>
              <p className="text-secondary mb-3">Your vehicle is reserved and guaranteed. Confirmation voucher generated.</p>
              <div className="bg-light p-3 rounded-3 d-inline-block mx-auto mb-4 border">
                <span className="text-muted small d-block">Booking Reference Number</span>
                <strong className="fs-4 text-primary font-monospace">{bookingSuccessRef}</strong>
              </div>
              <div className="d-flex justify-content-center gap-3">
                <button onClick={() => setCurrentPage('customer')} className="btn btn-primary px-4 py-2 rounded-pill">
                  View in Customer Dashboard
                </button>
                <button onClick={() => setCurrentPage('fleet')} className="btn btn-outline-secondary px-4 py-2 rounded-pill">
                  Browse More Vehicles
                </button>
              </div>
            </div>
          ) : (
            <form onSubmit={handleConfirmBooking}>
              <div className="row g-4">
                {/* Left Form Area (Figma Checkout_form_area_d9138fbe.png) */}
                <div className="col-lg-8">
                  {/* Step 01: Rental details */}
                  <div className="checkout-step-card">
                    <div className="d-flex align-items-center mb-1">
                      <span className="step-num-badge">01</span>
                      <h3 className="step-card-title mb-0">Rental details</h3>
                    </div>
                    <p className="step-card-sub">Choose when and where to collect and return your vehicle.</p>

                    {/* Date Pickers */}
                    <div className="row g-3 mb-3">
                      <div className="col-md-6">
                        <label className="form-label small fw-bold text-secondary mb-1">Pickup date</label>
                        <div className="search-field-box">
                          <label htmlFor="chk_pickup"><Calendar size={13} /> Pickup Date</label>
                          <input
                            type="date"
                            id="chk_pickup"
                            value={pickupDate}
                            onChange={(e) => setPickupDate(e.target.value)}
                            required
                          />
                        </div>
                      </div>
                      <div className="col-md-6">
                        <label className="form-label small fw-bold text-secondary mb-1">Return date</label>
                        <div className="search-field-box">
                          <label htmlFor="chk_return"><Calendar size={13} /> Return Date</label>
                          <input
                            type="date"
                            id="chk_return"
                            value={returnDate}
                            onChange={(e) => setReturnDate(e.target.value)}
                            required
                          />
                        </div>
                      </div>
                    </div>

                    {/* Vehicle already booked for these dates (Figma Red Warning Banner) */}
                    {conflict.isConflict && (
                      <div className="booking-conflict-alert" id="conflict_alert">
                        <div className="alert-icon">
                          <AlertCircle size={20} className="text-red-600" />
                        </div>
                        <div>
                          <div className="alert-title">Vehicle already booked for these dates</div>
                          <p className="alert-text">
                            The {currentVehicle.make} {currentVehicle.model} is already reserved for part of your trip. Choose different dates to continue.
                          </p>
                        </div>
                      </div>
                    )}

                    <hr className="my-4 text-muted" />

                    {/* Pickup and return branch radio cards (Figma Negombo vs BIA cards) */}
                    <label className="form-label small fw-bold text-secondary mb-2">Pickup and return branch</label>
                    <div className="branch-picker-grid">
                      {/* Negombo City Branch */}
                      <div
                        onClick={() => setSelectedBranch('Negombo City Branch')}
                        className={`branch-radio-box ${selectedBranch === 'Negombo City Branch' ? 'selected' : ''}`}
                      >
                        <div className="branch-radio-content">
                          <MapPin size={22} className="text-primary" />
                          <div>
                            <div className="branch-name">Negombo</div>
                            <div className="branch-subtext">City branch</div>
                          </div>
                        </div>
                        <div className="branch-radio-indicator"></div>
                      </div>

                      {/* BIA Airport Branch */}
                      <div
                        onClick={() => setSelectedBranch('BIA Bandaranaike International Airport')}
                        className={`branch-radio-box ${selectedBranch === 'BIA Bandaranaike International Airport' ? 'selected' : ''}`}
                      >
                        <div className="branch-radio-content">
                          <Plane size={22} className="text-primary" />
                          <div>
                            <div className="branch-name">BIA</div>
                            <div className="branch-subtext">Bandaranaike International Airport</div>
                          </div>
                        </div>
                        <div className="branch-radio-indicator"></div>
                      </div>
                    </div>
                  </div>

                  {/* Step 02: Driver details (Figma Checkout_form_area_d9138fbe.png) */}
                  <div className="checkout-step-card">
                    <div className="d-flex align-items-center mb-1">
                      <span className="step-num-badge">02</span>
                      <h3 className="step-card-title mb-0">Driver details</h3>
                    </div>
                    <p className="step-card-sub">Enter the main driver's licence number.</p>

                    <div className="mb-3">
                      <label htmlFor="licence_input" className="form-label small fw-bold text-secondary">Driving licence number</label>
                      <div className="input-group input-group-lg rounded-3 border">
                        <span className="input-group-text bg-transparent border-0 text-secondary">
                          <CreditCard size={18} />
                        </span>
                        <input
                          type="text"
                          id="licence_input"
                          className="form-control border-0 ps-0 fs-6"
                          placeholder="Enter licence number (e.g. WP-B441902 or International IDP)"
                          value={driverLicence}
                          onChange={(e) => setDriverLicence(e.target.value)}
                          required
                        />
                      </div>
                      <div className="form-text text-secondary mt-2 small">
                        Bring the original driving licence when you pick up the vehicle.
                      </div>
                    </div>

                    <div className="row g-3 mt-1">
                      <div className="col-md-6">
                        <label className="form-label small fw-bold text-secondary">Full Name</label>
                        <input
                          type="text"
                          className="form-control rounded-3"
                          value={driverName}
                          onChange={(e) => setDriverName(e.target.value)}
                          required
                        />
                      </div>
                      <div className="col-md-6">
                        <label className="form-label small fw-bold text-secondary">Email Address</label>
                        <input
                          type="email"
                          className="form-control rounded-3"
                          value={driverEmail}
                          onChange={(e) => setDriverEmail(e.target.value)}
                          required
                        />
                      </div>
                    </div>
                  </div>
                </div>

                {/* Right Sidebar: Vehicle Summary Card */}
                <div className="col-lg-4">
                  <div className="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style={{ top: 85 }}>
                    <h5 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>Trip Summary</h5>

                    <div className="rounded-3 overflow-hidden bg-light mb-3 position-relative" style={{ height: 160 }}>
                      <img src={currentVehicle.image_url} alt={currentVehicle.make} className="w-100 h-100 object-fit-cover" />
                      <span className="badge bg-dark bg-opacity-75 text-white position-absolute top-2 start-2 small">
                        {currentVehicle.category.toUpperCase()}
                      </span>
                    </div>

                    <h4 className="fw-bold mb-1">{currentVehicle.make} {currentVehicle.model}</h4>
                    <div className="text-muted small mb-3">
                      {currentVehicle.seats} seats &bull; {currentVehicle.transmission} &bull; {currentVehicle.fuel_type}
                    </div>

                    <hr className="my-3 text-muted" />

                    <div className="d-flex justify-content-between mb-2 small text-secondary">
                      <span>Daily Rate</span>
                      <span className="fw-semibold text-dark">LKR {currentVehicle.price_per_day.toLocaleString()}</span>
                    </div>
                    <div className="d-flex justify-content-between mb-2 small text-secondary">
                      <span>Duration</span>
                      <span className="fw-semibold text-dark">{pricing.days} Days</span>
                    </div>
                    {pricing.discountApplied && (
                      <div className="d-flex justify-content-between mb-2 small text-emerald-600">
                        <span>Weekly Rate Discount</span>
                        <span className="fw-semibold">Applied</span>
                      </div>
                    )}
                    <div className="d-flex justify-content-between mb-2 small text-secondary">
                      <span>Collision Damage Waiver</span>
                      <span className="badge bg-success-subtle text-success">Included Free</span>
                    </div>

                    <hr className="my-3 text-muted" />

                    <div className="d-flex justify-content-between align-items-center mb-4">
                      <span className="fw-bold text-dark">Estimated Total</span>
                      <span className="fs-4 fw-bold text-primary">LKR {pricing.total.toLocaleString()}</span>
                    </div>

                    <button
                      type="submit"
                      disabled={conflict.isConflict || pricing.days <= 0}
                      className="btn-search-fleet w-100"
                    >
                      <CheckCircle2 size={18} />
                      <span>Confirm Reservation</span>
                    </button>

                    <p className="text-center text-muted small mt-3 mb-0" style={{ fontSize: '0.75rem' }}>
                      <Shield size={12} className="inline me-1" /> No upfront credit card charges. Pay upon vehicle inspection in Negombo or BIA Airport.
                    </p>
                  </div>
                </div>
              </div>
            </form>
          )}
        </main>
      )}

      {/* VIEW: GUIDES */}
      {currentPage === 'guides' && (
        <main className="container py-4 flex-grow-1">
          <div className="mb-4">
            <span className="text-uppercase fw-bold text-amber-600 text-xs tracking-wider">LOCAL KNOWLEDGE</span>
            <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Sri Lanka Road Trip & Driving Guides</h1>
            <p className="text-secondary mb-0">Written by our Negombo fleet mechanics and concierge drivers.</p>
          </div>

          <div className="row g-4">
            <div className="col-lg-4 col-md-6">
              <div className="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div style={{ height: 180 }} className="bg-slate-100 overflow-hidden">
                  <img src="/assets/aistudio/Hero_38211381.png" alt="Guide 1" className="w-100 h-100 object-fit-cover" />
                </div>
                <div className="p-4 d-flex flex-column flex-grow-1">
                  <span className="badge bg-warning text-dark align-self-start mb-2">Travel Tips</span>
                  <h4 className="fw-bold mb-2 text-base text-slate-900">Essential Guide to Driving in Sri Lanka: Permits & Routes</h4>
                  <p className="text-secondary small flex-grow-1">International driving licences must be endorsed by the Automobile Association of Ceylon (AAC). SwiftDrive assists with pre-arrival permit endorsements.</p>
                  <button onClick={() => setCurrentPage('terms')} className="btn btn-outline-primary btn-sm rounded-pill mt-auto align-self-start">Read Guide &rarr;</button>
                </div>
              </div>
            </div>

            <div className="col-lg-4 col-md-6">
              <div className="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div style={{ height: 180 }} className="bg-slate-100 overflow-hidden">
                  <img src="/assets/vehicles/ioniq5.png" alt="Guide 2" className="w-100 h-100 object-fit-cover" />
                </div>
                <div className="p-4 d-flex flex-column flex-grow-1">
                  <span className="badge bg-emerald-600 text-white align-self-start mb-2">Green Travel</span>
                  <h4 className="fw-bold mb-2 text-base text-slate-900">Exploring Sri Lanka in an Electric Vehicle: Charging Map</h4>
                  <p className="text-secondary small flex-grow-1">Experience quiet cruising with our Hyundai Ioniq 5 and MG ZS EV. Includes free charging pass at our 60kW DC depot in Negombo.</p>
                  <button onClick={() => setCurrentPage('fleet')} className="btn btn-outline-primary btn-sm rounded-pill mt-auto align-self-start">Browse EV Fleet &rarr;</button>
                </div>
              </div>
            </div>

            <div className="col-lg-4 col-md-6">
              <div className="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div style={{ height: 180 }} className="bg-slate-100 overflow-hidden">
                  <img src="/assets/aistudio/Fleet_catalogue_fc688cfb.png" alt="Guide 3" className="w-100 h-100 object-fit-cover" />
                </div>
                <div className="p-4 d-flex flex-column flex-grow-1">
                  <span className="badge bg-blue-600 text-white align-self-start mb-2">Airport Guides</span>
                  <h4 className="fw-bold mb-2 text-base text-slate-900">BIA Airport Pickup vs Negombo City Depot Handover</h4>
                  <p className="text-secondary small flex-grow-1">Bandaranaike International Airport (CMB) is 12 mins from our garage. We meet your flight 24/7 right outside the terminal arrivals hall.</p>
                  <button onClick={() => setCurrentPage('contact')} className="btn btn-outline-primary btn-sm rounded-pill mt-auto align-self-start">Contact Desk &rarr;</button>
                </div>
              </div>
            </div>
          </div>
        </main>
      )}

      {/* VIEW: TERMS */}
      {currentPage === 'terms' && (
        <main className="container py-4 flex-grow-1" style={{ maxWidth: 960 }}>
          <div className="mb-4">
            <span className="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill fw-bold text-xs mb-2">LEGAL & INSURANCE</span>
            <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Rental Terms & Insurance Policy</h1>
            <p className="text-secondary mb-0">Driver licence requirements, CDW excess, and mileage policies.</p>
          </div>

          <div className="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
            <h4 className="fw-bold mb-3 text-slate-900">1. Sri Lankan Driving Licence Requirements</h4>
            <p className="text-secondary small leading-relaxed">
              Foreign national drivers must possess an International Driving Permit (IDP) endorsed by the Automobile Association of Ceylon (AAC), or a temporary permit issued by the Department of Motor Traffic (DMT). SwiftDrive provides advance document handling for arriving tourists.
            </p>

            <h4 className="fw-bold mb-3 text-slate-900 mt-4">2. Collision Damage Waiver (CDW)</h4>
            <p className="text-secondary small leading-relaxed">
              Every rental includes third-party liability and comprehensive CDW with capped excess. Optional Super CDW reduces customer liability to zero for minor accidental scrapes.
            </p>

            <h4 className="fw-bold mb-3 text-slate-900 mt-4">3. Mileage & Fuel Policy</h4>
            <p className="text-secondary small leading-relaxed">
              Standard daily allowance is 100 km/day (150 km/day for EVs). Excess mileage is billed between LKR 65 - 95/km depending on vehicle tier. Fuel is provided on a same-to-same return basis.
            </p>
          </div>
        </main>
      )}

      {/* VIEW: CONTACT */}
      {currentPage === 'contact' && (
        <main className="container py-4 flex-grow-1">
          <div className="mb-4">
            <span className="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill fw-bold text-xs mb-2">24/7 SUPPORT</span>
            <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Contact SwiftDrive Rentals</h1>
            <p className="text-secondary mb-0">Negombo depot, BIA airport meet-and-greet, and 24/7 WhatsApp concierge.</p>
          </div>

          <div className="row g-4">
            <div className="col-lg-5">
              <div className="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h5 className="fw-bold mb-4" style={{ color: '#0f3b57' }}>Headquarters & Desks</h5>
                <div className="mb-3">
                  <div className="fw-bold text-sm text-slate-900"><MapPin size={15} className="inline text-danger me-1" /> Negombo City Depot</div>
                  <div className="text-secondary text-xs">No. 48 Porutota Road, Negombo 11500, Sri Lanka</div>
                </div>
                <div className="mb-3">
                  <div className="fw-bold text-sm text-slate-900"><Plane size={15} className="inline text-primary me-1" /> BIA Airport Terminal Desk</div>
                  <div className="text-secondary text-xs">24/7 Flight-Tracked Arrivals Counter & VIP Parking</div>
                </div>
                <div className="mb-3">
                  <div className="fw-bold text-sm text-slate-900"><Phone size={15} className="inline text-success me-1" /> Phone & WhatsApp</div>
                  <div className="text-secondary text-xs">+94 77 123 4567 &bull; +94 71 987 6543</div>
                </div>
              </div>
            </div>

            <div className="col-lg-7">
              <div className="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h5 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>Send Us an Inquiry</h5>
                {inquirySent ? (
                  <div className="alert alert-success d-flex align-items-center">
                    <CheckCircle2 size={20} className="me-2" />
                    <div>Thank you! Your message has been sent to our Negombo depot. We will respond within 2 hours.</div>
                  </div>
                ) : (
                  <form onSubmit={(e) => { e.preventDefault(); setInquirySent(true); }}>
                    <div className="row g-3 mb-3">
                      <div className="col-md-6">
                        <label className="form-label small fw-bold">Full Name</label>
                        <input type="text" className="form-control rounded-3" value={inquiryName} onChange={(e) => setInquiryName(e.target.value)} required placeholder="Ruwan Fernando" />
                      </div>
                      <div className="col-md-6">
                        <label className="form-label small fw-bold">Email Address</label>
                        <input type="email" className="form-control rounded-3" value={inquiryEmail} onChange={(e) => setInquiryEmail(e.target.value)} required placeholder="name@example.com" />
                      </div>
                    </div>
                    <div className="mb-3">
                      <label className="form-label small fw-bold">Message</label>
                      <textarea className="form-control rounded-3" rows={4} value={inquiryMessage} onChange={(e) => setInquiryMessage(e.target.value)} required placeholder="Ask about airport collection, van capacities, or child seats..."></textarea>
                    </div>
                    <button type="submit" className="btn btn-primary rounded-pill px-4 fw-semibold text-sm">
                      Send Inquiry &rarr;
                    </button>
                  </form>
                )}
              </div>
            </div>
          </div>
        </main>
      )}

      {/* VIEW: CUSTOMER DASHBOARD */}
      {currentPage === 'customer' && (
        <main className="container py-4 flex-grow-1">
          <div className="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
              <span className="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-bold mb-1">CUSTOMER PORTAL</span>
              <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Welcome, Nimali Perera</h1>
              <p className="text-secondary mb-0">Track active bookings, airport handover vouchers, and verified driver licence.</p>
            </div>
            <button onClick={() => setCurrentPage('fleet')} className="btn btn-primary rounded-pill px-4 text-sm">
              <Plus size={15} className="inline me-1" /> Rent Another Car
            </button>
          </div>

          <div className="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h4 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>Active & Upcoming Reservations</h4>
            <div className="table-responsive">
              <table className="table table-hover align-middle mb-0">
                <thead className="table-light text-xs">
                  <tr>
                    <th>Ref #</th>
                    <th>Vehicle</th>
                    <th>Branch</th>
                    <th>Dates</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Voucher</th>
                  </tr>
                </thead>
                <tbody className="text-sm">
                  {bookings.map((b) => {
                    const veh = vehicles.find(v => v.id === b.vehicleId);
                    return (
                      <tr key={b.id}>
                        <td><strong className="text-primary font-monospace">{b.ref}</strong></td>
                        <td>
                          <div className="fw-bold">{veh?.make} {veh?.model}</div>
                          <span className="badge bg-secondary-subtle text-dark border text-xs">{veh?.category.toUpperCase()}</span>
                        </td>
                        <td><small className="text-secondary">{b.branch}</small></td>
                        <td>
                          <small className="d-block">{b.pickupDate}</small>
                          <small className="text-muted">to {b.returnDate} ({b.totalDays} Days)</small>
                        </td>
                        <td className="fw-bold text-dark">LKR {b.totalAmount.toLocaleString()}</td>
                        <td>
                          <span className="badge bg-success-subtle text-success text-capitalize">{b.status}</span>
                        </td>
                        <td>
                          <button
                            onClick={() => alert(`Digital Rental Agreement ${b.ref} downloaded for ${b.customerName}.`)}
                            className="btn btn-outline-secondary btn-sm rounded-pill text-xs d-flex align-items-center gap-1"
                          >
                            <Download size={13} /> Voucher
                          </button>
                        </td>
                      </tr>
                    );
                  })}
                </tbody>
              </table>
            </div>
          </div>
        </main>
      )}

      {/* VIEW: STAFF DASHBOARD */}
      {currentPage === 'staff' && (
        <main className="container py-4 flex-grow-1">
          <div className="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
              <span className="badge bg-warning text-dark px-3 py-1 rounded-pill small fw-bold mb-1">OPERATIONS DESK</span>
              <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Negombo & BIA Dispatch Desk</h1>
              <p className="text-secondary mb-0">Vehicle handovers, key management, licence verification, and return inspections.</p>
            </div>
            <div className="d-flex gap-2">
              <button onClick={() => setCurrentPage('fleet_manage')} className="btn btn-outline-primary rounded-pill px-3 text-xs">
                Fleet Inventory
              </button>
              <button onClick={() => setCurrentPage('admin')} className="btn btn-outline-danger rounded-pill px-3 text-xs">
                Admin Panel
              </button>
            </div>
          </div>

          <div className="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h4 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>Dispatch & Handover Queue</h4>
            <div className="table-responsive">
              <table className="table table-hover align-middle mb-0 text-sm">
                <thead className="table-light text-xs">
                  <tr>
                    <th>Ref Code</th>
                    <th>Customer & Licence</th>
                    <th>Vehicle Assigned</th>
                    <th>Pickup Branch & Dates</th>
                    <th>Status</th>
                    <th className="text-end">Staff Handover Action</th>
                  </tr>
                </thead>
                <tbody>
                  {bookings.map((b) => {
                    const veh = vehicles.find(v => v.id === b.vehicleId);
                    return (
                      <tr key={b.id}>
                        <td><strong className="text-primary font-monospace">{b.ref}</strong></td>
                        <td>
                          <div className="fw-bold">{b.customerName}</div>
                          <span className="badge bg-info-subtle text-info border text-xs">{b.licence}</span>
                        </td>
                        <td>
                          <div className="fw-bold">{veh?.make} {veh?.model}</div>
                          <span className="font-monospace text-xs text-muted">{veh?.registration_number}</span>
                        </td>
                        <td>
                          <div className="text-xs fw-semibold text-slate-800">{b.branch}</div>
                          <div className="text-xs text-muted">{b.pickupDate} &rarr; {b.returnDate}</div>
                        </td>
                        <td>
                          <span className={`badge ${b.status === 'active' ? 'bg-primary' : b.status === 'confirmed' ? 'bg-warning text-dark' : 'bg-success'}`}>
                            {b.status.toUpperCase()}
                          </span>
                        </td>
                        <td className="text-end">
                          {b.status === 'confirmed' ? (
                            <button
                              onClick={() => {
                                setBookings(bookings.map(item => item.id === b.id ? { ...item, status: 'active' } : item));
                              }}
                              className="btn btn-sm btn-success rounded-pill px-3 text-xs d-inline-flex align-items-center gap-1"
                            >
                              <Key size={13} /> Handover Keys
                            </button>
                          ) : b.status === 'active' ? (
                            <button
                              onClick={() => {
                                setBookings(bookings.map(item => item.id === b.id ? { ...item, status: 'completed' } : item));
                              }}
                              className="btn btn-sm btn-primary rounded-pill px-3 text-xs d-inline-flex align-items-center gap-1"
                            >
                              <CheckCircle2 size={13} /> Mark Returned
                            </button>
                          ) : (
                            <span className="text-muted text-xs">Checked In</span>
                          )}
                        </td>
                      </tr>
                    );
                  })}
                </tbody>
              </table>
            </div>
          </div>
        </main>
      )}

      {/* VIEW: FLEET MANAGER DASHBOARD */}
      {currentPage === 'fleet_manage' && (
        <main className="container py-4 flex-grow-1">
          <div className="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
              <span className="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-bold mb-1">FLEET CONTROLLER</span>
              <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>Negombo Fleet Inventory</h1>
              <p className="text-secondary mb-0">Manage units available, pricing tiers in LKR, and active status.</p>
            </div>
            <button
              onClick={() => {
                const newMake = prompt('Enter Vehicle Make (e.g. Nissan):', 'Nissan');
                const newModel = prompt('Enter Vehicle Model (e.g. X-Trail Hybrid):', 'X-Trail Hybrid');
                if (newMake && newModel) {
                  const newCar: Vehicle = {
                    id: Date.now(),
                    make: newMake,
                    model: newModel,
                    year: 2024,
                    category: 'suv',
                    transmission: 'Automatic',
                    fuel_type: 'Hybrid',
                    seats: 5,
                    price_per_day: 16000,
                    price_per_week: 96000,
                    available: 1,
                    units_available: 2,
                    registration_number: `WP-CB${Math.floor(10 + Math.random() * 89)}-${Math.floor(1000 + Math.random() * 8999)}`,
                    image_url: '/assets/vehicles/crv.png'
                  };
                  setVehicles([...vehicles, newCar]);
                  alert(`Added ${newMake} ${newModel} to fleet.`);
                }
              }}
              className="btn btn-primary rounded-pill px-4 text-sm"
            >
              <Plus size={15} className="inline me-1" /> Add New Vehicle
            </button>
          </div>

          <div className="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div className="table-responsive">
              <table className="table table-hover align-middle mb-0 text-sm">
                <thead className="table-light text-xs">
                  <tr>
                    <th>Vehicle</th>
                    <th>Reg #</th>
                    <th>Category</th>
                    <th>Rates (LKR)</th>
                    <th>Units Available</th>
                    <th>Status</th>
                    <th className="text-end">Toggle</th>
                  </tr>
                </thead>
                <tbody>
                  {vehicles.map((v) => (
                    <tr key={v.id}>
                      <td>
                        <div className="d-flex align-items-center gap-2">
                          <img src={v.image_url} alt={v.make} style={{ width: 50, height: 32, objectFit: 'cover' }} className="rounded border" />
                          <div>
                            <div className="fw-bold">{v.make} {v.model} ({v.year})</div>
                            <small className="text-muted">{v.transmission} &bull; {v.fuel_type} &bull; {v.seats} Seats</small>
                          </div>
                        </div>
                      </td>
                      <td><span className="font-monospace fw-bold text-muted text-xs">{v.registration_number}</span></td>
                      <td><span className="badge bg-secondary-subtle text-dark border text-uppercase text-xs">{v.category}</span></td>
                      <td>
                        <div className="fw-bold">LKR {v.price_per_day.toLocaleString()}/day</div>
                        <div className="text-muted text-xs">LKR {v.price_per_week.toLocaleString()}/wk</div>
                      </td>
                      <td>
                        <div className="d-flex align-items-center gap-1">
                          <button
                            onClick={() => {
                              setVehicles(vehicles.map(item => item.id === v.id ? { ...item, units_available: Math.max(0, item.units_available - 1) } : item));
                            }}
                            className="btn btn-xs btn-outline-secondary px-1.5 py-0"
                          >-</button>
                          <span className="badge bg-light text-dark border px-2 py-1">{v.units_available} Units</span>
                          <button
                            onClick={() => {
                              setVehicles(vehicles.map(item => item.id === v.id ? { ...item, units_available: item.units_available + 1 } : item));
                            }}
                            className="btn btn-xs btn-outline-secondary px-1.5 py-0"
                          >+</button>
                        </div>
                      </td>
                      <td>
                        {v.available ? (
                          <span className="badge bg-success-subtle text-success">Active</span>
                        ) : (
                          <span className="badge bg-danger-subtle text-danger">Inactive</span>
                        )}
                      </td>
                      <td className="text-end">
                        <button
                          onClick={() => {
                            setVehicles(vehicles.map(item => item.id === v.id ? { ...item, available: item.available ? 0 : 1 } : item));
                          }}
                          className="btn btn-sm btn-outline-secondary rounded-pill text-xs"
                        >
                          {v.available ? 'Deactivate' : 'Activate'}
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </main>
      )}

      {/* VIEW: ADMIN SUPER DASHBOARD */}
      {currentPage === 'admin' && (
        <main className="container py-4 flex-grow-1">
          <div className="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
              <span className="badge bg-danger text-white px-3 py-1 rounded-pill small fw-bold mb-1">SUPER ADMIN HQ</span>
              <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>SwiftDrive Executive Overview</h1>
              <p className="text-secondary mb-0">Real-time revenue metrics, fleet utilization, and user accounts.</p>
            </div>
            <div className="d-flex gap-2">
              <button onClick={() => setCurrentPage('fleet_manage')} className="btn btn-outline-primary rounded-pill px-3 text-xs">
                Fleet Controller
              </button>
              <button onClick={() => setCurrentPage('staff')} className="btn btn-outline-warning rounded-pill px-3 text-xs text-dark">
                Staff Operations
              </button>
            </div>
          </div>

          {/* Metric Cards */}
          <div className="row g-3 mb-4">
            <div className="col-lg-3 col-sm-6">
              <div className="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <span className="text-secondary text-xs fw-bold">TOTAL REVENUE (LKR)</span>
                <h3 className="fw-bold mb-0 text-dark">LKR {bookings.reduce((sum, b) => sum + b.totalAmount, 0).toLocaleString()}</h3>
                <small className="text-emerald-600 fw-semibold text-xs">+18.5% this month</small>
              </div>
            </div>
            <div className="col-lg-3 col-sm-6">
              <div className="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <span className="text-secondary text-xs fw-bold">REGISTERED FLEET</span>
                <h3 className="fw-bold mb-0 text-dark">{vehicles.length} Vehicles</h3>
                <small className="text-secondary text-xs">Across all 5 categories</small>
              </div>
            </div>
            <div className="col-lg-3 col-sm-6">
              <div className="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <span className="text-secondary text-xs fw-bold">ACTIVE BOOKINGS</span>
                <h3 className="fw-bold mb-0 text-dark">{bookings.length} Bookings</h3>
                <small className="text-primary fw-semibold text-xs">100% On-time dispatch</small>
              </div>
            </div>
            <div className="col-lg-3 col-sm-6">
              <div className="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <span className="text-secondary text-xs fw-bold">DEPOT LOCATION</span>
                <h3 className="fw-bold mb-0 text-slate-800">Negombo</h3>
                <small className="text-secondary text-xs">BIA Airport Desk: 24/7</small>
              </div>
            </div>
          </div>

          <div className="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h4 className="fw-bold mb-3" style={{ color: '#0f3b57' }}>User Roles & Privileges</h4>
            <div className="table-responsive">
              <table className="table table-hover align-middle mb-0 text-sm">
                <thead className="table-light text-xs">
                  <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Licence #</th>
                    <th>Contact</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div className="fw-bold">Kapila Wijesinghe</div>
                      <small className="text-muted">admin@swiftdrive.lk</small>
                    </td>
                    <td><span className="badge bg-danger">ADMIN</span></td>
                    <td><span className="font-monospace text-xs">WP-B902188</span></td>
                    <td><span className="text-xs text-secondary">+94 77 123 4567</span></td>
                  </tr>
                  <tr>
                    <td>
                      <div className="fw-bold">Dilshan Fernando</div>
                      <small className="text-muted">staff@swiftdrive.lk</small>
                    </td>
                    <td><span className="badge bg-warning text-dark">STAFF</span></td>
                    <td><span className="font-monospace text-xs">WP-B884210</span></td>
                    <td><span className="text-xs text-secondary">+94 71 987 6543</span></td>
                  </tr>
                  <tr>
                    <td>
                      <div className="fw-bold">Nimali Perera</div>
                      <small className="text-muted">customer@swiftdrive.lk</small>
                    </td>
                    <td><span className="badge bg-secondary-subtle text-dark border">CUSTOMER</span></td>
                    <td><span className="font-monospace text-xs">WP-B441902</span></td>
                    <td><span className="text-xs text-secondary">+94 76 555 1234</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </main>
      )}

      {/* VIEW: PHP & SQL ARCHITECTURE VIEWER */}
      {currentPage === 'php_source' && (
        <main className="container py-4 flex-grow-1" style={{ maxWidth: 1040 }}>
          <div className="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
              <span className="badge bg-amber-500 text-slate-950 px-3 py-1 rounded-pill small fw-bold mb-1">PHP 8+ & MYSQL ARTIFACTS</span>
              <h1 className="fw-bold mb-1" style={{ fontSize: '2.2rem', color: '#0f3b57' }}>PHP Backend Architecture & db.sql</h1>
              <p className="text-secondary mb-0">Pristine production-grade files generated on the root workspace for XAMPP / LAMP / cPanel deployment.</p>
            </div>
            <button onClick={() => setCurrentPage('home')} className="btn btn-outline-secondary rounded-pill px-4 text-sm">
              &larr; Back to App
            </button>
          </div>

          <div className="row g-4">
            <div className="col-md-4">
              <div className="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 className="fw-bold mb-3 text-slate-900">Project Files on Disk</h6>
                <div className="d-flex flex-column gap-1 text-xs font-monospace">
                  <div className="p-2 rounded bg-amber-50 text-amber-900 fw-bold border border-amber-200">/db.sql (MySQL 8+ Schema & Seed)</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/config/db.php (MySQLi Prepared Stmts)</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/includes/auth.php (Sessions & RBAC)</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/includes/header.php & footer.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/assets/css/custom.css</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/assets/js/app.js</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/index.php, /fleet.php, /booking.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/login.php, /register.php, /logout.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/profile.php, /guides.php, /terms.php, /contact.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/dashboards/customer.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/dashboards/staff.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/dashboards/fleet_manage.php</div>
                  <div className="p-2 rounded bg-slate-50 text-slate-800 border">/dashboards/admin.php</div>
                </div>
              </div>
            </div>

            <div className="col-md-8">
              <div className="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 className="fw-bold mb-2 text-slate-900">Database Schema Preview (db.sql)</h5>
                <p className="text-secondary small mb-3">Includes users, vehicles (categories economy, suv, van, luxury, ev; available TINYINT, units_available INT), bookings, inquiries, reviews, and blog_posts with 13 vehicles and 3 demo logins.</p>
                <div className="p-3 bg-slate-900 text-slate-200 rounded-3 overflow-auto text-xs font-monospace" style={{ maxHeight: 420 }}>
                  <pre className="mb-0">{`-- SwiftDrive Rentals - Database Schema & Seed Data (MySQL 8.0+)
CREATE DATABASE IF NOT EXISTS \`swiftdrive_rentals\`;
USE \`swiftdrive_rentals\`;

CREATE TABLE \`vehicles\` (
  \`id\` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  \`make\` VARCHAR(60) NOT NULL,
  \`model\` VARCHAR(80) NOT NULL,
  \`year\` INT UNSIGNED NOT NULL,
  \`category\` ENUM('economy', 'suv', 'van', 'luxury', 'ev') NOT NULL,
  \`transmission\` ENUM('Automatic', 'Manual') NOT NULL DEFAULT 'Automatic',
  \`fuel_type\` ENUM('Hybrid', 'Petrol', 'Diesel', 'Electric') NOT NULL DEFAULT 'Petrol',
  \`seats\` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  \`price_per_day\` DECIMAL(10,2) NOT NULL,
  \`price_per_week\` DECIMAL(10,2) NOT NULL,
  \`available\` TINYINT NOT NULL DEFAULT 1,
  \`units_available\` INT NOT NULL DEFAULT 1,
  \`registration_number\` VARCHAR(30) NOT NULL UNIQUE,
  \`image_url\` VARCHAR(255) NOT NULL,
  PRIMARY KEY (\`id\`)
) ENGINE=InnoDB;

-- Demo accounts (passwords hashed with bcrypt)
-- admin@swiftdrive.lk   -> Admin@123
-- staff@swiftdrive.lk   -> Staff@123
-- customer@swiftdrive.lk -> Customer@123`}</pre>
                </div>
              </div>
            </div>
          </div>
        </main>
      )}

      {/* Global Site Footer (Matches Figma Footer_5cf7feaf.png) */}
      {currentPage !== 'booking' && (
        <footer className="site-footer text-white pt-5 pb-4 mt-auto">
          <div className="container">
            <div className="row g-4 mb-4">
              <div className="col-lg-4 col-md-6">
                <div className="d-flex align-items-center mb-3">
                  <div className="brand-badge brand-badge-light me-2 d-flex align-items-center justify-content-center">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2">
                      <path d="M4 19L9 5" />
                      <path d="M20 19L15 5" />
                      <line x1="12" y1="5" x2="12" y2="9" />
                      <line x1="12" y1="13" x2="12" y2="15" />
                      <line x1="12" y1="19" x2="12" y2="21" />
                    </svg>
                  </div>
                  <div>
                    <h5 className="mb-0 fw-bold text-white">SwiftDrive Rentals</h5>
                    <small className="text-white-50">Self-drive car rentals in Negombo, Sri Lanka.</small>
                  </div>
                </div>
                <p className="text-white-50 small mb-3">
                  Your trusted island-wide car rental partner headquartered in Negombo, just 12 minutes from Bandaranaike International Airport (BIA). Fully insured, modern hybrid, SUV, EV, and passenger van fleet.
                </p>
                <div className="d-flex align-items-center gap-2 text-white-50 small">
                  <MapPin size={14} className="text-amber-400" />
                  <span>No. 48 Porutota Road, Negombo 11500, Sri Lanka</span>
                </div>
              </div>

              <div className="col-lg-2 col-md-6">
                <h6 className="text-uppercase fw-bold text-amber-400 mb-3 small">Quick Links</h6>
                <ul className="list-unstyled small mb-0 d-flex flex-column gap-2 text-white-50">
                  <li><button onClick={() => setCurrentPage('home')} className="btn btn-link text-white-50 p-0 text-decoration-none text-xs">Home</button></li>
                  <li><button onClick={() => setCurrentPage('fleet')} className="btn btn-link text-white-50 p-0 text-decoration-none text-xs">Our Fleet</button></li>
                  <li><button onClick={() => setCurrentPage('guides')} className="btn btn-link text-white-50 p-0 text-decoration-none text-xs">Road Trip Guides</button></li>
                  <li><button onClick={() => setCurrentPage('terms')} className="btn btn-link text-white-50 p-0 text-decoration-none text-xs">Terms & Insurance</button></li>
                  <li><button onClick={() => setCurrentPage('contact')} className="btn btn-link text-white-50 p-0 text-decoration-none text-xs">Contact Desk</button></li>
                </ul>
              </div>

              <div className="col-lg-3 col-md-6">
                <h6 className="text-uppercase fw-bold text-amber-400 mb-3 small">Categories</h6>
                <ul className="list-unstyled small mb-0 d-flex flex-column gap-2 text-white-50 text-xs">
                  <li>Economy Hybrids (Suzuki WagonR, Toyota Axio)</li>
                  <li>SUVs (Honda CR-V, Toyota Rush, Prado)</li>
                  <li>Vans (10-Seater Toyota KDH, NV350)</li>
                  <li>Luxury (Mercedes-Benz C200, BMW 520d)</li>
                  <li>100% Electric (Hyundai Ioniq 5, MG ZS EV)</li>
                </ul>
              </div>

              <div className="col-lg-3 col-md-6">
                <h6 className="text-uppercase fw-bold text-amber-400 mb-3 small">Airport Pickup & Help</h6>
                <p className="text-white-50 small mb-2 text-xs">
                  <strong>24/7 BIA Desk:</strong> We provide flight-tracked meet-and-greet outside Bandaranaike International Airport terminal.
                </p>
                <div className="small text-white-50 mb-1 text-xs">
                  <Phone size={12} className="inline text-amber-400 me-1" /> +94 77 123 4567
                </div>
                <div className="small text-white-50 text-xs">
                  <Mail size={12} className="inline text-amber-400 me-1" /> reservations@swiftdrive.lk
                </div>
              </div>
            </div>

            <hr className="border-secondary my-4" />

            <div className="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
              <div className="mb-2 mb-md-0">
                &copy; {new Date().getFullYear()} <strong>SwiftDrive Rentals</strong>. All rights reserved. Registered under Sri Lanka Tourism Development Authority (SLTDA).
              </div>
              <div className="d-flex align-items-center gap-3">
                <span className="text-white d-flex align-items-center gap-1"><MapPin size={13} /> Negombo, Sri Lanka</span>
                <button onClick={() => setCurrentPage('terms')} className="btn btn-link text-white-50 p-0 text-decoration-none text-xs">Privacy & Terms</button>
              </div>
            </div>
          </div>
        </footer>
      )}

      {/* Minimal Checkout Footer when on Booking Screen (Matches Figma Checkout_footer_dd427fad.png) */}
      {currentPage === 'booking' && (
        <footer className="checkout-footer py-3 border-top mt-auto bg-light">
          <div className="container d-flex justify-content-between align-items-center small text-secondary">
            <div>
              <strong>SwiftDrive Rentals</strong> &bull; Self-drive vehicle hire in Negombo, Sri Lanka
            </div>
            <div className="d-flex align-items-center gap-3">
              <span className="d-flex align-items-center gap-1"><MapPin size={13} /> Negombo, Sri Lanka</span>
              <span className="d-none d-md-flex align-items-center gap-1"><ShieldCheck size={13} /> SSL 256-Bit Encrypted</span>
            </div>
          </div>
        </footer>
      )}

    </div>
  );
}
