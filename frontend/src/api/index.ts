import axios from "axios";
import { Room, Facility, BookingRequest, LiveStats } from "../types";

// Get base URL from environment, or default to empty string (current origin) for our full-stack server
const API_BASE_URL = (import.meta as any).env.VITE_API_BASE_URL || "";

export const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    "Content-Type": "application/json",
  },
});

// The Laravel backend wraps payloads in a { success, data, meta } envelope,
// while the bundled mock server returns the raw value. Unwrap so callers always
// receive the underlying data regardless of which backend is connected.
const unwrap = <T>(payload: any): T => {
  if (payload !== null && typeof payload === "object" && "data" in payload) {
    return payload.data as T;
  }
  return payload as T;
};

export const getAvailableRooms = async (params: Record<string, any> = {}): Promise<Room[]> => {
  const queryParams = new URLSearchParams();

  // Landing page shows every room (available, occupied, maintenance) by default.
  // A caller can still narrow this by passing an explicit `status`. per_page is
  // raised (backend caps it at 50) so all rooms arrive in one page and the
  // client-side grid pagination can show the full list.
  const withDefaults = { status: "all", per_page: 50, ...params };

  Object.entries(withDefaults).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== "") {
      if (Array.isArray(value)) {
        value.forEach(val => queryParams.append(`${key}[]`, val));
      } else {
        queryParams.append(key, String(value));
      }
    }
  });

  const response = await api.get(`/api/rooms/available?${queryParams.toString()}`);
  return unwrap<Room[]>(response.data);
};

export const getRoomById = async (id: string | number): Promise<Room> => {
  const response = await api.get(`/api/rooms/${id}`);
  return unwrap<Room>(response.data);
};

export const getFacilities = async (): Promise<Facility[]> => {
  const response = await api.get("/api/facilities");
  return unwrap<Facility[]>(response.data);
};

export const createBookingRequest = async (booking: BookingRequest): Promise<{ success: boolean; data: any }> => {
  const response = await api.post<{ success: boolean; data: any }>("/api/booking-requests", booking);
  return response.data;
};

export const getLiveStats = async (): Promise<LiveStats> => {
  // If hitting an external endpoint that doesn't have this customized route, we fall back gracefully
  try {
    const response = await api.get("/api/rooms/stats");
    return unwrap<LiveStats>(response.data);
  } catch (error) {
    return {
      totalRooms: 7,
      availableRooms: 5,
      occupancyRate: 29
    };
  }
};
