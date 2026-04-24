# Project Structure - SPK Kinerja & Gaji Karyawan

## 📁 Struktur Direktori (Laravel Backend)

```
spk-karyawan-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── Karyawan/
│   │   │   │   ├── AbsensiController.php
│   │   │   │   ├── PenjualanController.php
│   │   │   │   ├── GajiController.php
│   │   │   │   └── ProfileController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── AbsensiController.php
│   │   │       ├── PenjualanController.php
│   │   │       ├── GajiController.php
│   │   │       └── KaryawanController.php
│   │   ├── Middleware/
│   │   │   ├── JwtAuth.php
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/
│   │       ├── LoginRequest.php
│   │       ├── AbsensiRequest.php
│   │       ├── PenjualanRequest.php
│   │       └── GenerateGajiRequest.php
│   ├── Models/
│   │   ├── Karyawan.php
│   │   ├── Absensi.php
│   │   ├── Penjualan.php
│   │   ├── Bonus.php
│   │   └── Gaji.php
│   ├── Services/
│   │   ├── AbsensiService.php
│   │   ├── PenjualanService.php
│   │   ├── GajiService.php
│   │   └── LocationService.php
│   └── Jobs/
│       └── GenerateGajiBulanan.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_karyawan_table.php
│   │   ├── 2024_01_01_000002_create_absensi_table.php
│   │   ├── 2024_01_01_000003_create_penjualan_table.php
│   │   ├── 2024_01_01_000004_create_bonus_table.php
│   │   └── 2024_01_01_000005_create_gaji_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── KaryawanSeeder.php
│   └── factories/
│       └── KaryawanFactory.php
├── routes/
│   ├── api.php
│   └── web.php
├── storage/
│   └── app/
│       └── public/
│           └── selfies/
├── config/
│   ├── jwt.php
│   └── filesystems.php
├── .env
├── composer.json
└── README.md
```

---

## 📱 Struktur Direktori (Flutter Mobile)

```
spk-karyawan-mobile/
├── lib/
│   ├── main.dart
│   ├── models/
│   │   ├── karyawan.dart
│   │   ├── absensi.dart
│   │   ├── penjualan.dart
│   │   ├── gaji.dart
│   │   └── bonus.dart
│   ├── services/
│   │   ├── api_service.dart
│   │   ├── auth_service.dart
│   │   ├── storage_service.dart
│   │   └── location_service.dart
│   ├── screens/
│   │   ├── auth/
│   │   │   └── login_screen.dart
│   │   ├── dashboard/
│   │   │   └── dashboard_screen.dart
│   │   ├── absensi/
│   │   │   ├── absensi_screen.dart
│   │   │   └── riwayat_absensi_screen.dart
│   │   ├── penjualan/
│   │   │   ├── input_penjualan_screen.dart
│   │   │   └── daftar_penjualan_screen.dart
│   │   └── gaji/
│   │       └── gaji_screen.dart
│   ├── widgets/
│   │   ├── custom_button.dart
│   │   ├── custom_textfield.dart
│   │   └── loading_indicator.dart
│   └── utils/
│       ├── constants.dart
│       └── helpers.dart
├── assets/
│   ├── images/
│   └── icons/
├── pubspec.yaml
└── README.md
```

---

## 🌐 Struktur Direktori (React Admin Web)

```
spk-karyawan-admin/
├── public/
│   ├── index.html
│   └── favicon.ico
├── src/
│   ├── components/
│   │   ├── Layout/
│   │   │   ├── Sidebar.jsx
│   │   │   ├── Header.jsx
│   │   │   └── Layout.jsx
│   │   ├── Dashboard/
│   │   │   ├── StatCard.jsx
│   │   │   └── Chart.jsx
│   │   ├── Absensi/
│   │   │   ├── AbsensiTable.jsx
│   │   │   └── AbsensiFilter.jsx
│   │   ├── Penjualan/
│   │   │   ├── PenjualanTable.jsx
│   │   │   └── ApproveModal.jsx
│   │   └── Gaji/
│   │       ├── GajiTable.jsx
│   │       └── ExportButton.jsx
│   ├── pages/
│   │   ├── Login.jsx
│   │   ├── Dashboard.jsx
│   │   ├── Absensi.jsx
│   │   ├── Penjualan.jsx
│   │   └── Gaji.jsx
│   ├── services/
│   │   ├── api.js
│   │   └── auth.js
│   ├── utils/
│   │   ├── constants.js
│   │   └── helpers.js
│   ├── App.jsx
│   └── index.js
├── package.json
└── README.md
```

---

## 🔧 Teknologi Stack

