import { useState, Suspense, lazy } from "react";
import { X, SlidersHorizontal, AlertCircle, Sparkles } from "lucide-react";
import { Room, RoomQueryParams } from "../types";
import { useAvailableRooms, useFacilities, useLiveStats } from "../hooks/useAvailableRooms";
import { useRoomRealtime } from "../hooks/useRoomRealtime";

// Eagerly loaded Above-the-fold components
import Navbar from "../components/Navbar";
import Hero from "../components/Hero";
import ElaraReveal from "../components/ElaraReveal";

// Lazy loaded Below-the-fold components
const DragCarousel = lazy(() => import("../components/DragCarousel"));
const HighlightStrip = lazy(() => import("../components/HighlightStrip"));
const RoomGrid = lazy(() => import("../components/RoomGrid"));
const StepsSection = lazy(() => import("../components/StepsSection"));
const BookingForm = lazy(() => import("../components/BookingForm"));
const FaqAccordion = lazy(() => import("../components/FaqAccordion"));
const MarqueeStrip = lazy(() => import("../components/MarqueeStrip"));
const Testimonial = lazy(() => import("../components/Testimonial"));
const Footer = lazy(() => import("../components/Footer"));

export default function Home() {
  const [filters, setFilters] = useState<RoomQueryParams>({});
  const [selectedRoom, setSelectedRoom] = useState<Room | null>(null);

  // TanStack queries
  const { data: rooms, isLoading: rLoading, isError: rError } = useAvailableRooms(filters);
  const { data: facilities } = useFacilities();
  const { data: stats, isLoading: sLoading } = useLiveStats();

  // SSE/Websocket connection hook
  const { recentlyAvailable, connectionStatus } = useRoomRealtime();

  // Search submission callback from Hero search bar
  const handleHeroSearch = (searchParams: RoomQueryParams) => {
    setFilters(searchParams);
  };

  // Open booking modal
  const handleOpenBookingModal = (room: Room) => {
    setSelectedRoom(room);
  };

  // Close booking modal
  const handleCloseBookingModal = () => {
    setSelectedRoom(null);
  };

  return (
    <div className="min-h-screen bg-neutral-50/20 text-neutral-900 selection:bg-neutral-900 selection:text-white">
      {/* GSAP Elara Reveal (Preloader/Hero Animation) */}
      <ElaraReveal />

      {/* 1. Navbar */}
      <Navbar onOpenBookingModal={() => {
        // If they click CTA in navbar, open generic booking
        const element = document.getElementById("general-booking-section");
        if (element) {
          element.scrollIntoView({ behavior: "smooth" });
        }
      }} />

      {/* 2. Hero Section + Floating Search Bar */}
      <Hero onSearch={handleHeroSearch} facilities={facilities} />

      <Suspense fallback={<div className="min-h-screen flex items-center justify-center text-neutral-500 font-medium">Memuat bagian halaman...</div>}>
        {/* Framer Motion Draggable Carousel (Showcase) */}
        <DragCarousel />

        {/* 3. Highlight Strip with Live Counts */}
        <HighlightStrip
          stats={stats}
          isLoading={sLoading}
          connectionStatus={connectionStatus}
        />

        {/* 4. Room Grid with Side filter */}
        <RoomGrid
          rooms={rooms}
          isLoading={rLoading}
          isError={rError}
          facilities={facilities}
          recentlyAvailable={recentlyAvailable}
          filters={filters}
          setFilters={setFilters}
          onOpenBooking={handleOpenBookingModal}
        />

        {/* 5. How It Works Steps section */}
        <StepsSection />

        {/* 6. High contrast Split CTA Section "Belum menemukan kamar cocok?" */}
        <section id="general-booking-section" className="grid grid-cols-1 lg:grid-cols-12 bg-neutral-950 text-white min-h-[550px] items-stretch">
          {/* Left side: Premium organic dusky photo */}
          <div className="lg:col-span-5 relative min-h-64 lg:min-h-auto overflow-hidden">
            <img
              src="https://images.unsplash.com/photo-1510798831971-661eb04b3739?q=80&w=1200&auto=format&fit=crop"
              alt="KostKu Twilight Cozy Architecture"
              loading="lazy"
              decoding="async"
              className="absolute inset-0 w-full h-full object-cover filter brightness-[0.7] saturate-[0.8]"
            />
            <div className="absolute inset-0 bg-linear-to-r from-black/50 via-transparent to-transparent p-8 md:p-14 flex flex-col justify-between z-10">
              <div className="bg-white/10 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20 flex items-center gap-1.5 self-start text-[10px] uppercase font-bold tracking-wider">
                <Sparkles className="h-3.5 w-3.5 text-amber-300" />
                <span>LAYANAN KONSULTASI GRATIS</span>
              </div>
              
              <div className="max-w-md">
                <h3 className="font-sans font-bold text-2xl md:text-3xl text-white tracking-tight leading-tight mb-3">
                  Belum Menemukan Kamar Yang Cocok?
                </h3>
                <p className="font-sans text-neutral-300 text-xs md:text-sm leading-relaxed font-light">
                  Gedung KostKu melakukan ekspansi unit baru secara kontinu. Kirimkan preferensi tinggal Anda, ketersediaan kasur, maupun letak kampus di formulir samping. Tim representatif kami segera merekomendasikan unit cadangan terbaik secepatnya.
                </p>
              </div>
            </div>
          </div>

          {/* Right side: Interactive Form inside clean charcoal background padding */}
          <div className="lg:col-span-7 flex items-center justify-center p-6 md:p-14 lg:p-20 bg-neutral-900 border-l border-neutral-800">
            <div className="w-full max-w-lg">
              <BookingForm
                rooms={rooms}
                className="!border-none !shadow-none !bg-transparent !p-0 select text-neutral-100"
              />
            </div>
          </div>
        </section>

        {/* 7. FAQ Accordion */}
        <FaqAccordion />

        {/* 8. Marquee endless tape loop */}
        <MarqueeStrip />

        {/* 9. Testimonials quote slider */}
        <Testimonial />

        {/* 10. Footer with giant Watermark */}
        <Footer />
      </Suspense>

      {/* 11. Modal Checkout Booking Form Pop-up overlay */}
      {selectedRoom && (
        <div className="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-md transition-opacity duration-300 animate-fade-in">
          <div className="relative bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-neutral-100 animate-scale-up">
            
            {/* Header detail info panel */}
            <div className="bg-neutral-50 px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
              <div>
                <p className="text-[9px] font-bold uppercase tracking-widest text-neutral-400">AJUKAN SEWA INTERAKTIF</p>
                <h3 className="font-sans font-bold text-md text-neutral-900 mt-0.5">
                  Unit {selectedRoom.room_code}
                </h3>
              </div>
              <button
                onClick={handleCloseBookingModal}
                className="p-1 rounded-full border border-neutral-200 text-neutral-400 hover:text-neutral-900 bg-white hover:border-neutral-400 transition"
                aria-label="Close modal"
              >
                <X className="h-4.5 w-4.5" />
              </button>
            </div>

            {/* Inner Form content */}
            <div className="max-h-[80vh] overflow-y-auto p-6 md:p-8">
              <BookingForm
                preselectedRoomId={selectedRoom.id}
                onSuccessCallback={handleCloseBookingModal}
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
