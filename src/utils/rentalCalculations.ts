/**
 * Pure calculation & business logic for SwiftDrive Rentals
 */

export interface Vehicle {
  id: number;
  make: string;
  model: string;
  year: number;
  category: 'economy' | 'suv' | 'van' | 'luxury' | 'ev';
  transmission: 'Automatic' | 'Manual';
  fuel_type: 'Hybrid' | 'Petrol' | 'Diesel' | 'Electric';
  seats: number;
  luggage_capacity?: number;
  price_per_day: number;
  price_per_week: number;
  available: number;
  units_available: number;
  registration_number: string;
  image_url: string;
  features?: string;
}

export interface BookingSlot {
  vehicleId: number;
  pickupDate: string; // YYYY-MM-DD
  returnDate: string; // YYYY-MM-DD
}

/**
 * Calculate rental duration and price with weekly discount tiers
 */
export function calculateRentalCost(
  dailyRate: number,
  weeklyRate: number,
  pickupDate: string,
  returnDate: string
): { days: number; total: number; discountApplied: boolean } {
  if (!pickupDate || !returnDate) {
    return { days: 0, total: 0, discountApplied: false };
  }

  const p = new Date(pickupDate);
  const r = new Date(returnDate);

  if (isNaN(p.getTime()) || isNaN(r.getTime()) || r <= p) {
    return { days: 0, total: 0, discountApplied: false };
  }

  const diffMs = r.getTime() - p.getTime();
  const days = Math.ceil(diffMs / (1000 * 60 * 60 * 24));

  if (days <= 0) {
    return { days: 0, total: 0, discountApplied: false };
  }

  const effectiveWeeklyRate = weeklyRate > 0 ? weeklyRate : dailyRate * 6;

  if (days >= 7) {
    const weeks = Math.floor(days / 7);
    const remDays = days % 7;
    const total = weeks * effectiveWeeklyRate + remDays * dailyRate;
    return { days, total, discountApplied: true };
  }

  return { days, total: days * dailyRate, discountApplied: false };
}

/**
 * Check if a vehicle is already reserved for overlapping dates
 */
export function checkBookingConflict(
  vehicleId: number,
  pickupDate: string,
  returnDate: string,
  existingBookings: BookingSlot[]
): { isConflict: boolean; message?: string } {
  if (!pickupDate || !returnDate) {
    return { isConflict: false };
  }

  const p = new Date(pickupDate);
  const r = new Date(returnDate);

  if (r <= p) {
    return {
      isConflict: true,
      message: 'Return date must be at least 1 day after pickup date.',
    };
  }

  for (const b of existingBookings) {
    if (b.vehicleId === vehicleId) {
      const existStart = new Date(b.pickupDate);
      const existEnd = new Date(b.returnDate);

      // Overlap condition: startA <= endB && endA >= startB
      if (p <= existEnd && r >= existStart) {
        return {
          isConflict: true,
          message: 'Vehicle already booked for these dates. Choose different dates to continue.',
        };
      }
    }
  }

  return { isConflict: false };
}

/**
 * Validate driving licence format
 */
export function validateDrivingLicence(licence: string): {
  isValid: boolean;
  type: 'SriLankan' | 'International' | 'Invalid';
} {
  const clean = licence.trim();
  if (clean.length < 5) {
    return { isValid: false, type: 'Invalid' };
  }

  // Sri Lankan licence pattern (e.g. WP-B1234567, B1234567)
  const slPattern = /^(WP-)?[A-Z]{1,2}[- ]?\d{5,8}$/i;
  if (slPattern.test(clean)) {
    return { isValid: true, type: 'SriLankan' };
  }

  // International driving permit or overseas licence format
  const idpPattern = /^[A-Z0-9-]{6,20}$/i;
  if (idpPattern.test(clean)) {
    return { isValid: true, type: 'International' };
  }

  return { isValid: false, type: 'Invalid' };
}
