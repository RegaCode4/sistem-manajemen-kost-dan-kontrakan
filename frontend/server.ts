import express from "express";
import path from "path";
import { createServer as createViteServer } from "vite";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = 3000;

app.use(express.json());

// Set up standard facilities
const facilities = [
  { id: "ac", name: "AC 1 PK", icon: "Wind" },
  { id: "wifi", name: "Wifi 100 Mbps", icon: "Wifi" },
  { id: "kamar-mandi", name: "Kamar Mandi Dalam", icon: "ShowerHead" },
  { id: "kasur", name: "Kasur Queen Size", icon: "Bed" },
  { id: "aman", name: "Access Card & CCTV", icon: "Shield" },
  { id: "pantry", name: "Shared Pantry & Kulkas", icon: "Coffee" }
];

// Seed initial rooms
let rooms = [
  {
    id: "1",
    room_code: "Kamar 101",
    type: "En-Suite" as const,
    floor: 1,
    monthly_price: 2500000,
    area_m2: 24,
    max_occupants: 2,
    status: "available" as const,
    is_featured: true,
    primary_photo_url: "https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[0], // ac
      facilities[1], // wifi
      facilities[2], // kamar-mandi
      facilities[3], // kasur
      facilities[4], // aman
    ],
    photos: [
      "https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar tipe En-Suite premium di lantai dasar. Dilengkapi kamar mandi modern dengan pemanas air, AC hemat energi, pencahayaan alami yang maksimal, lemari geser, dan akses kartu pintar khusus untuk ketenangan dan kenyamanan optimal Anda.",
    location: "Lantai 1, Sayap Timur",
    recent_change: false
  },
  {
    id: "2",
    room_code: "Kamar 102",
    type: "AC" as const,
    floor: 1,
    monthly_price: 1800000,
    area_m2: 18,
    max_occupants: 1,
    status: "available" as const,
    is_featured: false,
    primary_photo_url: "https://images.unsplash.com/photo-1598928506311-c55ded91a20c?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[0], // ac
      facilities[1], // wifi
      facilities[3], // kasur
      facilities[5], // pantry
    ],
    photos: [
      "https://images.unsplash.com/photo-1598928506311-c55ded91a20c?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1620626011761-9963d7521576?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar minimalis tipe AC yang tenang di lantai dasar, cocok untuk mahasiswa atau kalangan profesional muda yang menyukai kepraktisan. Area dapur dan kulkas bersirkulasi udara baik tepat di sebelah sayap koridor.",
    location: "Lantai 1, Sayap Barat",
    recent_change: false
  },
  {
    id: "3",
    room_code: "Kamar 201",
    type: "En-Suite" as const,
    floor: 2,
    monthly_price: 2700000,
    area_m2: 26,
    max_occupants: 2,
    status: "available" as const,
    is_featured: true,
    primary_photo_url: "https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[0],
      facilities[1],
      facilities[2],
      facilities[3],
      facilities[4],
      facilities[5]
    ],
    photos: [
      "https://images.unsplash.com/photo-1540518614846-7eded433c457?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1600566752355-35792bedcfea?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar eksklusif berukuran luas dengan jendela panoramic menghadap taman dalam. Fasilitas lengkap standar apartemen studio termasuk TV kabel pintar, kamar mandi dalam dengan wastafel estetik, serta furnitur premium bernuansa kayu jati.",
    location: "Lantai 2, Sayap Timur",
    recent_change: false
  },
  {
    id: "4",
    room_code: "Kamar 202",
    type: "AC" as const,
    floor: 2,
    monthly_price: 1950000,
    area_m2: 20,
    max_occupants: 1,
    status: "occupied" as const,
    is_featured: false,
    primary_photo_url: "https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[0],
      facilities[1],
      facilities[3],
      facilities[4],
    ],
    photos: [
      "https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar berdesain modern dengan ventilasi jendela yang menghadap langsung ke arah pepohonan rindang di samping gedung. Menghadirkan suasana produktif dengan meja belajar ergonomis ukuran penuh.",
    location: "Lantai 2, Sayap Barat",
    recent_change: false
  },
  {
    id: "5",
    room_code: "Kamar 301",
    type: "Standard" as const,
    floor: 3,
    monthly_price: 1250000,
    area_m2: 15,
    max_occupants: 1,
    status: "available" as const,
    is_featured: false,
    primary_photo_url: "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[1], // wifi
      facilities[3], // bed
      facilities[5], // pantry
    ],
    photos: [
      "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1484154218962-a197022b5858?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar tipe ekonomis yang sangat nyaman di lantai atas. Cocok untuk budget praktis dengan pencahayaan skylight alami, sirkulasi udara alami yang segar tanpa bising, serta akses dapur bersama yang fungsional di lantai yang sama.",
    location: "Lantai 3, Sayap Barat",
    recent_change: false
  },
  {
    id: "6",
    room_code: "Kamar 302",
    type: "En-Suite" as const,
    floor: 3,
    monthly_price: 2600000,
    area_m2: 24,
    max_occupants: 2,
    status: "available" as const,
    is_featured: true,
    primary_photo_url: "https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[0],
      facilities[1],
      facilities[2],
      facilities[3],
      facilities[4],
    ],
    photos: [
      "https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1507089947368-19c1da9775ae?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar premium berdesain minimalis khas Jepang (Japandi) dengan panel dinding kayu, lantai parket berkualitas, kamar mandi dalam sekelas boutique hotel, dan balkon pribadi yang menyajikan pemandangan cakrawala kota.",
    location: "Lantai 3, Sayap Timur",
    recent_change: false
  },
  {
    id: "7",
    room_code: "Kamar 303",
    type: "Standard" as const,
    floor: 3,
    monthly_price: 1300000,
    area_m2: 16,
    max_occupants: 1,
    status: "available" as const,
    is_featured: false,
    primary_photo_url: "https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=600&auto=format&fit=crop",
    facilities: [
      facilities[1], // wifi
      facilities[3], // bed
      facilities[5], // pantry
    ],
    photos: [
      "https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=800&auto=format&fit=crop",
      "https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop"
    ],
    description: "Kamar standar lantai 3 dengan suasana hangat dan lapang. Pencahayaan matahari pagi masuk secara optimal via jendela geser besar. Sempurna untuk beristirahat dengan tenang setelah seharian beraktivitas berat.",
    location: "Lantai 3, Koridor Tengah",
    recent_change: false
  }
];

