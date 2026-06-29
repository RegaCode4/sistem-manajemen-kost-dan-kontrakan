import { useState, useEffect } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { Menu, X } from "lucide-react";

interface NavbarProps {
  onOpenBookingModal?: () => void;
}

export default function Navbar({ onOpenBookingModal }: NavbarProps) {
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const location = useLocation();
  const navigate = useNavigate();

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 10);
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  const handleNavClick = (sectionId: string) => {
    setIsMobileMenuOpen(false);
    
    if (location.pathname !== "/") {
      navigate(`/#${sectionId}`);
      // Wait for navigation before scrolling
      setTimeout(() => {
        const element = document.getElementById(sectionId);
        if (element) {
          element.scrollIntoView({ behavior: "smooth" });
        }
      }, 100);
    } else {
      const element = document.getElementById(sectionId);
      if (element) {
        element.scrollIntoView({ behavior: "smooth" });
      }
    }
  };

  return (
    <nav
      id="navbar"
      className={`fixed top-0 left-0 right-0 z-50 transition-all duration-300 border-b border-neutral-100 ${
        isScrolled
          ? "bg-white/95 backdrop-blur-md py-4 shadow-sm"
          : "bg-neutral-50/50 backdrop-blur-xs py-5"
      }`}
    >
      <div className="max-w-7xl mx-auto px-6 flex items-center justify-between">
        {/* Left: Brand/Logo */}
        <Link
          to="/"
          className="font-sans font-bold text-2xl tracking-tighter text-neutral-900"
        >
          KostKu<span className="text-neutral-900">.</span>
        </Link>

        {/* Center: Desktop Navigation links */}
        <div className="hidden md:flex items-center space-x-10">
          <button
            onClick={() => handleNavClick("hero")}
            className="text-sm font-medium text-neutral-600 hover:text-neutral-900 transition-colors"
          >
            Beranda
          </button>
          <button
            onClick={() => handleNavClick("kamar-tersedia")}
            className={`text-sm font-medium ${
              location.hash === "#kamar-tersedia" ? "text-neutral-900" : "text-neutral-600"
            } hover:text-neutral-900 transition-colors`}
          >
            Kamar
          </button>
          <button
            onClick={() => handleNavClick("cara-sewa")}
            className="text-sm font-medium text-neutral-600 hover:text-neutral-900 transition-colors"
          >
            Tentang
          </button>
          <button
            onClick={() => handleNavClick("faq")}
            className="text-sm font-medium text-neutral-600 hover:text-neutral-900 transition-colors"
          >
            FAQ
          </button>
          <button
            onClick={() => handleNavClick("kontak")}
            className="text-sm font-medium text-neutral-600 hover:text-neutral-900 transition-colors"
          >
            Kontak
          </button>
        </div>

        {/* Right: CTA Button */}
        <div className="hidden md:flex items-center space-x-4">
          <button
            onClick={onOpenBookingModal || (() => handleNavClick("kontak"))}
            className="px-5 py-2.5 rounded-full border border-neutral-900 text-xs font-semibold uppercase tracking-wider text-neutral-900 hover:bg-neutral-900 hover:text-white transition-all duration-300"
          >
            Ajukan Sewa
          </button>
        </div>

        {/* Mobile menu trigger */}
        <button
          onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
          className="md:hidden text-neutral-800 focus:outline-hidden p-1.5"
          aria-label="Toggle menu"
        >
          {isMobileMenuOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
        </button>
      </div>

      {/* Mobile Dropdown menu */}
      {isMobileMenuOpen && (
        <div className="md:hidden absolute top-full left-0 right-0 bg-white border-b border-neutral-100 px-6 py-6 space-y-4 shadow-lg flex flex-col">
          <button
            onClick={() => handleNavClick("hero")}
            className="text-left py-2 font-medium text-neutral-700 hover:text-neutral-900"
          >
            Beranda
          </button>
          <button
            onClick={() => handleNavClick("kamar-tersedia")}
            className="text-left py-2 font-medium text-neutral-700 hover:text-neutral-900"
          >
            Pilihan Kamar
          </button>
          <button
            onClick={() => handleNavClick("cara-sewa")}
            className="text-left py-2 font-medium text-neutral-700 hover:text-neutral-900"
          >
            Cara Sewa
          </button>
          <button
            onClick={() => handleNavClick("faq")}
            className="text-left py-2 font-medium text-neutral-700 hover:text-neutral-900"
          >
            FAQ
          </button>
          <button
            onClick={() => handleNavClick("kontak")}
            className="text-left py-2 font-medium text-neutral-700 hover:text-neutral-900"
          >
            Hubungi Kami
          </button>
          <button
            onClick={onOpenBookingModal || (() => handleNavClick("kontak"))}
            className="w-full text-center py-3 bg-neutral-900 text-white rounded-full text-xs font-semibold uppercase tracking-wider hover:bg-neutral-800 transition-colors"
          >
            Ajukan Sewa
          </button>
        </div>
      )}
    </nav>
  );
}
