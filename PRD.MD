# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Project Name: Bimbel Aqila — On-Demand Tutoring & LMS Ecosystem
**Version:** 1.0 (Production Architecture)  
**Tech Stack:** Laravel 13 (PHP 8.3+), MySQL 8.0+, Redis, Laravel Reverb (WebSockets), Laravel Horizon (Queues), Laravel Sanctum, Spatie Permission, DomPDF, Maatwebsite Excel.

---

## 0. AI CODING AGENT DIRECTIVES (READ THIS FIRST)
When generating code, migrations, services, or tests for this repository, you MUST strictly adhere to these architectural rules:
1. **Architecture Pattern:** Use **Thin Controllers + FormRequests + Actions (`app/Actions/`) + Services (`app/Services/`)**. Never put complex business logic, DB transactions, or third-party API calls inside Controllers.
2. **Laravel 13 & PHP 8.3+ Conventions:** Use native PHP 8.3+ attributes on Eloquent models (`#[Table]`, `#[Fillable]`, `#[Hidden]`, `#[Casts]`) and native PHP `enum` classes (`app/Enums/`) for all status fields.
3. **Zero Placeholders:** Write complete, runnable, strongly-typed code. Never leave `// TODO` or `// implement logic here`.
4. **Concurrency & Financial Integrity:** Any mutation involving slot locking, payment webhooks, dispatch SLA acceptance, or escrow payouts MUST run inside `DB::transaction()` with pessimistic locking (`lockForUpdate()`).
5. **Security First:** Never hardcode secrets. All uploaded sensitive documents (CV, Ijazah, Bukti Transfer, Rapor PDF) must be stored on a `private` disk and served exclusively via time-limited signed URLs.

---