// In-memory array for bookings
let bookingRequests: any[] = [];

// SSE Clients list
let sseClients: any[] = [];

// Broadcast Room changes helper
function broadcastRoomChange(roomId: string, status: "available" | "occupied", recentChange: boolean = true) {
  // Update the room in our database
  const roomIdx = rooms.findIndex(r => r.id === roomId);
  if (roomIdx !== -1) {
    rooms[roomIdx].status = status;
    rooms[roomIdx].recent_change = recentChange;

    // Clear recent change flag after 10 seconds
    if (recentChange) {
      setTimeout(() => {
        const currentIdx = rooms.findIndex(r => r.id === roomId);
        if (currentIdx !== -1) {
          rooms[currentIdx].recent_change = false;
          // Send silent update to clear badge
          sendSSEToAll({ event: "RoomAvailabilityChangedSilent", room_id: roomId });
        }
      }, 15000);
    }
  }

  sendSSEToAll({
    event: "RoomAvailabilityChanged",
    room_id: roomId,
    status: status
  });
}

function sendSSEToAll(data: any) {
  const payload = `data: ${JSON.stringify(data)}\n\n`;
  sseClients.forEach(client => {
    try {
      client.write(payload);
    } catch (e) {
      // Ignored
    }
  });
}

// Background simulation: randomly toggle status of room 4 or 7 every 45s
setInterval(() => {
  // Choose random rooms to toggle
  const simulatedRoomIds = ["4", "7", "2"];
  const randomId = simulatedRoomIds[Math.floor(Math.random() * simulatedRoomIds.length)];
  const room = rooms.find(r => r.id === randomId);
  if (room) {
    const newStatus = room.status === "available" ? "occupied" : "available";
    broadcastRoomChange(randomId, newStatus, true);
    console.log(`[SIMULATION] Room ${room.room_code} automatically updated status to ${newStatus}`);
  }
}, 45000);

// API Endpoints:

// 1. GET /api/facilities
app.get("/api/facilities", (req, res) => {
  res.json(facilities);
});

