import { HashRouter, Routes, Route } from "react-router-dom";
import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import Home from "./pages/Home";
import RoomDetail from "./pages/RoomDetail";

// Initialize TanStack Query Client
const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      refetchOnWindowFocus: false,
      retry: 1,
    },
  },
});

export default function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <HashRouter>
        <Routes>
          <Route path="/" element={<Home />} />
          <Route path="/kamar/:id" element={<RoomDetail />} />
          {/* Fallback route */}
          <Route path="*" element={<Home />} />
        </Routes>
      </HashRouter>
    </QueryClientProvider>
  );
}
