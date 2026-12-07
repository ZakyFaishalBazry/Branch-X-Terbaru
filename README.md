# Cilangkap Business Management (CBM) — Bank Mandiri KC Cilangkap

Aplikasi Decision-Support System & Business Ecosystem Management untuk **Bank Mandiri KC Cilangkap** guna memetakan potensi bisnis (TNI AL, TNI AU, Mabes TNI, Vendor L1/L2/L3, dan Area Bisnis sekitar), memonitor progres akuisisi, serta mendukung pencapaian *Mandiri Melesat*.

> **Catatan Prototipe:** Seluruh data yang ditampilkan pada aplikasi ini adalah **Data Simulasi** fiktif untuk keperluan demonstrasi alur kerja bisnis perbankan internal.

---

## Arsitektur & Technology Stack

- **Frontend (`frontend/`)**: Vue.js 3 (Composition API), Vite, Tailwind CSS, Vue Router 4, Pinia, Lucide Icons, ApexCharts (`vue3-apexcharts`), Leaflet.js, SheetJS (`xlsx`), jsPDF (`jspdf` + `jspdf-autotable`).
- **Backend (`backend/`)**: Laravel 11 REST API, Laravel Sanctum (Token/Cookie Auth), Role-Based Access Control (RBAC), MySQL 8.0.
- **Deployment (`docker/`)**: Docker Compose (Nginx, PHP-FPM 8.3, MySQL 8.0, Frontend Build).

## Struktur Direktori

```
├── backend/                  # Laravel 11 REST API + MySQL Migrations & Seeders
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Http/Middleware/
│   │   ├── Models/
│   │   └── Services/
│   ├── database/
│   │   ├── migrations/       # 18 relational tables
│   │   └── seeders/          # Synthetic simulation data seeder
│   ├── routes/api.php
│   └── composer.json
├── frontend/                 # Vue 3 + Vite + Tailwind CSS SPA
│   ├── src/
│   │   ├── components/       # Reusable UI, charts, drawers, modals, layout
│   │   ├── layouts/          # AppLayout (Sidebar 200px/64px + Header)
│   │   ├── pages/            # Dashboard, Potensi, Monitoring, Laporan, Pengaturan
│   │   ├── router/           # Vue Router + RBAC navigation guards
│   │   ├── services/         # API client + Simulation fallback adapter
│   │   └── stores/           # Pinia stores (auth, ui, businessData)
│   └── package.json
├── docker/                   # Nginx & PHP-FPM Dockerfiles/configs
└── docker-compose.yml
```

## Menjalankan Aplikasi

### Mode Cepat (Frontend Development / Demo)
```bash
cd frontend
npm install
npm run dev
```

### Mode Full Stack (Docker: Nginx + Laravel API + MySQL)
```bash
docker compose up --build -d
docker compose exec app php artisan migrate --seed
```

## Akun Simulasi Default

| Role | Email | Password |
|------|-------|----------|
| Kepala Cabang | `kacab@mandiricilangkap.sim` | `Mandiri2026!` |
| RM / Sales | `rizky.rm@mandiricilangkap.sim` | `Mandiri2026!` |
| Teller / CS | `cs.cilangkap@mandiricilangkap.sim` | `Mandiri2026!` |
| Administrator | `admin@mandiricilangkap.sim` | `Mandiri2026!` |
