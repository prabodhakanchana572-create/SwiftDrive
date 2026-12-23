import test from 'node:test';
import assert from 'node:assert/strict';
import {
  calculateRentalCost,
  checkBookingConflict,
  validateDrivingLicence,
} from './rentalCalculations';

test('calculateRentalCost calculates exact daily rate for short trips', () => {
  const result = calculateRentalCost(9500, 57000, '2027-01-01', '2027-01-04');
  assert.equal(result.days, 3);
  assert.equal(result.total, 28500);
  assert.equal(result.discountApplied, false);
});

test('calculateRentalCost applies weekly package rate for 7+ days', () => {
  // 9 days: 1 week (57,000) + 2 extra days (2 * 9,500 = 19,000) = 76,000
  const result = calculateRentalCost(9500, 57000, '2027-01-08', '2027-01-17');
  assert.equal(result.days, 9);
  assert.equal(result.total, 76000);
  assert.equal(result.discountApplied, true);
});

test('checkBookingConflict detects collision matching Figma mockup date range', () => {
  const existingBookings = [
    {
      vehicleId: 2, // Toyota Corolla Axio
      pickupDate: '2027-01-08',
      returnDate: '2027-01-17',
    },
  ];

  // Overlapping request
  const conflict = checkBookingConflict(2, '2027-01-10', '2027-01-15', existingBookings);
  assert.equal(conflict.isConflict, true);

  // Non-overlapping request for same car
  const noConflict = checkBookingConflict(2, '2027-01-20', '2027-01-25', existingBookings);
  assert.equal(noConflict.isConflict, false);

  // Different car on same dates
  const differentCar = checkBookingConflict(4, '2027-01-10', '2027-01-15', existingBookings);
  assert.equal(differentCar.isConflict, false);
});

test('validateDrivingLicence validates Sri Lankan and International formats', () => {
  assert.equal(validateDrivingLicence('WP-B441902').isValid, true);
  assert.equal(validateDrivingLicence('B902188').isValid, true);
  assert.equal(validateDrivingLicence('AUS-12345-NSW').isValid, true);
  assert.equal(validateDrivingLicence('12').isValid, false);
});
