import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";
import { getAvailableRooms, getRoomById, getFacilities, createBookingRequest, getLiveStats } from "../api";
import { BookingRequest, RoomQueryParams } from "../types";

export const useAvailableRooms = (filters: RoomQueryParams = {}) => {
  return useQuery({
    queryKey: ["rooms", filters],
    queryFn: () => getAvailableRooms(filters),
    placeholderData: (previousData) => previousData,
    refetchInterval: false, // Managed in real-time by WS/SSE
  });
};

export const useRoomDetails = (id: string | number) => {
  return useQuery({
    queryKey: ["room", String(id)],
    queryFn: () => getRoomById(id),
    enabled: !!id,
  });
};

export const useFacilities = () => {
  return useQuery({
    queryKey: ["facilities"],
    queryFn: getFacilities,
    staleTime: 1000 * 60 * 60, // 1 hour
  });
};

export const useLiveStats = () => {
  return useQuery({
    queryKey: ["liveStats"],
    queryFn: getLiveStats,
  });
};

export const useCreateBooking = () => {
  const queryClient = useQueryClient();
  
  return useMutation({
    mutationFn: (booking: BookingRequest) => createBookingRequest(booking),
    onSuccess: (response, variables) => {
      // Invalidate rooms & stats queries to refresh data
      queryClient.invalidateQueries({ queryKey: ["rooms"] });
      queryClient.invalidateQueries({ queryKey: ["room", String(variables.room_id)] });
      queryClient.invalidateQueries({ queryKey: ["liveStats"] });
    },
  });
};
