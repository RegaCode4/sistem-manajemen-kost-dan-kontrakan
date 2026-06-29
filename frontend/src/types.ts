export interface Facility {
  id: string | number;
  name: string;
  icon: string;
}

export interface Room {
  id: string | number;
  room_code: string;
  type: 'Standard' | 'AC' | 'En-Suite';
  floor: number;
  monthly_price: number;
  area_m2: number;
  max_occupants: number;
  status: 'available' | 'occupied' | 'maintenance';
  is_featured: boolean;
  primary_photo_url: string;
  facilities: Facility[];
  photos?: string[];
  description?: string;
  location?: string;
}

export interface BookingRequest {
  room_id: string | number;
  full_name: string;
  phone: string;
  email: string;
  message: string;
  preferred_start: string;
}

export interface RoomQueryParams {
  type?: string;
  min_price?: string;
  max_price?: string;
  floor?: string;
  facilities?: string[];
  sort?: string;
  status?: 'available' | 'occupied' | 'maintenance' | 'all';
}

export interface LiveStats {
  totalRooms: number;
  availableRooms: number;
  occupancyRate: number;
}
