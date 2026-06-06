# Dokumentasi API — Sistem Manajemen Perumahan

## Informasi Umum

| Properti | Nilai |
|---|---|
| **Base URL** | `http://sistem-manajemen-perumahan-backend.test` |
| **Prefix** | `/api` |
| **Format Request** | JSON (`Content-Type: application/json`) |
| **Format Response** | JSON (`Accept: application/json`) |
| **Autentikasi** | Tidak ada (public API) |

> Semua request harus menyertakan header `Accept: application/json` agar error dikembalikan dalam format JSON (bukan HTML redirect).

---

## Data Models (Skema)

### Resident (Penghuni)
```ts
type Resident = {
  id: number;
  full_name: string;
  ktp_photo: string | null;     // path file, contoh: "ktp_photos/abc.jpg"
  status: "tetap" | "kontrak";
  phone_number: string;
  is_married: boolean;
  created_at: string;           // ISO 8601, contoh: "2026-06-05T03:00:00.000000Z"
  updated_at: string;
};
```

### House (Rumah)
```ts
type House = {
  id: number;
  house_code: string;           // unik, contoh: "A-01"
  status: "dihuni" | "tidak_dihuni";
  current_resident_id: number | null;
  created_at: string;
  updated_at: string;

  // relasi (hanya ada di response tertentu)
  current_resident?: Resident;
  histories?: HouseHistory[];
};
```

### HouseHistory (Riwayat Penghuni)
```ts
type HouseHistory = {
  id: number;
  house_id: number;
  resident_id: number;
  start_date: string;           // format "YYYY-MM-DD"
  end_date: string | null;      // null = masih aktif
  created_at: string;
  updated_at: string;

  resident?: Resident;          // hanya di GET detail house
};
```

### Payment (Pembayaran Iuran)
```ts
type Payment = {
  id: number;
  house_id: number;
  resident_id: number;
  amount: number;               // decimal, contoh: 150000.00
  payment_date: string;         // format "YYYY-MM-DD"
  type: "kebersihan" | "satpam";
  for_month: string;            // format "YYYY-MM", contoh: "2026-06"
  status: "lunas" | "belum";
  created_at: string;
  updated_at: string;

  house?: House;                // di-load di GET All & GET Single
  resident?: Resident;
};
```

### Expense (Pengeluaran)
```ts
type Expense = {
  id: number;
  description: string;
  amount: number;               // decimal, contoh: 250000.00
  expense_date: string;         // format "YYYY-MM-DD"
  type: "rutin" | "insidental";
  created_at: string;
  updated_at: string;
};
```

### MonthlySummary (Laporan Ringkasan)
```ts
type MonthlySummary = {
  month: string;       // format "YYYY-MM"
  income: number;      // total pemasukan lunas bulan itu
  expense: number;     // total pengeluaran bulan itu
  balance: number;     // income - expense
};
```

---

## Endpoints

---

## 1. Residents (Penghuni)

### GET `/api/residents`
Mengambil semua data penghuni.

**Response 200:**
```json
[
  {
    "id": 1,
    "full_name": "Budi Santoso",
    "ktp_photo": null,
    "status": "tetap",
    "phone_number": "081234567890",
    "is_married": true,
    "created_at": "2026-06-05T03:00:00.000000Z",
    "updated_at": "2026-06-05T03:00:00.000000Z"
  }
]
```

---

### POST `/api/residents`
Membuat penghuni baru.

**Request Body:**
```json
{
  "full_name": "Budi Santoso",
  "status": "tetap",
  "phone_number": "081234567890",
  "is_married": true,
  "ktp_photo": "(opsional, upload via multipart/form-data)"
}
```

**Aturan Validasi:**
| Field | Aturan |
|---|---|
| `full_name` | required, string, max:255 |
| `status` | required, enum: `tetap` / `kontrak` |
| `phone_number` | required, string, max:20 |
| `is_married` | required, boolean |
| `ktp_photo` | opsional, file gambar, max 2MB |

> ⚠️ Jika upload `ktp_photo`, gunakan `Content-Type: multipart/form-data`, bukan JSON.

**Response 201:**
```json
{
  "id": 16,
  "full_name": "Budi Santoso",
  "ktp_photo": null,
  "status": "tetap",
  "phone_number": "081234567890",
  "is_married": true,
  "created_at": "2026-06-05T04:00:00.000000Z",
  "updated_at": "2026-06-05T04:00:00.000000Z"
}
```

