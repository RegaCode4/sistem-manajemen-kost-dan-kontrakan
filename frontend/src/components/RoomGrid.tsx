import React, { useState, useMemo } from "react";
import { SlidersHorizontal, ArrowUpDown, ChevronLeft, ChevronRight, AlertCircle, RefreshCw } from "lucide-react";
import { Room, RoomQueryParams, Facility } from "../types";
import RoomCard from "./RoomCard";
import FilterPanel from "./FilterPanel";

interface RoomGridProps {
  rooms: Room[] | undefined;
  isLoading: boolean;
  isError: boolean;
  facilities: Facility[] | undefined;
  recentlyAvailable: string[];
  filters: RoomQueryParams;
  setFilters: (filters: RoomQueryParams | ((prev: RoomQueryParams) => RoomQueryParams)) => void;
  onOpenBooking: (room: Room) => void;
}

export default function RoomGrid({
  rooms = [],
  isLoading,
  isError,
  facilities = [],
  recentlyAvailable,
  filters,
  setFilters,
  onOpenBooking,
}: RoomGridProps) {
  const [showMobileFilters, setShowMobileFilters] = useState(false);
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 9;

  // Handles dropdown sorting change
  const handleSortChange = (e: React.ChangeEvent<HTMLSelectElement>) => {
    setFilters((prev) => ({
      ...prev,
      sort: e.target.value || undefined,
    }));
    setCurrentPage(1); // reset page
  };

  // Pagination Calculations
  const paginatedRooms = useMemo(() => {
    const startIndex = (currentPage - 1) * itemsPerPage;
    return rooms.slice(startIndex, startIndex + itemsPerPage);
  }, [rooms, currentPage]);

  const totalPages = Math.ceil(rooms.length / itemsPerPage) || 1;

  const handlePageChange = (page: number) => {
    if (page >= 1 && page <= totalPages) {
      setCurrentPage(page);
      // scroll to room-grid section
      const scrollTarget = document.getElementById("kamar-tersedia");
      if (scrollTarget) {
        scrollTarget.scrollIntoView({ behavior: "smooth" });
      }
    }
  };

  return (
    <section id="kamar-tersedia" className="py-20 bg-neutral-50/30">
      <div className="max-w-7xl mx-auto px-6">
        {/* Editorial Section title with leading slash */}
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
          <div>
            <h2 className="font-sans font-bold text-3xl md:text-4xl text-neutral-900 tracking-tight">
              / Kamar Tersedia
            </h2>
            <p className="font-sans text-neutral-500 text-xs md:text-sm mt-2 max-w-lg">
              Daftar hunian kos & kontrakan aktif. Gunakan filter untuk mengerucutkan pencarian sesuai kenyamanan Anda.
            </p>
          </div>

          {/* Quick controls bar */}
          <div className="flex items-center gap-3">
            {/* Filter Toggle Button for mobile */}
            <button
              onClick={() => setShowMobileFilters(true)}
              className="lg:hidden flex items-center gap-2 px-4 py-2 border border-neutral-200 rounded-full text-xs font-semibold uppercase text-neutral-700 bg-white hover:border-neutral-400 transition"
            >
              <SlidersHorizontal className="h-3.5 w-3.5" />
              <span>Filter ({Object.keys(filters).length})</span>
            </button>

            {/* Sorting Combobox */}
            <div className="relative flex items-center border border-neutral-200 rounded-full bg-white px-4 py-2 hover:border-neutral-400 transition">
              <ArrowUpDown className="h-3.5 w-3.5 text-neutral-400 mr-2" />
              <select
                value={filters.sort || ""}
                onChange={handleSortChange}
                className="bg-transparent text-xs font-semibold text-neutral-700 uppercase tracking-wider focus:outline-hidden pr-2 cursor-pointer"
              >
                <option value="">Rekomendasi Kami</option>
                <option value="price_asc">Harga: Termurah</option>
                <option value="price_desc">Harga: Termahal</option>
                <option value="size_desc">Ukuran: Terluas</option>
              </select>
            </div>
          </div>
        </div>

        {/* Core Layout Grid: Filter sidebar vs Room list */}
        <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
          {/* Desktop Filter Panel */}
          <div className="hidden lg:block lg:col-span-1">
            <FilterPanel
              filters={filters}
              setFilters={setFilters}
              facilities={facilities}
            />
          </div>

          {/* Mobile Filter Sheet overlay */}
          {showMobileFilters && (
            <div className="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex justify-end lg:hidden">
              <div className="w-full max-w-sm h-full bg-white shadow-2xl p-6 relative flex flex-col justify-between">
                <FilterPanel
                  filters={filters}
                  setFilters={setFilters}
                  facilities={facilities}
                  onClose={() => setShowMobileFilters(false)}
                />
                <button
                  onClick={() => setShowMobileFilters(false)}
                  className="w-full mt-6 py-3 bg-neutral-900 hover:bg-neutral-800 text-white font-semibold uppercase tracking-wider text-xs rounded-full transition-colors"
                >
                  Terapkan Filter ({rooms.length} Ditemukan)
                </button>
              </div>
            </div>
          )}

          {/* Room Display Grid - 3 Columns inside container */}
          <div className="lg:col-span-3 flex flex-col gap-10">
            {isLoading ? (
              /* Loading Skeletons */
              <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                {[1, 2, 3, 4, 5, 6].map((idx) => (
                  <div
                    key={idx}
                    className="bg-white rounded-2xl border border-neutral-100 overflow-hidden shadow-xs animate-pulse p-4 flex flex-col gap-4 h-[380px]"
                  >
                    <div className="bg-neutral-200 aspect-4/3 rounded-xl w-full" />
                    <div className="flex justify-between items-center mt-2">
                      <div className="h-5 bg-neutral-200 rounded-sm w-1/2" />
                      <div className="h-5 bg-neutral-200 rounded-sm w-1/4" />
                    </div>
                    <div className="h-4 bg-neutral-100 rounded-sm w-3/4" />
                    <div className="h-8 bg-neutral-50 rounded-lg w-full mt-auto" />
                    <div className="grid grid-cols-2 gap-3 mt-1">
                      <div className="h-9 bg-neutral-100 rounded-full" />
                      <div className="h-9 bg-neutral-200 rounded-full" />
                    </div>
                  </div>
                ))}
              </div>
            ) : isError ? (
              /* Error State */
              <div className="flex flex-col items-center justify-center p-12 border border-neutral-100 bg-white rounded-2xl text-center shadow-xs">
                <AlertCircle className="h-10 w-10 text-neutral-300 mb-4" />
                <h4 className="font-sans font-semibold text-neutral-800 mb-2">
                  Gagal Memuat Kamar
                </h4>
                <p className="text-neutral-500 text-xs mb-4 max-w-sm">
                  Koneksi server gagal merespons. Silakan coba muat ulang halaman ini.
                </p>
                <button
                  onClick={() => setFilters({})}
                  className="px-5 py-2 border border-neutral-800 text-xs font-bold uppercase rounded-full text-neutral-800 hover:bg-neutral-900 hover:text-white transition-colors"
                >
                  Coba lagi
                </button>
              </div>
            ) : rooms.length === 0 ? (
              /* Empty Search state */
              <div className="flex flex-col items-center justify-center py-20 border border-neutral-100 bg-white rounded-2xl text-center shadow-xs">
                <SlidersHorizontal className="h-10 w-10 text-neutral-300 mb-4" />
                <h4 className="font-sans font-semibold text-neutral-800 mb-1">
                  Kamar Tidak Ditemukan
                </h4>
                <p className="text-neutral-400 text-xs mb-6 max-w-xs">
                  Tidak ada kamar yang sesuai dengan kriteria filter Anda saat ini. Silakan coba reset atau kurangi filter.
                </p>
                <button
                  onClick={() => setFilters({})}
                  className="px-5 py-2.5 bg-neutral-950 hover:bg-neutral-800 text-white text-xs font-semibold uppercase tracking-wider rounded-full transition-colors"
                >
                  Reset Semua Filter
                </button>
              </div>
            ) : (
              /* Available Rooms Grid */
              <div>
                <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                  {paginatedRooms.map((room) => (
                    <RoomCard
                      key={room.id}
                      room={room}
                      isRecentlyAvailable={recentlyAvailable.includes(String(room.id))}
                      onOpenBooking={onOpenBooking}
                    />
                  ))}
                </div>

                {/* Deluxe Pagination Controls mirroring reference precisely */}
                {totalPages > 1 && (
                  <div className="mt-14 flex items-center justify-center gap-2">
                    {/* Previous step */}
                    <button
                      onClick={() => handlePageChange(currentPage - 1)}
                      disabled={currentPage === 1}
                      className="h-9 w-9 border border-neutral-100 rounded-full flex items-center justify-center text-neutral-600 hover:text-neutral-900 hover:border-neutral-300 disabled:opacity-30 disabled:pointer-events-none transition cursor-pointer"
                      aria-label="Previous page"
                    >
                      <ChevronLeft className="h-4 w-4" />
                    </button>

                    {/* Pages numbers in center */}
                    <div className="flex items-center gap-1.5">
                      {Array.from({ length: totalPages }, (_, i) => i + 1).map((p) => (
                        <button
                          key={p}
                          onClick={() => handlePageChange(p)}
                          className={`h-9 w-9 rounded-full text-xs font-semibold transition-all cursor-pointer ${
                            currentPage === p
                              ? "bg-neutral-900 border border-neutral-900 text-white shadow-xs"
                              : "border border-neutral-100 text-neutral-600 hover:text-neutral-900 hover:bg-neutral-50/50"
                          }`}
                        >
                          {p}
                        </button>
                      ))}
                    </div>

                    {/* Next step */}
                    <button
                      onClick={() => handlePageChange(currentPage + 1)}
                      disabled={currentPage === totalPages}
                      className="h-9 w-9 border border-neutral-100 rounded-full flex items-center justify-center text-neutral-600 hover:text-neutral-900 hover:border-neutral-300 disabled:opacity-30 disabled:pointer-events-none transition cursor-pointer"
                      aria-label="Next page"
                    >
                      <ChevronRight className="h-4 w-4" />
                    </button>
                  </div>
                )}
              </div>
            )}
          </div>
        </div>
      </div>
    </section>
  );
}
