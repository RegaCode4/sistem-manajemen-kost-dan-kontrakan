import { useState } from "react";
import { Link } from "react-router-dom";
import { Heart, MapPin, Users, Square, ChevronRight, Sliders } from "lucide-react";
import { Room } from "../types";
import Badge from "./Badge";

interface RoomCardProps {
  room: Room;
  isRecentlyAvailable: boolean;
  onOpenBooking: (room: Room) => void;
  key?: any;
}

export default function RoomCard({ room, isRecentlyAvailable, onOpenBooking }: RoomCardProps) {
  const [isLiked, setIsLiked] = useState(false);

  // Helper to format currency IDR
  const formatIDR = (price: number) => {
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      maximumFractionDigits: 0,
    }).format(price);
  };

  const isAvailable = room.status === "available";

  return (
    <div
      id={`room-${room.id}`}
      className="group bg-white rounded-2xl border border-neutral-100 overflow-hidden shadow-xs hover:shadow-lg hover:border-neutral-200/80 transition-all duration-300 flex flex-col h-full"
    >
      {/* Target photo with overlay icons */}
      <div className="relative aspect-4/3 overflow-hidden bg-neutral-100">
        <img
          src={room.primary_photo_url}
          alt={room.room_code}
          referrerPolicy="no-referrer"
          className="w-full h-full object-cover group-hover:scale-103 transition-transform duration-500 filter brightness-95"
        />

        {/* Top-left real-time indicators */}
        <div className="absolute top-3 left-3 flex flex-col gap-1.5 z-10">
          {room.status === "available" ? (
            <Badge variant="success">TERSEDIA</Badge>
          ) : room.status === "maintenance" ? (
            <Badge variant="maintenance">PERBAIKAN</Badge>
          ) : (
            <Badge variant="occupied">TERISI</Badge>
          )}

          {/* Blink Alert Badge shown on SSE updates */}
          {(isRecentlyAvailable || room.status === "available" && (room as any).recent_change) && (
            <Badge variant="alert" className="shadow-md animate-bounce">
              Baru Saja Tersedia
            </Badge>
          )}

          {room.is_featured && (
            <Badge variant="brand">FEATURED</Badge>
          )}
        </div>

        {/* Top-right heart button */}
        <button
          onClick={(e) => {
            e.preventDefault();
            setIsLiked(!isLiked);
          }}
          className="absolute top-3 right-3 h-8.5 w-8.5 bg-white/90 hover:bg-white backdrop-blur-md rounded-full flex items-center justify-center border border-neutral-100 text-neutral-600 hover:text-rose-500 hover:scale-105 shadow-sm transition-all duration-300 z-10"
          aria-label="Add to wishlist"
        >
          <Heart
            className={`h-4.5 w-4.5 transition-colors ${
              isLiked ? "fill-rose-500 text-rose-500" : "text-neutral-600"
            }`}
          />
        </button>
      </div>

      {/* Content text */}
      <div className="p-5 flex flex-col flex-1">
        {/* Title & Price row */}
        <div className="flex items-start justify-between gap-4 mb-1">
          <Link
            to={`/kamar/${room.id}`}
            className="font-sans font-semibold text-lg text-neutral-900 group-hover:text-neutral-800 transition-colors tracking-tight line-clamp-1"
          >
            {room.room_code}
          </Link>
          <span className="font-sans font-bold text-neutral-950 text-sm md:text-base flex-shrink-0 tracking-tight">
            {formatIDR(room.monthly_price)}
            <span className="text-[10px] text-neutral-400 font-light font-sans tracking-normal">/bln</span>
          </span>
        </div>

        {/* Location pin with floor */}
        <div className="flex items-center gap-1 text-xs text-neutral-400 mb-4">
          <MapPin className="h-3.5 w-3.5 text-neutral-400 flex-shrink-0" />
          <span className="truncate">{room.location || `Lantai ${room.floor}`}</span>
        </div>

        {/* Horizontal Divider */}
        <div className="h-px bg-neutral-100 my-1 w-full" />

        {/* Specification Row with neat line separators */}
        <div className="flex items-center justify-between text-neutral-500 text-[11px] font-sans py-3 bg-neutral-50/50 rounded-lg px-3 mt-1 mb-4 flex-wrap gap-2">
          <div className="flex items-center gap-1">
            <Users className="h-3.5 w-3.5 text-neutral-400" />
            <span>Maks {room.max_occupants} Org</span>
          </div>
          <span className="text-neutral-300">|</span>
          <div className="flex items-center gap-1">
            <Square className="h-3.5 w-3.5 text-neutral-400" />
            <span>{room.area_m2} m²</span>
          </div>
          <span className="text-neutral-300">|</span>
          <div className="flex items-center gap-1 font-semibold uppercase tracking-wider text-[10px] text-neutral-600">
            <Sliders className="h-3.5 w-3.5 text-neutral-400" />
            <span>{room.type}</span>
          </div>
        </div>

        {/* Card Footer Actions */}
        <div className="mt-auto pt-2 grid grid-cols-2 gap-3">
          <Link
            to={`/kamar/${room.id}`}
            className="flex items-center justify-center gap-1 px-3 py-2.5 rounded-full border border-neutral-200 hover:border-neutral-400 text-[10px] font-bold uppercase tracking-wider text-neutral-600 hover:text-neutral-900 text-center transition-colors shadow-2xs"
          >
            Detail Kamar
          </Link>

          {isAvailable ? (
            <button
              onClick={() => onOpenBooking(room)}
              className="flex items-center justify-center gap-1 px-3 py-2.5 rounded-full bg-neutral-900 hover:bg-neutral-800 text-[10px] font-bold uppercase tracking-wider text-white text-center transition-colors shadow-xs click:scale-98 cursor-pointer"
            >
              Ajukan Sewa
              <ChevronRight className="h-3 w-3" />
            </button>
          ) : (
            <button
              disabled
              className="flex items-center justify-center gap-1 px-3 py-2.5 rounded-full bg-neutral-100 border border-neutral-200 text-[10px] font-bold uppercase tracking-wider text-neutral-400 text-center cursor-not-allowed"
            >
              {room.status === "maintenance" ? "Dalam Perbaikan" : "Tidak Tersedia"}
            </button>
          )}
        </div>
      </div>
    </div>
  );
}
