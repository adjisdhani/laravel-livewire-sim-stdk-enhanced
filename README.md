# 🚀 Refactor Aplikasi SIM-STDK (Enhanced Version)

Project ini merupakan hasil refactor dari aplikasi **SIM-STDK**, dengan fokus pada penerapan arsitektur modern dan praktik terbaik pengembangan Laravel.

## ✨ Fitur Tambahan

* ✅ Modular MVC + Service Pattern
* ✅ Integrasi **Spatie Activity Log**
* ✅ **Feature Testing** berbasis Livewire
* ✅ **Git Hooks (pre-commit)** untuk pengecekan code otomatis
* ✅ **CI/CD GitHub Actions** untuk otomatisasi testing & deployment

---

## 🎯 Tujuan

Project ini dibuat sebagai **latihan pribadi** dan **showcase refactor** dari aplikasi SIM-STDK, dengan tujuan menerapkan konsep **Clean Architecture**, **automation**, dan **code quality improvement**.

---

## 🔐 Login Demo

Gunakan akun berikut untuk eksplorasi lokal:

* **Email:** [imadegoval726@gmail.com](mailto:imadegoval726@gmail.com)
* **Password:** password

---

## ⚙️ Prerequisites

Pastikan kamu sudah menginstall:

* PHP **8.2+**
* MySQL
* Node.js **14+**
* npm

---

## 🧩 Installation

```bash
git clone https://github.com/adjisdhani/laravel-livewire-sim-stdk-enhanced.git
cd laravel-livewire-sim-stdk-enhanced
composer install
cp .env.example .env
php artisan key:generate
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-config"
php artisan migrate --seed
npm install && npm run dev
php artisan serve
```

---

## 🙏 Credit

Project ini merupakan hasil refactor dari karya milik **[@GovalPrabawa](https://github.com/GovalPrabawa/sim-stdk)**.
Aplikasi aslinya sangat membantu sebagai bahan pembelajaran.
Refactor ini dibuat **untuk tujuan edukasi dan portofolio**, bukan untuk komersialisasi.

---

## 👨‍💻 Author

**Adjis Ramadhani Utomo**
📧 [GitHub Profile](https://github.com/adjisdhani)

---

## 📜 License

Mengikuti lisensi dari project asal (MIT License – Laravel framework).