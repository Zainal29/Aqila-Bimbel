<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Booking & Slot Locking
    |--------------------------------------------------------------------------
    */
    'slot_lock_minutes' => (int) env('BIMBEL_SLOT_LOCK_MINUTES', 60),
    'booking_lead_time_hours' => (int) env('BIMBEL_BOOKING_LEAD_TIME_HOURS', 12),
    'invoice_recreation_max_per_hour' => (int) env('BIMBEL_INVOICE_RECREATION_MAX_PER_HOUR', 3),

    /*
    |--------------------------------------------------------------------------
    | Auto-Dispatch & SLA
    |--------------------------------------------------------------------------
    */
    'dispatch_sla_minutes' => (int) env('BIMBEL_DISPATCH_SLA_MINUTES', 30),
    'dispatch_max_candidates' => (int) env('BIMBEL_DISPATCH_MAX_CANDIDATES', 3),

    /*
    |--------------------------------------------------------------------------
    | Session Execution, Live GPS & Geofencing
    |--------------------------------------------------------------------------
    */
    'geofence_max_distance_meters' => (int) env('BIMBEL_GEOFENCE_MAX_DISTANCE_METERS', 200),
    'gps_redis_ttl_minutes' => (int) env('BIMBEL_GPS_REDIS_TTL_MINUTES', 60),
    'reschedule_min_hours' => (int) env('BIMBEL_RESCHEDULE_MIN_HOURS', 6),
    'zoom_join_before_minutes' => (int) env('BIMBEL_ZOOM_JOIN_BEFORE_MINUTES', 15),

    /*
    |--------------------------------------------------------------------------
    | Escrow & Mentor Onboarding
    |--------------------------------------------------------------------------
    */
    'escrow_settlement_hours' => (int) env('BIMBEL_ESCROW_SETTLEMENT_HOURS', 24),
    'mentor_max_revisions' => (int) env('BIMBEL_MENTOR_MAX_REVISIONS', 3),

    /*
    |--------------------------------------------------------------------------
    | Document Storage
    |--------------------------------------------------------------------------
    */
    'private_disk' => env('BIMBEL_PRIVATE_DISK', 'private'),
    'signed_url_ttl_minutes' => (int) env('BIMBEL_SIGNED_URL_TTL_MINUTES', 15),
];