// 2. GET /api/rooms/available
app.get("/api/rooms/available", (req, res) => {
  const { type, min_price, max_price, floor, facilities: qFacilities, sort } = req.query;

  let filtered = [...rooms];

  // Filters
  if (type) {
    filtered = filtered.filter(r => r.type.toLowerCase() === (type as string).toLowerCase());
  }

  if (min_price) {
    filtered = filtered.filter(r => r.monthly_price >= parseInt(min_price as string));
  }

  if (max_price) {
    filtered = filtered.filter(r => r.monthly_price <= parseInt(max_price as string));
  }

  if (floor) {
    filtered = filtered.filter(r => r.floor === parseInt(floor as string));
  }

  if (qFacilities) {
    // can be string or array
    const facArray = Array.isArray(qFacilities) ? qFacilities : [qFacilities];
    filtered = filtered.filter(r => {
      return facArray.every(facId => r.facilities.some(f => f.id === facId));
    });
  }

  // Sorting
  if (sort === "price_asc") {
    filtered.sort((a, b) => a.monthly_price - b.monthly_price);
  } else if (sort === "price_desc") {
    filtered.sort((a, b) => b.monthly_price - a.monthly_price);
  } else if (sort === "size_desc") {
    filtered.sort((a, b) => b.area_m2 - a.area_m2);
  } else {
    // Default: is_featured first, then floor, then room_code
    filtered.sort((a, b) => {
      if (a.is_featured && !b.is_featured) return -1;
      if (!a.is_featured && b.is_featured) return 1;
      if (a.floor !== b.floor) return a.floor - b.floor;
      return a.room_code.localeCompare(b.room_code);
    });
  }

  res.json(filtered);
});

// 2a. GET /api/rooms/stats (Live counts)
app.get("/api/rooms/stats", (req, res) => {
  const total = rooms.length;
  const available = rooms.filter(r => r.status === "available").length;
  const rate = Math.round(((total - available) / total) * 100);

  res.json({
    totalRooms: total,
    availableRooms: available,
    occupancyRate: rate
  });
});

// 3. GET /api/rooms/:id
app.get("/api/rooms/:id", (req, res) => {
  const { id } = req.params;
  const room = rooms.find(r => r.id === id);

  if (!room) {
    return res.status(404).json({ error: "Kamar tidak ditemukan" });
  }

  res.json(room);
});

// 4. POST /api/booking-requests
app.post("/api/booking-requests", (req, res) => {
  const { room_id, full_name, phone, email, message, preferred_start } = req.body;

  if (!room_id || !full_name || !phone || !email || !preferred_start) {
    return res.status(400).json({ error: "Mohon isi semua data yang diwajibkan." });
  }

  const room = rooms.find(r => r.id === String(room_id));
  if (!room) {
    return res.status(404).json({ error: "Kamar tidak ditemukan." });
  }

  if (room.status !== "available") {
    return res.status(400).json({ error: "Kamar ini sudah terisi atau tidak tersedia untuk dibooking." });
  }

  const newBooking = {
    id: Date.now().toString(),
    room_id,
    room_code: room.room_code,
    full_name,
    phone,
    email,
    message,
    preferred_start,
    created_at: new Date().toISOString()
  };

  bookingRequests.push(newBooking);

  // When booked, we toggle status to 'occupied' to show off real time responsiveness!
  broadcastRoomChange(String(room_id), "occupied", true);

  res.status(201).json({
    success: true,
    data: newBooking
  });
});

// 5. SSE stream endpoint for real time
app.get("/api/availability-stream", (req, res) => {
  res.writeHead(200, {
    "Content-Type": "text/event-stream",
    "Cache-Control": "no-cache",
    "Connection": "keep-alive"
  });

  res.write(":\n\n"); // Keep-alive comment

  sseClients.push(res);

  req.on("close", () => {
    sseClients = sseClients.filter(client => client !== res);
  });
});


// Dev & Prod setups
async function startServer() {
  if (process.env.NODE_ENV !== "production") {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: "spa",
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), "dist");
    app.use(express.static(distPath));
    app.get("*", (req, res) => {
      res.sendFile(path.join(distPath, "index.html"));
    });
  }

  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Server KostKu running on http://localhost:${PORT}`);
  });
}

startServer();
