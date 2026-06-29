import { useState, useEffect } from "react";
import { useParams, Link, useNavigate } from "react-router-dom";
import { ChevronLeft, MapPin, Maximize2, Users, ArrowRight, ShieldCheck, X, Compass, Calendar, Sparkles } from "lucide-react";
import * as Icons from "lucide-react";
import { useRoomDetails, useLiveStats } from "../hooks/useAvailableRooms";
import { useRoomRealtime } from "../hooks/useRoomRealtime";
import Badge from "../components/Badge";
import BookingForm from "../components/BookingForm";

// Helper to parse Lucide icons dynamically to render API items safely
const getIconComponent = (iconName: string, className: string = "h-5 w-5") => {
  const LucideIcon = (Icons as any)[iconName] || Icons.HelpCircle;
  return <LucideIcon className={className} />;
};

export default function RoomDetail() {
  const { id } = useParams<{ id: string }>();
  const navigate = useNavigate();

  const [activePhoto, setActivePhoto] = useState<string>("");
  const [isLightboxOpen, setIsLightboxOpen] = useState(false);
  const [isBookingModalOpen, setIsBookingModalOpen] = useState(false);

  // TanStack detail fetch query
  const { data: room, isLoading, isError } = useRoomDetails(id || "");
  
  // Real-time synchronization
  const { recentlyAvailable } = useRoomRealtime();

  // Set default photo once data loads
  useEffect(() => {
    if (room && room.primary_photo_url) {
      setActivePhoto(room.primary_photo_url);
    }
  }, [room]);

  if (isLoading) {
    return (
      <div className="min-h-screen bg-neutral-50/20 pt-28 pb-16 flex items-center justify-center">
        <div className="flex flex-col items-center gap-4">
          <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-neutral-900" />
          <p className="text-xs font-semibold uppercase tracking-wider text-neutral-400">Memuat detail unit...</p>
        </div>
      </div>
    );
  }

  if (isError || !room) {
    return (
      <div className="min-h-screen bg-neutral-50/20 pt-28 pb-16 flex items-center justify-center px-6">
        <div className="max-w-md bg-white border border-neutral-100 rounded-2xl p-8 text-center shadow-xs">
          <X className="h-10 w-10 text-neutral-300 mx-auto mb-4" />
          <h3 className="font-sans font-bold text-lg text-neutral-800 mb-2">Unit Kamar Tidak Ditemukan</h3>
          <p className="text-xs text-neutral-500 mb-6">
            Kamar yang Anda cari mungkin sudah tidak aktif atau terhapus dari katalog pusat KostKu.
          </p>
          <Link
            to="/"
            className="inline-flex items-center gap-2 px-5 py-2.5 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-bold uppercase rounded-full transition-colors"
          >
            <ChevronLeft className="h-4 w-4" />
            Kembali ke Katalog
          </Link>
        </div>
      </div>
    );
  }

  const isAvailable = room.status === "available";
  const formatIDR = (price: number) => {
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      maximumFractionDigits: 0,
    }).format(price);
  };

  // Safe fallback galleries list
  const photosList = room.photos && room.photos.length > 0 ? room.photos : [room.primary_photo_url];

  return (
    <div className="min-h-screen bg-neutral-50/20 text-neutral-900 transition-colors duration-300">
      
      {/* Detail header top row */}
      <div className="max-w-7xl mx-auto px-6 pt-24 md:pt-32 pb-4">
        <button
          onClick={() => navigate(-1)}
          className="group inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-neutral-400 hover:text-neutral-950 transition-colors"
        >
          <ChevronLeft className="h-4 w-4 text-neutral-400 group-hover:-translate-x-0.5 transition-transform" />
          <span>Kembali ke katalog kamar</span>
        </button>
      </div>

      {/* Main Grid: Gallery Left vs Specs/Inquiry Right */}
      <section className="max-w-7xl mx-auto px-6 pb-24 grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-12">
        
        {/* Left Side: Photo Gallery Layout (Col 7) */}
        <div className="lg:col-span-7 flex flex-col gap-4">
          {/* Spotlight Main Photo viewport */}
          <div
            onClick={() => setIsLightboxOpen(true)}
            className="relative aspect-4/3 rounded-2xl overflow-hidden bg-neutral-100 border border-neutral-100 hover:border-neutral-300 shadow-sm cursor-pointer group"
          >
            <img
              src={activePhoto || room.primary_photo_url}
              alt={room.room_code}
              referrerPolicy="no-referrer"
              className="w-full h-full object-cover group-hover:scale-[1.01] transition-transform duration-500 filter brightness-95"
            />
            
            {/* Top-left Badges */}
            <div className="absolute top-4 left-4 flex flex-col gap-2 z-10">
              {isAvailable ? (
                <Badge variant="success">TERSEDIA</Badge>
              ) : (
                <Badge variant="occupied">TERISI POSISI</Badge>
              )}
              {recentlyAvailable.includes(String(room.id)) && (
                <Badge variant="alert" className="animate-bounce">Baru Saja Tersedia</Badge>
              )}
            </div>

            {/* Hover full screen hint */}
            <div className="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition-opacity duration-300">
              <div className="bg-black/30 backdrop-blur-md p-3 rounded-full border border-white/20">
                <Maximize2 className="h-5 w-5" />
              </div>
            </div>
          </div>

          {/* Thumbnail strip row */}
          {photosList.length > 1 && (
            <div className="grid grid-cols-3 gap-3">
              {photosList.map((photo, index) => (
                <button
                  key={index}
                  onClick={() => setActivePhoto(photo)}
                  className={`relative aspect-4/3 rounded-xl overflow-hidden border-2 bg-neutral-100 transition-all ${
                    activePhoto === photo ? "border-neutral-900 shadow-xs scale-98" : "border-transparent opacity-70 hover:opacity-100"
                  }`}
                >
                  <img src={photo} alt={`${room.room_code} thumb ${index + 1}`} className="w-full h-full object-cover" />
                </button>
              ))}
            </div>
          )}
        </div>

        {/* Right Side: Specifications, Prices, Inquiry Actions (Col 5) */}
        <div className="lg:col-span-5 flex flex-col gap-7">
          
          {/* Section 1: Title, Location & Price */}
          <div>
            <div className="flex items-center gap-2 mb-2">
              <Badge variant="neutral">Lt. {room.floor}</Badge>
              <span className="text-[10px] text-neutral-400 font-bold uppercase tracking-widest">/ SPESIFIKASI PREMIUM</span>
            </div>
            
            <h1 className="font-sans font-bold text-3xl md:text-4xl text-neutral-900 tracking-tight leading-tight">
              {room.room_code}
            </h1>
            
            <div className="flex items-center gap-1.5 text-neutral-400 text-xs mt-2 mb-5">
              <MapPin className="h-4 w-4 text-neutral-400" />
              <span>{room.location || `Lantai ${room.floor}, Sayap Kompleks KostKu`}</span>
            </div>

            <div className="bg-white border border-neutral-100 rounded-xl p-4 flex items-center justify-between shadow-2xs">
              <div>
                <p className="text-[9px] font-bold uppercase tracking-wider text-neutral-400">TARIF SEWA BULANAN</p>
                <p className="font-sans font-bold text-lg md:text-xl text-neutral-950 mt-0.5 tracking-tight">
                  {formatIDR(room.monthly_price)}
                </p>
              </div>
              <span className="text-xs text-neutral-500 font-light font-sans bg-neutral-50 px-3 py-1.5 rounded-lg border border-neutral-100/50">
                Bersih & Terpadu
              </span>
            </div>
          </div>

          <div className="h-px bg-neutral-100" />

          {/* Section 2: Room description */}
          <div>
            <h3 className="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-2">/ URAIAN DETAIL</h3>
            <p className="font-sans text-neutral-600 text-xs md:text-sm font-light leading-relaxed">
              {room.description ||
                "Nikmati hunian eksklusif dengan tata ruang modular yang efisien di KostKu. Didesain artistik berorientasi kenyamanan individu dengan paparan sinar matahari pagi yang menyehatkan, lemari serba guna, meja belajar, serta sistem proteksi ganda access card."}
            </p>
          </div>

          {/* Section 3: Room key specifications in horizontal rows */}
          <div>
            <h3 className="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-3">/ DATA FISIK UNIT</h3>
            <div className="grid grid-cols-2 gap-3">
              
              <div className="bg-neutral-50 p-3 rounded-lg flex items-center gap-3 border border-neutral-100/50">
                <Maximize2 className="h-5 w-5 text-neutral-500 flex-shrink-0" />
                <div>
                  <p className="text-[9px] font-bold text-neutral-400 uppercase tracking-wider">LUAS RUANGAN</p>
                  <p className="text-xs font-semibold text-neutral-800">{room.area_m2} m² (Fungsional)</p>
                </div>
              </div>

              <div className="bg-neutral-50 p-3 rounded-lg flex items-center gap-3 border border-neutral-100/50">
                <Users className="h-5 w-5 text-neutral-500 flex-shrink-0" />
                <div>
                  <p className="text-[9px] font-bold text-neutral-400 uppercase tracking-wider">KAPASITAS MAKS</p>
                  <p className="text-xs font-semibold text-neutral-800">{room.max_occupants} Orang Huni</p>
                </div>
              </div>

              <div className="bg-neutral-50 p-3 rounded-lg flex items-center gap-3 border border-neutral-100/50">
                <Compass className="h-5 w-5 text-neutral-500 flex-shrink-0" />
                <div>
                  <p className="text-[9px] font-bold text-neutral-400 uppercase tracking-wider">KORELASI ARSITEK</p>
                  <p className="text-xs font-semibold text-neutral-800">Tipe {room.type}</p>
                </div>
              </div>

              <div className="bg-neutral-50 p-3 rounded-lg flex items-center gap-3 border border-neutral-100/50">
                <ShieldCheck className="h-5 w-5 text-neutral-500 flex-shrink-0" />
                <div>
                  <p className="text-[9px] font-bold text-neutral-400 uppercase tracking-wider">SINKRONISASI ASSET</p>
                  <p className="text-xs font-semibold text-neutral-800">Sertifikasi Aman</p>
                </div>
              </div>

            </div>
          </div>

          <div className="h-px bg-neutral-100" />

          {/* Section 4: Facilities layout */}
          <div>
            <h3 className="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-3">/ FASILITAS KELENGKAPAN</h3>
            <div className="flex flex-wrap gap-2.5">
              {room.facilities && room.facilities.map((fac) => (
                <div
                  key={fac.id}
                  className="inline-flex items-center gap-2 px-3 py-2 bg-white border border-neutral-100 text-neutral-700 rounded-lg text-xs font-medium shadow-3xs"
                >
                  <span className="text-neutral-500">{getIconComponent(fac.icon, "h-4 w-4")}</span>
                  <span>{fac.name}</span>
                </div>
              ))}
            </div>
          </div>

          <div className="h-px bg-neutral-100 mt-2" />

          {/* Section 5: Checkout Booking Actions */}
          <div>
            {isAvailable ? (
              <button
                onClick={() => setIsBookingModalOpen(true)}
                className="w-full bg-neutral-900 hover:bg-neutral-800 border border-neutral-900 text-white rounded-xl py-4.5 px-6 font-semibold uppercase tracking-wider text-xs flex items-center justify-center gap-2 cursor-pointer shadow-md transition-colors"
              >
                <span>Ajukan Sewa {room.room_code} Sekarang</span>
                <ArrowRight className="h-4 w-4" />
              </button>
            ) : (
              <button
                disabled
                className="w-full bg-neutral-150 text-neutral-400 border border-neutral-200 rounded-xl py-4.5 px-6 font-semibold uppercase tracking-wider text-xs flex items-center justify-center gap-2 cursor-not-allowed"
              >
                Kamar Ini Sudah Terisi / Tidak Aktif
              </button>
            )}
            <p className="text-center text-[10px] text-neutral-400 mt-2">
              * Pengajuan online tidak dikenakan biaya verifikasi berkas awal huni huni.
            </p>
          </div>

        </div>

      </section>

      {/* FULL-SCREEN IMAGE LIGHTBOX POPUP */}
      {isLightboxOpen && (
        <div className="fixed inset-0 z-50 bg-neutral-950/95 backdrop-blur-md flex flex-col items-center justify-center p-4 animate-fade-in">
          <button
            onClick={() => setIsLightboxOpen(false)}
            className="absolute top-6 right-6 p-2 rounded-full border border-white/20 text-white hover:bg-white/10 transition"
            aria-label="Close lightbox"
          >
            <X className="h-6 w-6" />
          </button>
          
          <div className="max-w-5xl w-full aspect-16/10 md:aspect-16/9 overflow-hidden rounded-2xl border border-white/10 shadow-2xl">
            <img src={activePhoto} alt={room.room_code} className="w-full h-full object-cover" />
          </div>

          {/* Lightbox thumb selections under main strip */}
          {photosList.length > 1 && (
            <div className="flex items-center gap-3 mt-6">
              {photosList.map((photo, idx) => (
                <button
                  key={idx}
                  onClick={() => setActivePhoto(photo)}
                  className={`h-12 w-16 rounded-lg overflow-hidden border-2 transition ${
                    activePhoto === photo ? "border-white scale-105 shadow-md" : "border-transparent opacity-40 hover:opacity-100"
                  }`}
                >
                  <img src={photo} alt="" className="w-full h-full object-cover" />
                </button>
              ))}
            </div>
          )}
        </div>
      )}

      {/* AJUKAN SEWA MODAL POPUP */}
      {isBookingModalOpen && (
        <div className="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-md transition-opacity duration-300 animate-fade-in">
          <div className="relative bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-neutral-100 animate-scale-up">
            
            <div className="bg-neutral-50 px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
              <div>
                <p className="text-[9px] font-bold uppercase tracking-widest text-neutral-400">AJUKAN SEWA INTERAKTIF</p>
                <h3 className="font-sans font-bold text-md text-neutral-900 mt-0.5">
                  Unit {room.room_code}
                </h3>
              </div>
              <button
                onClick={() => setIsBookingModalOpen(false)}
                className="p-1 rounded-full border border-neutral-200 text-neutral-400 hover:text-neutral-900 bg-white hover:border-neutral-400 transition"
                aria-label="Close modal"
              >
                <X className="h-4.5 w-4.5" />
              </button>
            </div>

            <div className="max-h-[80vh] overflow-y-auto p-6 md:p-8">
              <BookingForm
                preselectedRoomId={room.id}
                onSuccessCallback={() => setIsBookingModalOpen(false)}
                className="!border-none !shadow-none !p-0"
                isCompact={true}
              />
            </div>
            
          </div>
        </div>
      )}

    </div>
  );
}
