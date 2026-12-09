// Data fiktif untuk contoh November 2026. Tidak ada koneksi bank atau database.
window.DOMPETKU_SEED = {
  "wallets": [
    {
      "id": 1,
      "name": "Tunai",
      "type": "cash",
      "opening_balance": 150000
    },
    {
      "id": 2,
      "name": "Bank",
      "type": "bank",
      "opening_balance": 500000
    },
    {
      "id": 3,
      "name": "E-wallet",
      "type": "ewallet",
      "opening_balance": 100000
    }
  ],
  "categories": [
    {
      "id": 1,
      "name": "Uang saku",
      "kind": "income"
    },
    {
      "id": 2,
      "name": "Freelance",
      "kind": "income"
    },
    {
      "id": 3,
      "name": "Mengajar",
      "kind": "income"
    },
    {
      "id": 4,
      "name": "Makan",
      "kind": "expense"
    },
    {
      "id": 5,
      "name": "Transportasi",
      "kind": "expense"
    },
    {
      "id": 6,
      "name": "Kos",
      "kind": "expense"
    },
    {
      "id": 7,
      "name": "Internet",
      "kind": "expense"
    },
    {
      "id": 8,
      "name": "Belajar",
      "kind": "expense"
    },
    {
      "id": 9,
      "name": "Hiburan",
      "kind": "expense"
    }
  ],
  "transactions": [
    {
      "id": 1,
      "date": "2026-11-01",
      "kind": "income",
      "wallet_id": 2,
      "destination_wallet_id": null,
      "category_id": 1,
      "amount": 2000000,
      "note": "Uang saku bulanan"
    },
    {
      "id": 2,
      "date": "2026-11-02",
      "kind": "income",
      "wallet_id": 2,
      "destination_wallet_id": null,
      "category_id": 2,
      "amount": 750000,
      "note": "Proyek desain"
    },
    {
      "id": 3,
      "date": "2026-11-02",
      "kind": "transfer",
      "wallet_id": 2,
      "destination_wallet_id": 3,
      "category_id": null,
      "amount": 300000,
      "note": "Isi saldo e-wallet"
    },
    {
      "id": 4,
      "date": "2026-11-03",
      "kind": "transfer",
      "wallet_id": 2,
      "destination_wallet_id": 1,
      "category_id": null,
      "amount": 500000,
      "note": "Tarik tunai"
    },
    {
      "id": 5,
      "date": "2026-11-03",
      "kind": "expense",
      "wallet_id": 1,
      "destination_wallet_id": null,
      "category_id": 4,
      "amount": 25000,
      "note": "Makan siang"
    },
    {
      "id": 6,
      "date": "2026-11-04",
      "kind": "expense",
      "wallet_id": 3,
      "destination_wallet_id": null,
      "category_id": 5,
      "amount": 18000,
      "note": "Perjalanan ke kampus"
    },
    {
      "id": 7,
      "date": "2026-11-04",
      "kind": "expense",
      "wallet_id": 2,
      "destination_wallet_id": null,
      "category_id": 6,
      "amount": 650000,
      "note": "Bayar kos"
    },
    {
      "id": 8,
      "date": "2026-11-05",
      "kind": "expense",
      "wallet_id": 3,
      "destination_wallet_id": null,
      "category_id": 7,
      "amount": 50000,
      "note": "Paket internet"
    },
    {
      "id": 9,
      "date": "2026-11-05",
      "kind": "expense",
      "wallet_id": 1,
      "destination_wallet_id": null,
      "category_id": 4,
      "amount": 22000,
      "note": "Makan sore"
    },
    {
      "id": 10,
      "date": "2026-11-06",
      "kind": "income",
      "wallet_id": 1,
      "destination_wallet_id": null,
      "category_id": 3,
      "amount": 150000,
      "note": "Mengajar privat"
    },
    {
      "id": 11,
      "date": "2026-11-06",
      "kind": "expense",
      "wallet_id": 1,
      "destination_wallet_id": null,
      "category_id": 8,
      "amount": 80000,
      "note": "Buku dan fotokopi"
    },
    {
      "id": 12,
      "date": "2026-11-07",
      "kind": "expense",
      "wallet_id": 3,
      "destination_wallet_id": null,
      "category_id": 4,
      "amount": 35000,
      "note": "Makan bersama"
    },
    {
      "id": 13,
      "date": "2026-11-07",
      "kind": "expense",
      "wallet_id": 1,
      "destination_wallet_id": null,
      "category_id": 5,
      "amount": 20000,
      "note": "Bensin"
    },
    {
      "id": 14,
      "date": "2026-11-08",
      "kind": "expense",
      "wallet_id": 2,
      "destination_wallet_id": null,
      "category_id": 9,
      "amount": 100000,
      "note": "Hiburan akhir pekan"
    }
  ],
  "budgets": [
    {
      "id": 1,
      "category_id": 4,
      "amount": 600000,
      "period_start": "2026-11-01"
    },
    {
      "id": 2,
      "category_id": 5,
      "amount": 200000,
      "period_start": "2026-11-01"
    },
    {
      "id": 3,
      "category_id": 6,
      "amount": 650000,
      "period_start": "2026-11-01"
    },
    {
      "id": 4,
      "category_id": 7,
      "amount": 100000,
      "period_start": "2026-11-01"
    },
    {
      "id": 5,
      "category_id": 8,
      "amount": 150000,
      "period_start": "2026-11-01"
    },
    {
      "id": 6,
      "category_id": 9,
      "amount": 80000,
      "period_start": "2026-11-01"
    }
  ],
  "totals": {
    "income": 2900000,
    "expense": 1000000,
    "balance": 2650000,
    "net": 1900000
  },
  "balances": {
    "1": 653000,
    "2": 1700000,
    "3": 297000
  }
};
