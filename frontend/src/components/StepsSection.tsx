import { Search, Eye, ClipboardEdit, Key } from "lucide-react";

export default function StepsSection() {
  const steps = [
    {
      id: "01",
      icon: <Search className="h-5 w-5" />,
      title: "Cari Kamar Ideal",
      desc: "Telusuri katalog kamar di KostKu. Gunakan filter tipe kamar, rentang budget bulanan, hingga lantai sesuai kebutuhan dan gaya hidup Anda.",
    },
    {
      id: "02",
      icon: <Eye className="h-5 w-5" />,
      title: "Lihat Gambar & Detail",
      desc: "Periksa foto interior, daftar fasilitas lengkap dengan ikon, luas m2 kamar, serta perhatikan pembaruan status hunian secara langsung.",
    },
    {
      id: "03",
      icon: <ClipboardEdit className="h-5 w-5" />,
      title: "Ajukan Sewa Online",
      desc: "Isi data formulir pemesanan, tentukan rencana tanggal mulai huni, lalu submit pengajuan sewa. Sistem otomatis memproses pengajuan Anda.",
    },
    {
      id: "04",
      icon: <Key className="h-5 w-5" />,
      title: "Konfirmasi & Pindah",
      desc: "Lakukan verifikasi administrasi digital dengan tim KostKu, selesaikan administrasi, ambil kunci pintar, dan silakan tempati ruang baru Anda.",
    },
  ];

  return (
    <section id="cara-sewa" className="py-20 bg-white border-b border-neutral-100">
      <div className="max-w-7xl mx-auto px-6">
        
        {/* Header section with leading slash */}
        <div className="max-w-3xl mb-16">
          <h2 className="font-sans font-bold text-3xl md:text-4xl text-neutral-900 tracking-tight">
            / Cara Sewa Kamar
          </h2>
          <p className="font-sans text-neutral-500 text-xs md:text-sm mt-2">
            Kami memangkas proses birokrasi tradisional. Dapatkan kamar idaman Anda secara modern dalam beberapa langkah cepat dari perangkat Anda.
          </p>
        </div>

        {/* 2x2 Minimalist Card Grid mirroring "How It Works" in reference */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
          {steps.map((step) => (
            <div
              key={step.id}
              className="group border border-neutral-100 bg-neutral-50/20 p-6 md:p-8 rounded-2xl shadow-2xs hover:shadow-md hover:border-neutral-200 transition-all duration-300 flex flex-col justify-between min-h-56"
            >
              {/* Header Row of step */}
              <div className="flex items-start justify-between">
                <div className="h-10 w-10 bg-white border border-neutral-100 rounded-lg flex items-center justify-center text-neutral-800 shadow-2xs group-hover:bg-neutral-950 group-hover:text-white transition-colors duration-300">
                  {step.icon}
                </div>
                <span className="font-mono text-3xl font-extralight text-neutral-300 group-hover:text-neutral-950 transition-colors duration-300 select-none">
                  {step.id}
                </span>
              </div>

              {/* Text content */}
              <div className="mt-8">
                <h3 className="font-sans font-bold text-base text-neutral-900 group-hover:text-neutral-950 mb-2">
                  {step.title}
                </h3>
                <p className="font-sans text-neutral-500 text-xs md:text-sm leading-relaxed font-light">
                  {step.desc}
                </p>
              </div>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
