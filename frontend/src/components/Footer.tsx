import { Link } from "react-router-dom";
import { Instagram, Facebook, Twitter, Shield } from "lucide-react";

export default function Footer() {
  const currentYear = new Date().getFullYear();

  const handleScrollToTop = () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  };

  const handleNavClick = (sectionId: string) => {
    const element = document.getElementById(sectionId);
    if (element) {
      element.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <footer className="bg-neutral-50 border-t border-neutral-100 pt-16 overflow-hidden">
      <div className="max-w-7xl mx-auto px-6">
        
        {/* Top footer deck: Brand descriptions & Links */}
        <div className="grid grid-cols-1 md:grid-cols-12 gap-10 items-start mb-16">
          
          {/* Logo & description (5 cols) */}
          <div className="md:col-span-5">
            <button
              onClick={handleScrollToTop}
              className="font-sans font-bold text-2xl tracking-tighter text-neutral-900 mb-4 hover:opacity-80 transition text-left cursor-pointer"
            >
              KostKu<span className="text-neutral-900">.</span>
            </button>
            <p className="font-sans text-neutral-500 text-xs md:text-sm leading-relaxed font-light max-w-sm mt-3">
              Standard baru manajemen persewaan kos dan kontrakan. Mengintegrasikan kenyamanan hunian fisik berkualitas tinggi dengan transparansi operasional digital.
            </p>
            <div className="flex items-center gap-4.5 mt-6 text-neutral-400">
              <a
                href="https://instagram.com"
                target="_blank"
                rel="noreferrer"
                className="hover:text-neutral-900 transition-colors"
                aria-label="Instagram link"
              >
                <Instagram className="h-4.5 w-4.5" />
              </a>
              <a
                href="https://facebook.com"
                target="_blank"
                rel="noreferrer"
                className="hover:text-neutral-900 transition-colors"
                aria-label="Facebook link"
              >
                <Facebook className="h-4.5 w-4.5" />
              </a>
              <a
                href="https://twitter.com"
                target="_blank"
                rel="noreferrer"
                className="hover:text-neutral-900 transition-colors"
                aria-label="X link"
              >
                <Twitter className="h-4.5 w-4.5" />
              </a>
            </div>
          </div>

          {/* Quick links map (3 cols) */}
          <div className="md:col-span-3">
            <h5 className="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-4">
              Navigasi Huni
            </h5>
            <div className="flex flex-col gap-3">
              <button
                onClick={() => handleNavClick("hero")}
                className="text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 hover:text-neutral-900 transition-colors text-xs"
              >
                Beranda
              </button>
              <button
                onClick={() => handleNavClick("kamar-tersedia")}
                className="text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 hover:text-neutral-900 transition-colors text-xs"
              >
                Pilihan Kamar
              </button>
              <button
                onClick={() => handleNavClick("cara-sewa")}
                className="text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 hover:text-neutral-900 transition-colors text-xs"
              >
                Langkah Sewa
              </button>
              <button
                onClick={() => handleNavClick("faq")}
                className="text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 hover:text-neutral-900 transition-colors text-xs"
              >
                Tanya Jawab (FAQ)
              </button>
            </div>
          </div>

          {/* Legal detail map (4 cols) */}
          <div className="md:col-span-4">
            <h5 className="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-4">
              Kebijakan Layanan
            </h5>
            <p className="font-sans text-neutral-400 text-xs font-light leading-relaxed mb-4">
              Seluruh data personal pengajuan huni diamankan secara privat dalam server KostKu. Kami menjamin kerahasiaan tanpa disebarluaskan ke pihak ketiga.
            </p>
            <div className="flex items-center gap-1.5 text-neutral-500 text-[10px] uppercase font-bold tracking-wider">
              <Shield className="h-3.5 w-3.5 text-emerald-500" />
              <span>TERSERtifikasi sistem aman</span>
            </div>
          </div>

        </div>

        {/* Middle row: copyright details */}
        <div className="h-px bg-neutral-200/50 w-full mb-8" />
        
        <div className="flex flex-col sm:flex-row items-center justify-between gap-4 text-[10px] uppercase font-bold text-neutral-400 tracking-wider mb-2">
          <span>© {currentYear} KOSTKU INC. ALL RIGHTS RESERVED.</span>
          <span>Sistem Manajemen Kos & Kontrakan</span>
        </div>

        {/* GIANT Wordmark footer watermark spanning full width, mimicking reference "ARVANE" */}
        <div className="relative mt-8 md:mt-14 overflow-hidden select-none -mb-[5%] sm:-mb-[4%]">
          <h1 className="font-sans font-black text-[15vw] leading-[0.8] tracking-widest text-transparent bg-clip-text bg-linear-to-b from-neutral-200 to-neutral-50 text-center select-none cursor-default font-extrabold uppercase">
            KOSTKU
          </h1>
        </div>

      </div>
    </footer>
  );
}
