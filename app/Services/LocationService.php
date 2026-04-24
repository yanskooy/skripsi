<?php

namespace App\Services;

class LocationService
{
    /**
     * Calculate distance between two coordinates using Haversine formula
     * 
     * @param float $lat1 Latitude of first point
     * @param float $lon1 Longitude of first point
     * @param float $lat2 Latitude of second point
     * @param float $lon2 Longitude of second point
     * @return float Distance in meters
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius of the Earth in meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c;

        return round($distance, 2);
    }

    /**
     * Validate if location is within allowed distance from office
     * 
     * @param float $lat Latitude of user location
     * @param float $lon Longitude of user location
     * @param float $officeLat Latitude of office
     * @param float $officeLon Longitude of office
     * @param float $maxDistance Maximum allowed distance in meters (default: 500)
     * @return array ['valid' => bool, 'distance' => float]
     */
    public static function validateLocation($lat, $lon, $officeLat, $officeLon, $maxDistance = 500)
    {
        $distance = self::calculateDistance($lat, $lon, $officeLat, $officeLon);

        return [
            'valid' => $distance <= $maxDistance,
            'distance' => $distance,
        ];
    }
}