---

### GET `/api/residents/{id}`
Mengambil detail satu penghuni.

**Response 200:** Objek `Resident` tunggal.
**Response 404:** `{ "message": "No query results for model [App\\Models\\Resident] {id}" }`

---

### PUT `/api/residents/{id}`
Mengupdate data penghuni. Semua field bersifat opsional (partial update).

**Request Body (semua opsional):**
```json
{
  "full_name": "Budi Santoso Updated",
  "status": "kontrak",
  "phone_number": "089876543210",
  "is_married": false
}
```

**Response 200:** Objek `Resident` yang sudah diperbarui.

---

### DELETE `/api/residents/{id}`
Menghapus penghuni.

**Response 200:**
```json
{ "message": "Resident deleted" }
```

---

## 2. Houses (Rumah)

### GET `/api/houses`
Mengambil semua rumah beserta penghuni aktif saat ini.

**Response 200:**
```json
[
  {
    "id": 1,
    "house_code": "A-01",
    "status": "dihuni",
    "current_resident_id": 3,
    "created_at": "2026-06-05T03:00:00.000000Z",
    "updated_at": "2026-06-05T03:00:00.000000Z",
    "current_resident": {
      "id": 3,
      "full_name": "Sari Dewi",
      "status": "tetap",
      ...
    }
  }
]
```

---

### POST `/api/houses`
Membuat data rumah baru. Otomatis membuat `HouseHistory` jika `current_resident_id` diisi.

**Request Body:**
```json
{
  "house_code": "Z-99",
  "status": "tidak_dihuni",
  "current_resident_id": null
}
```

**Aturan Validasi:**
| Field | Aturan |
|---|---|
| `house_code` | required, string, unik |
| `status` | required, enum: `dihuni` / `tidak_dihuni` |
| `current_resident_id` | opsional, harus valid ID dari tabel residents |

**Response 201:** Objek `House`.

---

### GET `/api/houses/{id}`
Mengambil detail rumah beserta penghuni aktif dan seluruh riwayat penghuni.

**Response 200:**
```json
{
  "id": 1,
  "house_code": "A-01",
  "status": "dihuni",
  "current_resident_id": 3,
  "current_resident": { ... },
  "histories": [
    {
      "id": 1,
      "house_id": 1,
      "resident_id": 3,
      "start_date": "2026-06-05",
      "end_date": null,
      "resident": { ... }
    }
  ]
}
```

---

### PUT `/api/houses/{id}`
Mengupdate rumah. Jika `current_resident_id` berubah, sistem otomatis:
- Menutup `HouseHistory` lama (mengisi `end_date`)
- Membuka `HouseHistory` baru

**Request Body (semua opsional):**
```json
{
  "house_code": "A-01-UPDATED",
  "status": "dihuni",
  "current_resident_id": 5
}
```

**Response 200:** Objek `House` yang diperbarui.

---

### DELETE `/api/houses/{id}`
Menghapus rumah.

**Response 200:**
```json
{ "message": "House deleted" }
```

---

## 3. Payments (Pembayaran Iuran)

### GET `/api/payments`
Mengambil semua data pembayaran beserta info rumah dan penghuni.

**Response 200:**
```json
[
  {
    "id": 1,
    "house_id": 1,
    "resident_id": 3,
    "amount": "150000.00",
    "payment_date": "2026-06-01",
    "type": "kebersihan",
    "for_month": "2026-06",
    "status": "lunas",
    "created_at": "...",
    "updated_at": "...",
    "house": { "id": 1, "house_code": "A-01", ... },
    "resident": { "id": 3, "full_name": "Sari Dewi", ... }
  }
]
```

---

### POST `/api/payments`
Mencatat pembayaran baru.

**Request Body:**
```json
{
  "house_id": 1,
  "resident_id": 3,
  "amount": 150000,
  "payment_date": "2026-06-05",
  "type": "kebersihan",
  "for_month": "2026-06",
  "status": "lunas"
}
```