### Backend (Laravel)
- **Framework**: Laravel 10+
- **Database**: MySQL 8.0+
- **Authentication**: JWT (tymon/jwt-auth)
- **Image Processing**: Intervention Image
- **Excel Export**: Maatwebsite Excel
- **PDF Export**: DomPDF
- **API Documentation**: Laravel Swagger (optional)

### Mobile (Flutter)
- **Framework**: Flutter 3.x
- **State Management**: Provider atau Riverpod
- **HTTP Client**: Dio atau http package
- **Local Storage**: Shared Preferences
- **Location**: Geolocator package
- **Image Picker**: Image Picker package
- **Camera**: Camera package

### Admin Web (React)
- **Framework**: React 18+
- **Routing**: React Router v6
- **HTTP Client**: Axios
- **UI Library**: Material-UI atau Ant Design
- **Charts**: Chart.js atau Recharts
- **State Management**: Context API atau Redux
- **Date Picker**: React DatePicker

---

## 📦 Dependencies

### Backend (composer.json)
```json
{
  "require": {
    "php": "^8.1",
    "laravel/framework": "^10.0",
    "tymon/jwt-auth": "^2.0",
    "intervention/image": "^2.7",
    "maatwebsite/excel": "^3.1",
    "barryvdh/laravel-dompdf": "^2.0"
  }
}
```

### Mobile (pubspec.yaml)
```yaml
dependencies:
  flutter:
    sdk: flutter
  dio: ^5.0.0
  shared_preferences: ^2.2.0
  geolocator: ^10.0.0
  image_picker: ^1.0.0
  camera: ^0.10.0
  provider: ^6.0.0
```

### Admin Web (package.json)
```json
{
  "dependencies": {
    "react": "^18.2.0",
    "react-router-dom": "^6.8.0",
    "axios": "^1.3.0",
    "@mui/material": "^5.11.0",
    "chart.js": "^4.2.0",
    "react-chartjs-2": "^5.2.0",
    "date-fns": "^2.29.0"
  }
}
```

---

## 🚀 Setup & Installation

### Backend Setup
```bash
# Clone repository
git clone [repository-url]
cd spk-karyawan-backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Start server
php artisan serve
```

### Mobile Setup
```bash
# Clone repository
cd spk-karyawan-mobile

# Install dependencies
flutter pub get

# Run app
flutter run
```

### Admin Web Setup
```bash
# Clone repository
cd spk-karyawan-admin

# Install dependencies
npm install

# Start development server
npm start
```

---

## 🔐 Environment Variables

### Backend (.env)
```env
APP_NAME="SPK Karyawan"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_karyawan
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=
JWT_TTL=60

FILESYSTEM_DISK=local
```

### Mobile (.env atau constants.dart)
```dart
const String API_BASE_URL = 'http://localhost:8000/api/v1';
const String KANTOR_LAT = -6.2088;
const String KANTOR_LONG = 106.8456;
const double MAX_DISTANCE_METERS = 500.0;
```

### Admin Web (.env)
```
REACT_APP_API_URL=http://localhost:8000/api/v1
```

---

## 📝 Development Guidelines

### Code Style
- **Backend**: PSR-12 coding standard
- **Mobile**: Effective Dart style guide
- **Frontend**: ESLint + Prettier

### Git Workflow
- **Main branch**: Production-ready code
- **Develop branch**: Development code
- **Feature branches**: Feature development

### Commit Messages
```
feat: Add absensi feature
fix: Fix location validation bug
docs: Update API documentation
refactor: Refactor gaji calculation logic
```

---

## 🧪 Testing

### Backend Tests
```bash
php artisan test
```

### Mobile Tests
```bash
flutter test
```

### Admin Web Tests
```bash
npm test
```

---

## 📊 Monitoring & Logging

### Backend Logging
- Logs stored in `storage/logs/laravel.log`
- Use Laravel's built-in logging

### Error Tracking
- Consider integrating Sentry for error tracking
- Log all API errors with stack traces

---

## 🔄 Deployment

### Backend Deployment
1. Set `APP_ENV=production`
2. Set `APP_DEBUG=false`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`

### Mobile Deployment
1. Build APK: `flutter build apk`
2. Build iOS: `flutter build ios`
3. Upload to Play Store / App Store

### Admin Web Deployment
1. Build: `npm run build`
2. Deploy `build/` folder to hosting

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Flutter Documentation](https://flutter.dev/docs)
- [React Documentation](https://react.dev)
- [JWT Auth Documentation](https://jwt-auth.readthedocs.io)

---

**Versi: 1.0**  
**Terakhir Diupdate: 2024**