## 1. PRODUCT OVERVIEW & CORE VALUE PROPOSITION
**Bimbel Aqila** is an integrated on-demand tutoring platform and Learning Management System (LMS) for **TK, SD, and SMP** students. It combines:
1. **Geo-Matching & Auto-Dispatch ("Gojek-Style"):** Matches students with active, verified tutors within their service radius using Bounding Box + Haversine calculations, enforcing a 30-minute SLA acceptance window.
2. **Multi-Mode Learning:** Supports `HomeVisit` (with real-time GPS tracking and `< 200m` arrival geofencing), `TempatMentor` (at tutor's location), and `Online` (automated Zoom session management), across `Privat` (1-on-1) and `Reguler` (group) methods.
3. **24-Hour Escrow & Quality Assurance:** Tutor session fees are held in a 24-hour `pending_settlement` escrow post-session, allowing parents/students to confirm completion or raise a dispute before funds become eligible for payroll.

---

## 2. USER ROLES & ACCESS CONTROL (RBAC)
1. **Public Visitor (Unauthenticated):** Browses landing page, tutor profiles, public `LIVE_SHARING` schedules, submits student registration, or submits tutor self-registration (protected by Cloudflare Turnstile).
2. **Siswa / Orang Tua (`role: siswa`):** Account is provisioned automatically *only after* Xendit payment settles (`PAID`). Accesses LMS dashboard, live mentor tracking, Zoom links, homework, official PDF reports, 1–5 star ratings, reschedule requests, and 24h session disputes.
3. **Mitra Pengajar (`role: mentor`):** Self-registers and undergoes Admin verification (`pending` -> `revision` [max 3x] -> `active` / `rejected`). Manages online/offline availability, accepts/rejects dispatched orders within 30m SLA, executes sessions (GPS tracking/Zoom), logs attendance/materials/grades, hosts free `LIVE_SHARING` webinars, and monitors escrow wallet.
4. **Admin Operasional (`role: admin`):** Manages dispatch escalations & `waiting_list` matching, verifies mentor onboarding documents, approves/rejects reschedule requests (`>= H-6h`), mediates 24h session disputes, validates/publishes official PDF reports, processes prorated refunds, and executes batch tutor payroll.

---

## 3. FUNCTIONAL REQUIREMENTS & ACCEPTANCE CRITERIA

### Module A: Student Registration, Geo-Matching & Payment (Public -> LMS)
* **FR-A1 (Catalog & Input):** Visitor selects `metode_belajar` (`Privat`|`Reguler`), `mode_layanan` (`HomeVisit`|`TempatMentor`|`Online`), `jenjang` (`TK`|`SD`|`SMP`), `materi_dipilih`, student/parent biodata, and GPS pinpoint (`latitude`, `longitude`), validated with Cloudflare Turnstile.
* **FR-A2 (Geo-Matching Engine):** System queries active, online mentors matching `materi`, `jenjang`, and `mode_layanan` using an SQL Bounding Box filter followed by Haversine distance calculation (`distance_km <= lokasi_mentors.radius_km`).
* **FR-A3 (Waiting List Fallback):** If no mentor or regular class quota is available, save `PENDAFTARAN` with `status = waiting_list` (`siswa_user_id = NULL`, unpaid) and notify parent via WA.
* **FR-A4 (Booking Lead Time & Soft-Lock):** First session must be `>= NOW() + 12 hours`. Upon selecting a mentor and time slot, execute an atomic transaction to insert `SLOT_LOCKS` (`expires_at = NOW() + 60 minutes`), set `PENDAFTARAN.status = menunggu_bayar`, and generate a Xendit Invoice (`POST /v2/invoices`).
* **FR-A5 (Dual-Layer Lock Expiration):** Release `SLOT_LOCKS` and set `PENDAFTARAN.status = batal_expired` via BOTH Xendit `EXPIRED`/`FAILED` webhooks AND a 1-minute scheduled Cron Sweeper (`bimbel:sweep-expired-locks`).
* **FR-A6 (Invoice Re-creation Guard):** Allow expired bookings to re-create an invoice up to **3 times/hour** (`RateLimiter` keyed by `pendaftaran_id + IP` + Turnstile). Must call Xendit `POST /v2/invoices/{old_id}/expire!` before issuing a new invoice to prevent double payment.
* **FR-A7 (Auth-First Xendit Webhook):** Endpoint `POST /api/webhooks/xendit` must verify `x-callback-token` using `hash_equals()` BEFORE checking event status, log `event_id` in `WEBHOOK_LOGS` for idempotency, and dispatch an async queue job on `PAID`/`SETTLED` to:
  1. Provision `USERS` (`role: siswa`) and link `PENDAFTARANS.siswa_user_id`.
  2. Convert `SLOT_LOCKS` to `permanent` and create `JADWALS` + `JADWAL_SISWAS`.
  3. Trigger Auto-Dispatch to Mentor Candidate #1.
  4. Send WA receipt + LMS credentials (stating mentor confirmation is in progress).

### Module B: Mentor Onboarding, Auto-Dispatch SLA & Session Execution
* **FR-B1 (Self-Registration & Revision Loop):** Tutor registers with CV, Ijazah, skills, and GPS radius (`status: pending`, `revision_count: 0`). If Admin requests revision (`revision_count < 3`), Admin increments `revision_count` by 1. When tutor re-uploads documents, `UPDATE` files and set `status = pending` **WITHOUT resetting `revision_count`**. If `revision_count >= 3`, status transitions to `rejected`.
* **FR-B2 (Auto-Dispatch & 30m SLA):** Dispatched mentor has `30 minutes` (`sla_expired_at`) to accept. If rejected or timed out (checked by 1-minute Cron `bimbel:sweep-expired-sla`), append `mentor_id` to `JADWALS.rejected_mentor_ids` and auto-dispatch to the next nearest eligible mentor (up to **3 candidates**). If all 3 fail, set `PENDAFTARAN.status = eskalasi_admin`.
* **FR-B3 (Order Acceptance):** When mentor accepts within 30m, lock row, set `dispatch_status = diterima`, `PENDAFTARAN.status = aktif`, unlock student's full address/navigation for mentor, and send WA to parent with confirmed mentor profile.
* **FR-B4 (HomeVisit Live GPS & Geofencing):**
  * Clicking **Berangkat** sets `session_status = berangkat` and streams mentor coordinates to Redis (`geo:session:{jadwal_id}`, TTL 60m) broadcasted via private Reverb channel `tracking.jadwal.{jadwalId}`.
  * Clicking **Tiba** calculates Haversine distance to student's coordinates. Must be **`< 200 meters`** (`geofence_valid = true`). On success, immediately `DEL` the Redis key (stop GPS stream), log milestone in `TRACKING_SESIS`, and start session.
* **FR-B5 (Sudden Cancellation Rules):**
  * `batal_mentor`: Student session quota remains intact (requires reschedule); mentor honor = `0`.
  * `batal_siswa` (`< H-6h` or no-show): Mentor uploads arrival proof; student quota is deducted and session fee enters `pending_settlement`.
* **FR-B6 (Session Completion & Escrow Entry):** Mentor submits `ABSENSIS`, lesson notes, and session photo. System sets `session_status = selesai`, `dispute_deadline = NOW() + 24 hours`, and creates `PAYOUT_ITEMS` with `escrow_status = pending_settlement`.
* **FR-B7 (LMS & Isolated Webinars):** Mentor uploads `MATERI_AJARS` (scoped by `visibility`: `session_only`|`packet_only`|`public`), grades `TUGAS`, drafts `LAPORANS` at period end, and hosts free `LIVE_SHARINGS` webinars (strictly isolated from paid class quotas/grades).

### Module C: Student/Parent LMS, Dispute Window & Ratings
* **FR-C1 (Session Access):** Join Zoom button activates `15 minutes` before `waktu_mulai` (`Online`). Live GPS map is accessible only while `session_status == berangkat` (`HomeVisit`).
* **FR-C2 (Reschedule Request):** Student or Mentor can request reschedule only if `waktu_mulai >= NOW() + 6 hours`, creating a `RESCHEDULE_LOGS` record (`pending`) for Admin approval.
* **FR-C3 (24-Hour Confirmation & Dispute):** Upon `session_status = selesai`, parent has 24 hours to confirm or submit a `SESSION_DISPUTES` claim with evidence.
  * If confirmed or `> 24h` passes without dispute (Cron `bimbel:settle-escrow`), `PAYOUT_ITEMS.escrow_status` becomes `ready_for_payout`.
  * If disputed `< 24h`, `PAYOUT_ITEMS.escrow_status` freezes to `disputed` until Admin mediation.
* **FR-C4 (Ratings & Reports):** Students submit 1 rating (`1-5` stars) per `jadwal_id` (atomically recalculating `MENTORS.rating_avg` and `rating_count`) and download Admin-published PDF reports (`LAPORANS`).

### Module D: Admin Control Center
* **FR-D1 (Escalation & Waiting List Routing):** Admin manually assigns replacement mentors. If the student is `waiting_list` (unpaid), Admin routes the booking into the Xendit Invoice flow (`FR-A4`) instead of activating the schedule directly. If a paid student cannot be matched, Admin processes a prorated `REFUNDS` record and cancels remaining sessions.
* **FR-D2 (Dispute Mediation):** Admin reviews GPS geofence logs, session photos, and parent claims:
  * `resolved_mentor_win`: `PAYOUT_ITEMS.escrow_status` -> `ready_for_payout`.
  * `resolved_student_win`: `PAYOUT_ITEMS.escrow_status` -> `cancelled_dispute` and +1 replacement quota restored to `PENDAFTARAN.sisa_kuota_pertemuan`.
* **FR-D3 (Batch Payroll):** Admin aggregates `PAYOUT_ITEMS` where `escrow_status = ready_for_payout` into a `PAYOUT_MENTORS` batch, uploads bank transfer proof, marks items `paid`, and sends WA payout slips.

---

## 4. STATE MACHINES (STRICT TRANSITIONS)

* **`PENDAFTARAN.status`:** `waiting_list` | `menunggu_bayar` | `lunas_menunggu_mentor` | `eskalasi_admin` | `aktif` | `selesai` | `batal_expired` | `batal_refund`
* **`JADWALS.dispatch_status`:** `menunggu_mentor` | `diterima` | `eskalasi_admin`
* **`JADWALS.session_status`:** `scheduled` | `berangkat` | `tiba` | `berlangsung` | `selesai` | `batal_mentor` | `batal_siswa` | `reschedule_pending`
* **`PAYOUT_ITEMS.escrow_status`:** `pending_settlement` | `ready_for_payout` | `disputed` | `cancelled_dispute` | `paid`

---

## 5. DATABASE SCHEMA & CRITICAL CONSTRAINTS (23 TABLES)

### Core Tables & Key Columns
1. `users` (`id`, `name`, `email` UK, `password`, `role` [`admin`|`mentor`|`siswa`], `no_wa`, `account_status`)
2. `mentors` (`id`, `user_id` FK UK, `keahlian_materi` JSON, `jenjang_ajar` JSON, `mode_layanan` JSON, `dokumen_cv_path`, `dokumen_ijazah_path`, `verification_status`, `revision_count` TINYINT DEFAULT 0, `catatan_revisi`, `is_online`, `rating_avg` DECIMAL(3,2), `rating_count` INT DEFAULT 0, `verified_at`)
3. `lokasi_mentors` (`id`, `mentor_id` FK UK, `alamat_lengkap`, `latitude` DECIMAL(10,8), `longitude` DECIMAL(11,8), `radius_km` INT)
4. `paket_belajars` (`id`, `nama_paket`, `metode_belajar`, `mode_layanan`, `jenjang`, `jumlah_pertemuan`, `kapasitas_maksimal`, `harga_paket` DECIMAL(12,2), `tarif_transport_per_km` DECIMAL(10,2), `is_active`)
5. `pendaftarans` (`id`, `kode_pendaftaran` UK, `siswa_user_id` FK NULLABLE, `paket_belajar_id` FK, `selected_mentor_id` FK NULLABLE, `nama_siswa`, `nama_ortu`, `no_wa_ortu`, `email_ortu`, `materi_dipilih`, `alamat_siswa`, `latitude` DECIMAL(10,8), `longitude` DECIMAL(11,8), `estimasi_jarak_km` DECIMAL(6,2), `biaya_kelas` DECIMAL(12,2), `biaya_transport` DECIMAL(12,2), `total_tagihan` DECIMAL(12,2), `sisa_kuota_pertemuan` INT, `status`)
6. `slot_locks` (`id`, `pendaftaran_id` FK UK, `mentor_id` FK, `waktu_mulai`, `waktu_selesai`, `lock_status` [`soft_locked`|`permanent`|`released`], `expires_at`)
7. `pembayarans` (`id`, `pendaftaran_id` FK, `xendit_invoice_id` UK, `external_id` UK, `invoice_url`, `payment_method`, `payment_channel`, `amount` DECIMAL(12,2), `status` [`PENDING`|`PAID`|`EXPIRED`|`FAILED`], `paid_at`, `expired_at`)
8. `webhook_logs` (`id`, `provider`, `event_id` UK, `event_type`, `payload` JSON, `process_status`, `received_at`)
9. `jadwals` (`id`, `mentor_id` FK, `materi`, `metode_belajar`, `mode_layanan`, `kuota_maksimal`, `kuota_terisi`, `waktu_mulai`, `waktu_selesai`, `link_zoom`, `rejected_mentor_ids` JSON, `dispatch_status`, `session_status`, `sla_expired_at`, `completed_at`, `dispute_deadline`)
10. `jadwal_siswas` (`id`, `jadwal_id` FK, `pendaftaran_id` FK, `siswa_user_id` FK, `porsi_biaya_transport` DECIMAL(12,2), `status_peserta`) — *UK(`jadwal_id`, `siswa_user_id`)*
11. `tracking_sesis` (`id`, `jadwal_id` FK, `milestone` [`berangkat`|`tiba`|`berlangsung`|`selesai`], `mentor_lat` DECIMAL(10,8), `mentor_lng` DECIMAL(11,8), `distance_to_target_m` DECIMAL(8,2), `geofence_valid` BOOLEAN, `recorded_at`)
12. `absensis` (`id`, `jadwal_id` FK, `siswa_user_id` FK, `status_hadir`, `catatan_materi`, `foto_dokumentasi_path`) — *UK(`jadwal_id`, `siswa_user_id`)*
13. `reschedule_logs` (`id`, `jadwal_id` FK, `requested_by_user_id` FK, `waktu_lama`, `waktu_baru`, `alasan`, `status`, `reviewed_by_admin_id` FK NULLABLE)
14. `session_disputes` (`id`, `jadwal_id` FK UK, `raised_by_user_id` FK, `alasan_komplain`, `bukti_komplain_path`, `tanggapan_mentor`, `status`, `resolved_by_admin_id` FK NULLABLE, `catatan_mediasi`, `resolved_at`)
15. `payout_items` (`id`, `jadwal_id` FK UK, `mentor_id` FK, `payout_mentor_id` FK NULLABLE, `nominal_honor` DECIMAL(12,2), `nominal_transport` DECIMAL(12,2), `escrow_status`, `settle_after`)
16. `payout_mentors` (`id`, `mentor_id` FK, `kode_payout` UK, `total_honor` DECIMAL(12,2), `total_transport` DECIMAL(12,2), `grand_total` DECIMAL(12,2), `bukti_transfer_path`, `status`, `paid_at`)
17. `refunds` (`id`, `pendaftaran_id` FK UK, `nominal_refund` DECIMAL(12,2), `alasan`, `bukti_transfer_path`, `status`, `processed_at`)
18. `materi_ajars` (`id`, `mentor_id` FK, `paket_belajar_id` FK NULLABLE, `jadwal_id` FK NULLABLE, `judul`, `jenjang`, `mapel`, `file_path`, `visibility`)
19. `tugas` (`id`, `mentor_id` FK, `jadwal_id` FK, `judul`, `instruksi`, `deadline`)
20. `pengumpulan_tugas` (`id`, `tugas_id` FK, `siswa_user_id` FK, `file_jawaban_path`, `nilai` DECIMAL(5,2), `feedback_mentor`, `submitted_at`, `graded_at`) — *UK(`tugas_id`, `siswa_user_id`)*
21. `laporans` (`id`, `pendaftaran_id` FK, `siswa_user_id` FK, `periode`, `rata_rata_nilai` DECIMAL(5,2), `total_hadir`, `catatan_akhir`, `file_pdf_path`, `status`, `published_at`)
22. `ratings` (`id`, `jadwal_id` FK, `mentor_id` FK, `siswa_user_id` FK, `bintang` TINYINT, `ulasan`) — *UK(`jadwal_id`, `siswa_user_id`)*
23. `live_sharings` & `live_sharing_pesertas` (Webinar management, isolated from core class logic).

---

## 6. SECURITY & NON-FUNCTIONAL REQUIREMENTS
* **GPS Precision:** All `latitude` columns MUST be `DECIMAL(10,8)` and `longitude` MUST be `DECIMAL(11,8)`.
* **Ephemeral GPS Privacy:** Continuous GPS pings must NEVER be written to MySQL. Store in Redis with 60m TTL and delete immediately upon arrival geofence validation (`< 200m`).
* **WebSocket Authorization:** Private channel `tracking.jadwal.{jadwalId}` must authorize only `admin` or `siswa_user_id` enrolled in that specific `jadwalId` while `session_status === 'berangkat'`.
* **CSRF Exemption:** Exclude `/api/webhooks/xendit` from Laravel 13's `PreventRequestForgery` middleware, enforcing `VerifyXenditWebhookToken` instead.

---

## 7. IMPLEMENTATION ROADMAP (EXECUTION ORDER FOR AI)
1. **Phase 1 — Foundation:** Create PHP 8.3 Enums, `config/bimbel.php`, all 23 Database Migrations with exact indexes/constraints, and Eloquent Models with PHP 8.3 Attributes.
2. **Phase 2 — Auth, Turnstile & Mentor Onboarding:** Implement Turnstile validation rule, Sanctum auth, Mentor self-registration, and Admin verification/revision loop (`max 3x`).
3. **Phase 3 — Geo-Matching, Slot Locking & Xendit:** Implement `GeoMatchingService`, `LockSlotAndCreateInvoiceAction`, `VerifyXenditWebhookToken`, `ProcessXenditWebhookAction`, `ProvisionStudentLmsJob`, and `bimbel:sweep-expired-locks`.
4. **Phase 4 — Auto-Dispatch SLA & Live Tracking:** Implement `AutoDispatchMentorAction` (3-candidate fallback), `AcceptOrderAction`, `bimbel:sweep-expired-sla`, Reverb GPS broadcasting, and `ValidateGeofenceAction` (`< 200m`).
5. **Phase 5 — LMS, Escrow Disputes, PDF Reports & Payroll:** Implement attendance/material/task endpoints, 24h `SESSION_DISPUTES` freeze/mediation, `bimbel:settle-escrow`, DomPDF official report generator, and batch `PAYOUT_MENTORS`.