**Aturan Validasi:**
| Field | Aturan |
|---|---|
| `house_id` | required, ID valid dari tabel houses |
| `resident_id` | required, ID valid dari tabel residents |
| `amount` | required, numeric, min: 0 |
| `payment_date` | required, format tanggal `YYYY-MM-DD` |
| `type` | required, enum: `kebersihan` / `satpam` |
| `for_month` | required, string, format `YYYY-MM` |
| `status` | required, enum: `lunas` / `belum` |

**Response 201:** Objek `Payment`.

---

### GET `/api/payments/{id}`
Mengambil detail pembayaran beserta relasi house dan resident.

**Response 200:** Objek `Payment` dengan relasi.

---

### PUT `/api/payments/{id}`
Mengupdate data pembayaran (partial update).

**Contoh Request Body (update status):**
```json
{
  "status": "lunas",
  "amount": 175000
}
```

**Response 200:** Objek `Payment` yang diperbarui.

---

### DELETE `/api/payments/{id}`
Menghapus pembayaran.

**Response 200:**
```json
{ "message": "Payment deleted" }
```

---

## 4. Expenses (Pengeluaran)

### GET `/api/expenses`
Mengambil semua data pengeluaran.

**Response 200:**
```json
[
  {
    "id": 1,
    "description": "Perbaikan Lampu Jalan",
    "amount": "250000.00",
    "expense_date": "2026-06-01",
    "type": "insidental",
    "created_at": "...",
    "updated_at": "..."
  }
]
```

---

### POST `/api/expenses`
Mencatat pengeluaran baru.

**Request Body:**
```json
{
  "description": "Perbaikan Pompa Air",
  "amount": 500000,
  "expense_date": "2026-06-05",
  "type": "insidental"
}
```

**Aturan Validasi:**
| Field | Aturan |
|---|---|
| `description` | required, string, max:255 |
| `amount` | required, numeric, min: 0 |
| `expense_date` | required, format tanggal `YYYY-MM-DD` |
| `type` | required, enum: `rutin` / `insidental` |

**Response 201:** Objek `Expense`.

---

### GET `/api/expenses/{id}`
Mengambil detail satu pengeluaran.

**Response 200:** Objek `Expense`.

---

### PUT `/api/expenses/{id}`
Mengupdate pengeluaran (partial update).

**Request Body (semua opsional):**
```json
{
  "description": "Perbaikan Pompa Air (Revisi)",
  "amount": 600000,
  "type": "rutin"
}
```

**Response 200:** Objek `Expense` yang diperbarui.

---

### DELETE `/api/expenses/{id}`
Menghapus pengeluaran.

**Response 200:**
```json
{ "message": "Expense deleted" }
```

---

## 5. Reports (Laporan Keuangan)

### GET `/api/reports/summary`
Laporan ringkasan keuangan per bulan dalam satu tahun.

**Query Parameters:**
| Parameter | Tipe | Default | Keterangan |
|---|---|---|---|
| `year` | integer | tahun saat ini | Tahun yang ingin dilihat, contoh: `2026` |

**Contoh Request:** `GET /api/reports/summary?year=2026`

**Response 200:** Array 12 item (Januari–Desember), selalu lengkap 12 bulan.
```json
[
  { "month": "2026-01", "income": 0.0, "expense": 0.0, "balance": 0.0 },
  { "month": "2026-02", "income": 0.0, "expense": 0.0, "balance": 0.0 },
  ...
  { "month": "2026-06", "income": 750000.0, "expense": 250000.0, "balance": 500000.0 },
  ...
  { "month": "2026-12", "income": 0.0, "expense": 0.0, "balance": 0.0 }
]
```

> **Catatan:** `income` hanya menghitung payment dengan `status = "lunas"`.

---

### GET `/api/reports/detail/{year_month}`
Detail transaksi pemasukan dan pengeluaran untuk bulan tertentu.

**URL Parameter:**
| Parameter | Format | Contoh |
|---|---|---|
| `year_month` | `YYYY-MM` | `2026-06` |

**Contoh Request:** `GET /api/reports/detail/2026-06`

**Response 200:**
```json
{
  "month": "2026-06",
  "incomes": [
    {
      "id": 1,
      "house_id": 1,
      "resident_id": 3,
      "amount": "150000.00",
      "payment_date": "2026-06-05",
      "type": "kebersihan",
      "for_month": "2026-06",
      "status": "lunas",
      "house": { "id": 1, "house_code": "A-01", ... },
      "resident": { "id": 3, "full_name": "Sari Dewi", ... }
    }
  ],
  "expenses": [
    {
      "id": 1,
      "description": "Perbaikan Lampu Jalan",
      "amount": "250000.00",
      "expense_date": "2026-06-10",
      "type": "insidental"
    }
  ]
}
```

