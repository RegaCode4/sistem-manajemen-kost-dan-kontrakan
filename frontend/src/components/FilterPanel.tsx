import { X, RotateCcw, Check } from "lucide-react";
import { RoomQueryParams, Facility } from "../types";

interface FilterPanelProps {
  filters: RoomQueryParams;
  setFilters: (filters: RoomQueryParams | ((prev: RoomQueryParams) => RoomQueryParams)) => void;
  facilities: Facility[] | undefined;
  onClose?: () => void;
}

export default function FilterPanel({ filters, setFilters, facilities = [], onClose }: FilterPanelProps) {
  const handleTypeSelect = (type: string) => {
    setFilters((prev) => ({
      ...prev,
      type: prev.type === type ? undefined : type,
    }));
  };

  const handleFloorSelect = (floor: string) => {
    setFilters((prev) => ({
      ...prev,
      floor: prev.floor === floor ? undefined : floor,
    }));
  };

  const handlePriceSelect = (range: string) => {
    let min_price: string | undefined = undefined;
    let max_price: string | undefined = undefined;

    if (range === "under-1.5") {
      max_price = "1500000";
    } else if (range === "1.5-2.5") {
      min_price = "1500000";
      max_price = "2500000";
    } else if (range === "above-2.5") {
      min_price = "2500000";
    }

    setFilters((prev) => ({
      ...prev,
      min_price,
      max_price,
    }));
  };

  const handleFacilityToggle = (facId: string) => {
    setFilters((prev) => {
      const current = prev.facilities || [];
      const updated = current.includes(facId)
        ? current.filter((id) => id !== facId)
        : [...current, facId];
      return {
        ...prev,
        facilities: updated.length > 0 ? updated : undefined,
      };
    });
  };

  const handleReset = () => {
    setFilters({});
  };

  // Check which range is active
  const activePriceRange = () => {
    if (filters.max_price === "1500000" && !filters.min_price) return "under-1.5";
    if (filters.min_price === "1500000" && filters.max_price === "2500000") return "1.5-2.5";
    if (filters.min_price === "2500000" && !filters.max_price) return "above-2.5";
    return "";
  };

  return (
    <div className="bg-white rounded-2xl border border-neutral-100 p-6 flex flex-col gap-6 w-full lg:sticky lg:top-24 max-h-[calc(100vh-120px)] overflow-y-auto">
      {/* Header Row */}
      <div className="flex items-center justify-between">
        <h3 className="font-sans font-semibold text-sm uppercase tracking-wider text-neutral-900">
          Filter Pencarian
        </h3>
        {onClose && (
          <button onClick={onClose} className="p-1 text-neutral-400 hover:text-neutral-900 lg:hidden">
            <X className="h-4 w-4" />
          </button>
        )}
        <button
          onClick={handleReset}
          className="text-[10px] font-bold uppercase tracking-wider text-neutral-400 hover:text-neutral-900 flex items-center gap-1 transition-colors"
        >
          <RotateCcw className="h-3 w-3" />
          Reset
        </button>
      </div>

      <div className="h-px bg-neutral-100" />

      {/* 1. Tipe Kamar */}
      <div>
        <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-3">
          Tipe Kamar
        </label>
        <div className="flex flex-col gap-2">
          {["Standard", "AC", "En-Suite"].map((t) => {
            const isSelected = filters.type === t;
            return (
              <button
                key={t}
                type="button"
                onClick={() => handleTypeSelect(t)}
                className={`w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-between border transition-all ${
                  isSelected
                    ? "bg-neutral-900 border-neutral-900 text-white"
                    : "bg-white border-neutral-200 text-neutral-700 hover:border-neutral-400"
                }`}
              >
                <span>{t}</span>
                {isSelected && <Check className="h-3.5 w-3.5" />}
              </button>
            );
          })}
        </div>
      </div>

      <div className="h-px bg-neutral-100" />

      {/* 2. Rentang Harga */}
      <div>
        <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-3">
          Rentang Harga
        </label>
        <div className="flex flex-col gap-2">
          {[
            { label: "Di bawah Rp 1,5 Juta", val: "under-1.5" },
            { label: "Rp 1,5jt - Rp 2,5 Juta", val: "1.5-2.5" },
            { label: "Di atas Rp 2,5 Juta", val: "above-2.5" },
          ].map((item) => {
            const isSelected = activePriceRange() === item.val;
            return (
              <button
                key={item.val}
                type="button"
                onClick={() => handlePriceSelect(item.val)}
                className={`w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-between border transition-all ${
                  isSelected
                    ? "bg-neutral-900 border-neutral-900 text-white"
                    : "bg-white border-neutral-200 text-neutral-700 hover:border-neutral-400"
                }`}
              >
                <span>{item.label}</span>
                {isSelected && <Check className="h-3.5 w-3.5" />}
              </button>
            );
          })}
        </div>
      </div>

      <div className="h-px bg-neutral-100" />

      {/* 3. Lantai */}
      <div>
        <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-3">
          Letak Lantai
        </label>
        <div className="grid grid-cols-3 gap-2">
          {["1", "2", "3"].map((fl) => {
            const isSelected = filters.floor === fl;
            return (
              <button
                key={fl}
                type="button"
                onClick={() => handleFloorSelect(fl)}
                className={`text-center py-2 rounded-lg text-xs font-semibold border transition-all ${
                  isSelected
                    ? "bg-neutral-900 border-neutral-900 text-white shadow-xs"
                    : "bg-white border-neutral-200 text-neutral-700 hover:border-neutral-400"
                }`}
              >
                Lt. {fl}
              </button>
            );
          })}
        </div>
      </div>

      <div className="h-px bg-neutral-100" />

      {/* 4. Fasilitas Kamar */}
      <div>
        <label className="block text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-3">
          Fasilitas Kamar
        </label>
        <div className="flex flex-col gap-2 max-h-52 overflow-y-auto pr-1">
          {facilities.map((fac) => {
            const isSelected = filters.facilities?.includes(String(fac.id)) || false;
            return (
              <button
                key={fac.id}
                type="button"
                onClick={() => handleFacilityToggle(String(fac.id))}
                className="flex items-center gap-3 text-left py-1.5 focus:outline-hidden group"
              >
                <div
                  className={`h-4.5 w-4.5 rounded-full border flex items-center justify-center transition-all ${
                    isSelected
                      ? "bg-neutral-900 border-neutral-900 text-white"
                      : "bg-white border-neutral-300 group-hover:border-neutral-500"
                  }`}
                >
                  {isSelected && <span className="h-1.5 w-1.5 rounded-full bg-white block" />}
                </div>
                <span className="text-xs text-neutral-600 group-hover:text-neutral-900 font-medium select-none">
                  {fac.name}
                </span>
              </button>
            );
          })}
        </div>
      </div>
    </div>
  );
}
