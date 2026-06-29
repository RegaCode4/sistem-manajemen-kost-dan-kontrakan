import React, { useState, useEffect } from "react";
import { Check, Calendar, ChevronRight, AlertCircle } from "lucide-react";
import { Room, BookingRequest } from "../types";
import { useCreateBooking } from "../hooks/useAvailableRooms";

interface BookingFormProps {
  rooms?: Room[]; // Optional for homepage dropdown list
  preselectedRoomId?: string | number;
  onSuccessCallback?: () => void;
  className?: string;
  isCompact?: boolean;
}

export default function BookingForm({
  rooms = [],
  preselectedRoomId,
  onSuccessCallback,
  className = "",
  isCompact = false,
}: BookingFormProps) {
  const createBookingMutation = useCreateBooking();

  const [roomId, setRoomId] = useState<string>("");
  const [fullName, setFullName] = useState("");
  const [phone, setPhone] = useState("");
  const [email, setEmail] = useState("");
  const [preferredStart, setPreferredStart] = useState("");
  const [message, setMessage] = useState("");
  
  const [formError, setFormError] = useState("");
  const [isSuccess, setIsSuccess] = useState(false);

  // Bind preselected room on load
  useEffect(() => {
    if (preselectedRoomId) {
      setRoomId(String(preselectedRoomId));
    } else if (rooms.length > 0) {
      // Pick first available room if none selected
      const firstAvail = rooms.find((r) => r.status === "available");
      if (firstAvail) {
        setRoomId(String(firstAvail.id));
      }
    }
  }, [preselectedRoomId, rooms]);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setFormError("");

    if (!roomId) {
      setFormError("Mohon pilih unit kamar terlebih dahulu.");
      return;
    }
    if (!fullName.trim() || !phone.trim() || !email.trim() || !preferredStart) {
      setFormError("Mohon lengkapi semua kolom wajib dengan data yang benar.");
      return;
    }

    const payload: BookingRequest = {
      room_id: roomId,
      full_name: fullName,
      phone,
      email,
      preferred_start: preferredStart,
      message,
    };

    createBookingMutation.mutate(payload, {
      onSuccess: () => {
        setIsSuccess(true);
        if (onSuccessCallback) {
          setTimeout(() => {
            onSuccessCallback();
          }, 3000);
        }
      },
      onError: (err: any) => {
        const errorMsg = err?.response?.data?.error || "Gagal mengirim pengajuan. Silakan periksa koneksi Anda.";
        setFormError(errorMsg);
      },
    });
  };

  const selectedRoomDetails = rooms.find((r) => String(r.id) === roomId);

  if (isSuccess) {
    return (
      <div className="bg-white p-6 md:p-8 rounded-2xl border border-neutral-100 flex flex-col items-center justify-center text-center shadow-md animate-fade-in py-12">
        <div className="h-14 w-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5 scale-105 animate-pulse">
          <Check className="h-6 w-6 stroke-[3px]" />
        </div>
        <h3 className="font-sans font-bold text-xl text-neutral-900 mb-2">
          Pengajuan Terkirim!
        </h3>
        <p className="text-xs md:text-sm text-neutral-500 max-w-sm mb-6 leading-relaxed">
          Terima kasih. Pengajuan sewa Anda berhasil kami daftarkan. Tim administrasi KostKu segera menghubungi Anda melalui nomor WhatsApp atau Email dalam 1x24 jam untuk pencocokan berkas huni.
        </p>
        <div className="text-[10px] uppercase font-bold text-neutral-400 tracking-wider">
          SINKronisasi database sukses
        </div>
      </div>
    );
  }

  // Filter available rooms for the selection dropdown
  const availableRoomsList = rooms.filter((r) => r.status === "available");

  return (
    <form
      onSubmit={handleSubmit}
      className={`bg-white rounded-2xl border border-neutral-100 p-6 md:p-8 shadow-xs flex flex-col gap-4.5 ${className}`}
    >
      <div>
        <h4 className="font-sans font-bold text-lg text-neutral-900 leading-tight">
          Formulir Pengajuan Sewa
        </h4>
        <p className="text-[11px] text-neutral-400 mt-1">
          Lengkapi data awal huni Anda secara saksama.
        </p>
      </div>

      {formError && (
        <div className="bg-neutral-900 text-neutral-100 p-3 rounded-lg flex items-start gap-2.5 text-xs">
          <AlertCircle className="h-4.5 w-4.5 flex-shrink-0 text-amber-500" />
          <span className="font-light leading-relaxed">{formError}</span>
        </div>
      )}

      {/* 1. Room Selection (Hidden/Locked if preselected, else dropdown) */}
      {preselectedRoomId ? (
        <div className="bg-neutral-50 p-3 rounded-lg border border-neutral-100 flex items-center justify-between">
          <div>
            <p className="text-[9px] font-bold uppercase tracking-wider text-neutral-400">UNIT MAU DISEWA</p>
            <p className="text-xs font-bold text-neutral-900">
              {selectedRoomDetails?.room_code || `Kamar Unit #${preselectedRoomId}`}
            </p>
          </div>
          <span className="text-[10px] font-bold text-neutral-500 bg-neutral-200/50 px-2.5 py-1 rounded">
            LOCKED
          </span>
        </div>
      ) : (
        <div>
          <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-1.5 px-0.5">
            PILIH UNIT KAMAR AKTIF *
          </label>
          <select
            value={roomId}
            onChange={(e) => setRoomId(e.target.value)}
            className="w-full bg-neutral-50 border border-neutral-150 rounded-lg py-2.5 px-3 text-xs font-medium text-neutral-800 transition focus:outline-hidden focus:ring-1 focus:ring-neutral-900"
            required
          >
            <option value="">-- Pilih Kamar Tersedia --</option>
            {availableRoomsList.map((r) => (
              <option key={r.id} value={r.id}>
                {r.room_code} - ({r.type}) - Rp {r.monthly_price.toLocaleString("id-ID")}/bln
              </option>
            ))}
          </select>
        </div>
      )}

      {/* 2. Full Name Input */}
      <div>
        <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-1.5 px-0.5">
          NAMA LENGKAP PENYEWA *
        </label>
        <input
          type="text"
          placeholder="E.g. Bagas Adi Pratama"
          value={fullName}
          onChange={(e) => setFullName(e.target.value)}
          className="w-full bg-neutral-50 border border-neutral-150 rounded-lg py-2.5 px-3 text-xs font-semibold text-neutral-800 transition focus:outline-hidden focus:ring-1 focus:ring-neutral-900"
          required
        />
      </div>

      {/* Grid for Contact inputs */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        {/* 3. Phone */}
        <div>
          <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-1.5 px-0.5">
            NO. HANDPHONE (WHATSAPP) *
          </label>
          <input
            type="tel"
            placeholder="E.g. 081234567890"
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
            className="w-full bg-neutral-50 border border-neutral-150 rounded-lg py-2.5 px-3 text-xs font-semibold text-neutral-800 transition focus:outline-hidden focus:ring-1 focus:ring-neutral-900"
            required
          />
        </div>

        {/* 4. Email */}
        <div>
          <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-1.5 px-0.5">
            ALAMAT SURAT ELEKTRONIK (EMAIL) *
          </label>
          <input
            type="email"
            placeholder="E.g. bagas@gmail.com"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            className="w-full bg-neutral-50 border border-neutral-150 rounded-lg py-2.5 px-3 text-xs font-semibold text-neutral-800 transition focus:outline-hidden focus:ring-1 focus:ring-neutral-900"
            required
          />
        </div>
      </div>

      {/* 5. Preferred Start Date */}
      <div>
        <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-1.5 px-0.5">
          RENCANA TANGGAL MASUK HUNI *
        </label>
        <div className="relative">
          <input
            type="date"
            value={preferredStart}
            onChange={(e) => setPreferredStart(e.target.value)}
            className="w-full bg-neutral-50 border border-neutral-150 rounded-lg py-2.5 px-3 text-xs font-semibold text-neutral-800 transition focus:outline-hidden focus:ring-1 focus:ring-neutral-900"
            required
          />
        </div>
      </div>

      {/* 6. Message */}
      {!isCompact && (
        <div>
          <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-1.5 px-0.5">
            PESAN TAMBAHAN UNTUK PENGELOLA (OPSIONAL)
          </label>
          <textarea
            rows={3}
            placeholder="Tuliskan catatan khusus atau pertanyaan lainnya di sini..."
            value={message}
            onChange={(e) => setMessage(e.target.value)}
            className="w-full bg-neutral-50 border border-neutral-150 rounded-lg py-2.5 px-3 text-xs font-light text-neutral-800 transition focus:outline-hidden focus:ring-1 focus:ring-neutral-900"
          />
        </div>
      )}

      {/* Submit button */}
      <button
        type="submit"
        disabled={createBookingMutation.isPending}
        className="w-full mt-2 bg-neutral-900 hover:bg-neutral-800 border border-neutral-900 disabled:opacity-50 text-white rounded-xl py-3.5 px-6 text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer transition-colors shadow-xs"
      >
        {createBookingMutation.isPending ? (
          <>
            <svg
              className="animate-spin h-4 w-4 text-white"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle
                className="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                strokeWidth="4"
              ></circle>
              <path
                className="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              ></path>
            </svg>
            <span>Memproses...</span>
          </>
        ) : (
          <>
            <span>Kirim Pengajuan Online</span>
            <ChevronRight className="h-3.5 w-3.5" />
          </>
        )}
      </button>
    </form>
  );
}