---

## Error Responses

### Validasi Gagal (422)
```json
{
  "message": "The house code field is required.",
  "errors": {
    "house_code": ["The house code field is required."]
  }
}
```

### Data Tidak Ditemukan (404)
```json
{
  "message": "No query results for model [App\\Models\\House] 999"
}
```

---

## Panduan Integrasi React.js

### Konfigurasi Axios
```ts
// src/lib/api.ts
import axios from "axios";

const api = axios.create({
  baseURL: "http://sistem-manajemen-perumahan-backend.test/api",
  headers: {
    Accept: "application/json",
    "Content-Type": "application/json",
  },
});

export default api;
```

### Contoh Service per Fitur
```ts
// src/services/residentService.ts
import api from "../lib/api";

export const getResidents = () => api.get("/residents");
export const getResident = (id: number) => api.get(`/residents/${id}`);
export const createResident = (data: object) => api.post("/residents", data);
export const updateResident = (id: number, data: object) => api.put(`/residents/${id}`, data);
export const deleteResident = (id: number) => api.delete(`/residents/${id}`);

// src/services/houseService.ts
export const getHouses = () => api.get("/houses");
export const getHouse = (id: number) => api.get(`/houses/${id}`);
export const createHouse = (data: object) => api.post("/houses", data);
export const updateHouse = (id: number, data: object) => api.put(`/houses/${id}`, data);
export const deleteHouse = (id: number) => api.delete(`/houses/${id}`);

// src/services/paymentService.ts
export const getPayments = () => api.get("/payments");
export const getPayment = (id: number) => api.get(`/payments/${id}`);
export const createPayment = (data: object) => api.post("/payments", data);
export const updatePayment = (id: number, data: object) => api.put(`/payments/${id}`, data);
export const deletePayment = (id: number) => api.delete(`/payments/${id}`);

// src/services/expenseService.ts
export const getExpenses = () => api.get("/expenses");
export const getExpense = (id: number) => api.get(`/expenses/${id}`);
export const createExpense = (data: object) => api.post("/expenses", data);
export const updateExpense = (id: number, data: object) => api.put(`/expenses/${id}`, data);
export const deleteExpense = (id: number) => api.delete(`/expenses/${id}`);

// src/services/reportService.ts
export const getReportSummary = (year: number) => api.get(`/reports/summary?year=${year}`);
export const getReportDetail = (yearMonth: string) => api.get(`/reports/detail/${yearMonth}`);
```

### Halaman yang Direkomendasikan
| Halaman | Route | Deskripsi |
|---|---|---|
| Dashboard | `/` | Ringkasan jumlah rumah, penghuni, total iuran bulan ini |
| Laporan | `/reports` | Chart ringkasan tahunan + tabel detail per bulan |
| Penghuni | `/residents` | Tabel list penghuni + form tambah/edit/hapus |
| Rumah | `/houses` | Tabel list rumah + info penghuni aktif + riwayat |
| Pembayaran | `/payments` | Tabel iuran + filter by bulan/tipe/status |
| Pengeluaran | `/expenses` | Tabel pengeluaran + filter by bulan/tipe |

### Catatan Penting untuk Developer
1. **CORS**: Pastikan backend mengizinkan origin dari URL frontend (konfigurasi `config/cors.php` di Laravel).
2. **Upload KTP**: Endpoint `POST /residents` harus menggunakan `FormData` jika ada upload foto, bukan JSON.
3. **Relasi house–resident**: Saat assign penghuni ke rumah via `PUT /houses/{id}`, sistem otomatis mengelola riwayat tempat tinggal (tidak perlu manage HouseHistory secara manual dari frontend).
4. **Format bulan**: Field `for_month` pada Payment menggunakan format `YYYY-MM` (string), bukan objek Date.
5. **Amount**: Gunakan format angka tanpa titik ribuan saat POST/PUT. Response mengembalikan string desimal (`"150000.00"`), parse dengan `parseFloat()`.
