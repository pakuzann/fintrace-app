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
