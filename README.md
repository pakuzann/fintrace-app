# Fintrace

**Automated Personal Financial Tracker and Auditor Using Gmail API and Gemini AI**

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Gmail API](https://img.shields.io/badge/Gmail%20API-EA4335?style=flat-square&logo=gmail&logoColor=white)
![Gemini AI](https://img.shields.io/badge/Gemini%20AI-8E75B2?style=flat-square&logo=googlegemini&logoColor=white)
![OAuth 2.0](https://img.shields.io/badge/Google%20OAuth%202.0-Read--Only-0D9488?style=flat-square)

---

## Overview

**Fintrace** is a Laravel-based web application that automates personal financial tracking by passively reading bank and e-wallet transaction notification emails through the **Gmail API** using **Google OAuth 2.0** (`gmail.readonly`).

Because direct open-banking APIs in Indonesia are generally inaccessible to individual users, Fintrace removes the friction of manual expense logging without ever asking for mobile banking passwords or PINs. Every **3 hours**, the backend polls whitelisted Indonesian financial institutions—including **BCA, Mandiri, SeaBank, GoPay, OVO, and ShopeePay**—verifies email authenticity, strips clutter, masks sensitive PII, and extracts structured transaction records using a **Hybrid Regex + Gemini AI** pipeline. Each week, SQL-aggregated database records power an accurate, natural-language **AI Weekly Summary**.

---

## How It Works

```text
Whitelisted Bank/E-Wallet Emails (Gmail API - gmail.readonly)
        │
        ▼
[1] 3-Hour Scheduled Polling (last_synced_at) & Manual "Sync Now"
        │
        ▼
[2] SPF / DKIM Header Verification (Anti-Spoofing)
        │
        ▼
[3] Pre-Processing: HTML/CSS Stripping, Footer Trimming & Regex PII Masking
        │
        ▼
[4] Hybrid Parser Engine
    ├── Layer 1: Zero-Token Regex Extraction (Standard Bank Formats)
    └── Layer 2: Batched Gemini AI Structured JSON Output (Complex Receipts)
        │
        ▼
[5] Integrity Checks & Auditing
    ├── Internal Transfer Auto-Deduplication (e.g., Bank → E-Wallet Top-ups)
    ├── Confidence < 80% ──► Human-in-the-Loop AI Review Queue
    └── Weekly SQL Aggregation ──► Natural-Language AI Weekly Summary

progress
## Progress Proyek Fintrace (Update: 10 Desember 2026)

### Sudah Selesai & Terverifikasi
- [x] **Setup Lokal & Database:** Laravel 13 + PHP 8.3 (Herd), PostgreSQL (`fintrace_db`), Sanctum, dan seluruh migrasi database berjalan normal di `http://localhost:8000`.
- [x] **Konfigurasi API:** `.env` dan `config/services.php` untuk Google OAuth & Gemini (`gemini-2.5-flash-lite`) sudah aktif di lokal dan aman dari GitHub Push Protection.
- [x] **Git & Repository:** PR #1 (Models & Composer) dan PR #2 (`feat/member2-ai-pipeline` + resolusi konflik `User.php`) sudah merge ke `main`. Branch aktif sekarang: `feat/member2-api-analytics`.
- [x] **Modul Member 1:** `GoogleAuthController`, `PrivacyController`, `WalletController`, `SenderWhitelistController`, `SyncController`, `GoogleTokenService`, dan `GmailIngestionService` sudah ada dan terhubung ke pipeline Member 2.
- [x] **Member 2 — Tahap 1 & 2 (AI Pipeline):**
  - Model `MerchantRule`, `WeeklySummary`, dan relasi di `User` selesai.
  - `PiiMaskingService` (sensor nomor HP & OTP) selesai dan lolos uji Tinker.
  - `HybridParserService` (Layer 1 Regex, Layer 2 Gemini fallback, `MerchantRule` matching, deduplikasi transfer internal ±15 menit, routing `pending_review`) selesai dan lolos uji Tinker untuk Layer 1 Regex.

### Sedang Berjalan (Kode Sudah Ada, Belum Dites/Disimpan)
- [ ] **Member 2 — Tahap 3A (API Controllers):** Kode `CategoryController`, `MerchantRuleController`, `TransactionController`, dan `ReviewQueueController` sudah siap, tinggal dipastikan tersimpan di VS Code dan dites.
- [ ] **Member 2 — Tahap 3B (Weekly Analytics):** Kode `GenerateWeeklySummaryJob`, `WeeklySummaryController`, route di `routes/api.php`, dan scheduler di `routes/console.php` sudah siap, tinggal dipastikan tersimpan dan dites.

### Belum Dikerjakan
- [ ] **Testing End-to-End Member 2:** `php artisan route:list`, tes semua endpoint CRUD + `review-queue` + `weekly-summaries/generate`, dan uji live Gemini Layer 2 (email non-regex).
- [ ] **Commit & Merge Tahap 3:** Push branch `feat/member2-api-analytics` dan buka Pull Request ke `main`.
- [ ] **Modul Member 3:** Fitur/API untuk `budgets` dan `subscriptions` (tabel migrasi sudah ada, kode fitur belum dibuat).
- [ ] **Frontend Web UI:** Antarmuka pengguna belum dibuat (progres saat ini murni backend REST API).