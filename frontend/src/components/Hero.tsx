import { useState } from "react";
import { Search, MapPin, SlidersHorizontal, ChevronRight, Check } from "lucide-react";
import { RoomQueryParams, Facility } from "../types";

interface HeroProps {
  onSearch: (filters: RoomQueryParams) => void;
  facilities: Facility[] | undefined;
}

export default function Hero({ onSearch, facilities = [] }: HeroProps) {
  const [type, setType] = useState<string>("");
  const [priceRange, setPriceRange] = useState<string>("");
  const [floor, setFloor] = useState<string>("");
  const [selectedFacilities, setSelectedFacilities] = useState<string[]>([]);
  const [showFacList, setShowFacList] = useState(false);

  const handleFacilityToggle = (facId: string) => {
    setSelectedFacilities((prev) =>
      prev.includes(facId) ? prev.filter((id) => id !== facId) : [...prev, facId]
    );
  };

  const handleSearch = (e: any) => {
    e.preventDefault();
    
    let min_price = "";
    let max_price = "";

    if (priceRange === "under-1.5") {
      max_price = "1500000";
    } else if (priceRange === "1.5-2.5") {
      min_price = "1500000";
      max_price = "2500000";
    } else if (priceRange === "above-2.5") {
      min_price = "2500000";
    }

    const filters: RoomQueryParams = {
      type: type || undefined,
      min_price: min_price || undefined,
      max_price: max_price || undefined,
      floor: floor || undefined,
      facilities: selectedFacilities.length > 0 ? selectedFacilities : undefined,
    };

    onSearch(filters);

    // Scroll down smoothly to Rooms Section
    const element = document.getElementById("kamar-tersedia");
    if (element) {
      element.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <section id="hero" className="pt-28 md:pt-40 bg-neutral-50/50 pb-20">
      <div className="max-w-7xl mx-auto px-6">
        {/* Editorial Header Row: Headline Left, Paragraph Right */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-start mb-14 md:mb-20">
          <div className="lg:col-span-7">
            <h1 className="font-sans font-bold text-5xl md:text-6xl lg:text-[72px] tracking-tighter text-neutral-900 leading-[0.95] mb-6">
              Ruang Minimalis /<br />
              Dekat Kampus.
            </h1>
          </div>
          <div className="lg:col-span-5 lg:pt-4">
            <div className="text-xs font-bold uppercase tracking-widest text-neutral-400 mb-4 flex items-center gap-2">
              <span>/ SEWA KOS MODERN</span>
              <span className="w-8 h-px bg-neutral-200"></span>
              <span>EST. 2026</span>
            </div>
            <p className="font-sans text-neutral-600 text-base md:text-lg max-w-md leading-relaxed font-light">
              KostKu menghadirkan hunian kos & kontrakan terkurasi dengan sistem manajemen digital terpadu. 
              Pantau ketersediaan kamar secara langsung, ajukan sewa secara online, dan nikmati lingkungan hunian 
              yang eksklusif, rapi, dan transparan.
            </p>
          </div>
        </div>

        {/* Hero Banner Image */}
        <div className="relative rounded-2xl md:rounded-3xl overflow-hidden aspect-16/9 md:aspect-21/9 shadow-xs">
          <img
            src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1600&auto=format&fit=crop"
            alt="KostKu Modern Modular Property"
            className="w-full h-full object-cover filter brightness-[0.9] saturate-[0.85] hover:scale-101 transition-transform duration-700"
          />
          {/* Overlay text detail or video button mimicking the reference play button */}
          <div className="absolute inset-0 bg-linear-to-t from-black/40 via-transparent to-transparent flex items-end p-6 md:p-12">
            <div className="text-white flex flex-col md:flex-row md:items-center justify-between w-full gap-4">
              <div>
                <p className="text-sm font-light text-neutral-200 mb-1">Lokasi Strategis</p>
                <div className="flex items-center gap-1.5 text-base md:text-lg font-medium">
                  <MapPin className="h-4 w-4 text-neutral-300" />
                  <span>Kawasan Edukasi & Bisnis Utama</span>
                </div>
              </div>
              <div className="flex items-center gap-3 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full border border-white/20 self-start md:self-auto text-xs">
                <span className="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Update Ketersediaan Terkini</span>
              </div>
            </div>
          </div>
        </div>

        {/* Floating Search/Filter Bar */}
        <div className="relative max-w-5xl mx-auto -mt-16 md:-mt-12 z-20 px-4 md:px-0">
          <form
            onSubmit={handleSearch}
            className="bg-white rounded-3xl p-5 md:p-6 shadow-2xl border border-neutral-150/80 flex flex-col md:flex-row gap-5 items-stretch md:items-center"
          >
            {/* Field 1: Tipe Kamar */}
            <div className="flex-1 min-w-0 md:border-r md:border-neutral-100 md:pr-4">
              <label className="block text-[10px] font-bold uppercase tracking-[0.15em] text-neutral-400 mb-1.5 px-1">
                Tipe Kamar
              </label>
              <select
                value={type}
                onChange={(e) => setType(e.target.value)}
                className="w-full bg-transparent text-sm font-semibold text-neutral-900 focus:outline-hidden cursor-pointer py-1 px-1 border-none"
              >
                <option value="">Semua Tipe</option>
                <option value="Standard">Standard</option>
                <option value="AC">Tipe AC</option>
                <option value="En-Suite">Tipe En-Suite</option>
              </select>
            </div>

            {/* Field 2: Rentang Harga */}
            <div className="flex-1 min-w-0 md:border-r md:border-neutral-100 md:pr-4">
              <label className="block text-[10px] font-bold uppercase tracking-[0.15em] text-neutral-400 mb-1.5 px-1">
                Harga Bulanan
              </label>
              <select
                value={priceRange}
                onChange={(e) => setPriceRange(e.target.value)}
                className="w-full bg-transparent text-sm font-semibold text-neutral-900 focus:outline-hidden cursor-pointer py-1 px-1 border-none"
              >
                <option value="">Semua Harga</option>
                <option value="under-1.5">Di bawah Rp 1,5 Juta</option>
                <option value="1.5-2.5">Rp 1,5jt - Rp 2,5 Juta</option>
                <option value="above-2.5">Di atas Rp 2,5 Juta</option>
              </select>
            </div>

            {/* Field 3: Lantai */}
            <div className="flex-1 min-w-0 md:border-r md:border-neutral-100 md:pr-4">
              <label className="block text-[10px] font-bold uppercase tracking-[0.15em] text-neutral-400 mb-1.5 px-1">
                Letak Lantai
              </label>
              <select
                value={floor}
                onChange={(e) => setFloor(e.target.value)}
                className="w-full bg-transparent text-sm font-semibold text-neutral-900 focus:outline-hidden cursor-pointer py-1 px-1 border-none"
              >
                <option value="">Semua Lantai</option>
                <option value="1">Lantai 1</option>
                <option value="2">Lantai 2</option>
                <option value="3">Lantai 3</option>
              </select>
            </div>

            {/* Field 4: Fasilitas Multi-select */}
            <div className="flex-1 relative min-w-0 md:border-r md:border-neutral-100 md:pr-4">
              <label className="block text-[10px] font-bold uppercase tracking-[0.15em] text-neutral-400 mb-1.5 px-1">
                Fasilitas Kamar
              </label>
              <button
                type="button"
                onClick={() => setShowFacList(!showFacList)}
                className="w-full bg-transparent text-sm font-semibold text-neutral-900 focus:outline-hidden cursor-pointer py-1 px-1 text-left flex items-center justify-between"
              >
                <span className="truncate">
                  {selectedFacilities.length === 0
                    ? "Semua Fasilitas"
                    : `${selectedFacilities.length} Terpilih`}
                </span>
                <SlidersHorizontal className="h-3.5 w-3.5 text-neutral-400 flex-shrink-0" />
              </button>

              {showFacList && (
                <div className="absolute top-full left-0 right-0 mt-3 bg-white border border-neutral-150 rounded-2xl shadow-2xl p-4 flex flex-col gap-2.5 z-50 max-h-56 overflow-y-auto">
                  {facilities.map((fac) => (
                    <button
                      key={fac.id}
                      type="button"
                      onClick={() => handleFacilityToggle(String(fac.id))}
                      className="flex items-center justify-between text-left px-2 py-1.5 text-xs text-neutral-700 hover:bg-neutral-50 rounded-lg transition-colors"
                    >
                      <span>{fac.name}</span>
                      {selectedFacilities.includes(String(fac.id)) && (
                        <Check className="h-3.5 w-3.5 text-neutral-900" />
                      )}
                    </button>
                  ))}
                  {selectedFacilities.length > 0 && (
                    <button
                      type="button"
                      onClick={() => setSelectedFacilities([])}
                      className="text-center font-bold text-[10px] py-2 border-t border-neutral-100 text-neutral-400 hover:text-neutral-700 mt-1 uppercase tracking-wider"
                    >
                      Reset pilihan
                    </button>
                  )}
                </div>
              )}
            </div>

            {/* Search Submit Button */}
            <button
              type="submit"
              className="bg-neutral-900 hover:bg-neutral-800 text-white rounded-xl py-3 px-8 text-xs font-bold uppercase tracking-widest flex items-center justify-center gap-2 cursor-pointer transition-colors"
            >
              <Search className="h-4 w-4" />
              <span>Cari</span>
            </button>
          </form>
        </div>
      </div>
    </section>
  );
}
