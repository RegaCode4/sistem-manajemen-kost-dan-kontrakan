import { useEffect, useState } from "react";
import { useQueryClient } from "@tanstack/react-query";
import Echo from "laravel-echo";
import Pusher from "pusher-js";

declare global {
  interface Window {
    Pusher: any;
  }
}

window.Pusher = Pusher;

const echo = new Echo({
  broadcaster: "reverb",
  key: (import.meta as any).env.VITE_REVERB_APP_KEY,
  wsHost: (import.meta as any).env.VITE_REVERB_HOST,
  wsPort: (import.meta as any).env.VITE_REVERB_PORT ?? 8080,
  wssPort: (import.meta as any).env.VITE_REVERB_PORT ?? 8080,
  forceTLS: ((import.meta as any).env.VITE_REVERB_SCHEME ?? "http") === "https",
  enabledTransports: ["ws", "wss"],
});

export const useRoomRealtime = () => {
  const queryClient = useQueryClient();
  const [recentlyAvailable, setRecentlyAvailable] = useState<string[]>([]);
  const [connectionStatus, setConnectionStatus] = useState<"connecting" | "connected" | "fallback">("connecting");

  useEffect(() => {
    setConnectionStatus("connected");

    echo.channel("rooms.availability")
      .listen(".RoomAvailabilityChanged", (data: any) => {
        const { room_id, status } = data;
        console.log(`[REALTIME] Room updated: ${room_id} -> ${status}`);

        // Force TanStack Query to refetch rooms and statistics
        queryClient.invalidateQueries({ queryKey: ["rooms"] });
        queryClient.invalidateQueries({ queryKey: ["liveStats"] });

        // If it became available, track it for special badge flashing
        if (status === "available") {
          setRecentlyAvailable((prev) => [...prev, String(room_id)]);
          
          // Clear after 15 seconds
          setTimeout(() => {
            setRecentlyAvailable((prev) => prev.filter((id) => id !== String(room_id)));
          }, 15000);
        }
      });

    return () => {
      echo.leave("rooms.availability");
    };
  }, [queryClient]);

  return {
    recentlyAvailable,
    connectionStatus,
    triggerMockChange: async (roomId: string, status: "available" | "occupied") => {
      // Mock changes no longer applicable for backend integration
    }
  };
};
