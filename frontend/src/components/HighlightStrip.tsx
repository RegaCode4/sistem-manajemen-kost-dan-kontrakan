import { Activity, Radio } from "lucide-react";
import { LiveStats } from "../types";

interface HighlightStripProps {
  stats: LiveStats | undefined;
  isLoading: boolean;
  connectionStatus: "connecting" | "connected" | "fallback";
}

export default function HighlightStrip({ stats, isLoading, connectionStatus }: HighlightStripProps) {
  // Graceful initial fallback if query is loading
  const totalRooms = stats?.totalRooms ?? 7;
  const availableRooms = stats?.availableRooms ?? 5;
  const occupancyRate = stats?.occupancyRate ?? 29;

  return (
    <section className="bg-[#FAFAFA] border-y border-neutral-200 py-12 md:py-16">
      <div className="max-w-7xl mx-auto px-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-8 items-stretch">
          
          {/* Stat 1: Total Kamar */}
          <div className="flex flex-col justify-between md:border-r border-neutral-200 md:pr-10">
            <div>
              <p className="text-[10px] font-bold uppercase tracking-[0.2em] text-neutral-400 mb-3">
                / TOTAL PROPERTI
              </p>
              <div className="flex justify-between items-end border-b border-neutral-200 pb-3 mb-3">
                <span className="text-xs text-neutral-500 font-medium font-sans">Kapasitas Unit Terpasang</span>
                <span className="font-sans font-bold text-3xl text-neutral-900 tracking-tighter">
                  {isLoading ? "..." : `${totalRooms}`}
                </span>
              </div>
            </div>
            <p className="text-[11px] text-neutral-400 font-sans leading-relaxed">
              Arsitektur terpadu bertaraf modern & tersinergi sistem cerdas KostKu.
            </p>
          </div>

          {/* Stat 2: Kamar Tersedia */}
          <div className="flex flex-col justify-between md:border-r border-neutral-200 md:px-10">
            <div>
              <div className="flex items-center justify-between gap-2 mb-3">
                <p className="text-[10px] font-bold uppercase tracking-[0.2em] text-neutral-400">
                  / STATUS READY (LIVE)
                </p>
                <span className="relative flex h-1.5 w-1.5">
                  <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span className="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                </span>
              </div>
              <div className="flex justify-between items-end border-b border-neutral-200 pb-3 mb-3">
                <span className="text-xs text-neutral-500 font-medium font-sans animate-pulse">Unit Kamar Siap Huni</span>
                <span className="font-sans font-bold text-3xl text-emerald-600 tracking-tighter">
                  {isLoading ? "..." : `${availableRooms}`}
                </span>
              </div>
            </div>
            <p className="text-[11px] text-neutral-400 font-sans leading-relaxed">
              Dapat langsung dipesan, diverifikasi secara instan huni cepat.
            </p>
          </div>

          {/* Stat 3: Tingkat Hunian % */}
          <div className="flex flex-col justify-between md:pl-10">
            <div>
              <p className="text-[10px] font-bold uppercase tracking-[0.2em] text-neutral-400 mb-3">
                / OKUPANSI AKTIF
              </p>
              <div className="flex justify-between items-end border-b border-neutral-200 pb-3 mb-3">
                <span className="text-xs text-neutral-500 font-medium font-sans">Persentase Terisi</span>
                <span className="font-sans font-bold text-3xl text-neutral-900 tracking-tighter">
                  {isLoading ? "..." : `${occupancyRate}%`}
                </span>
              </div>
            </div>
            
            {/* Live Indicator showing if SSE is live */}
            <div className="flex items-center gap-1.5 mt-2 bg-orange-50 border border-orange-100 rounded-xl px-3 py-1.5 self-start">
              <span className="h-1.5 w-1.5 rounded-full bg-orange-500 animate-pulse"></span>
              <span className="text-[9px] uppercase font-bold text-orange-700 tracking-wider">
                {connectionStatus === "connected" 
                  ? "SSE STREAM ACTIVE" 
                  : "POLLING AUTOMATIC"}
              </span>
            </div>
          </div>

        </div>
      </div>
    </section>
  );
}
